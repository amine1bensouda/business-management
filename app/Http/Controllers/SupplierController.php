<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:view_products')->only(['index', 'show']);
        $this->middleware('permission.soft:create_products')->only(['create', 'store']);
        $this->middleware('permission.soft:edit_products')->only(['edit', 'update']);
        $this->middleware('permission.soft:delete_products')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            $status = $request->status === 'active' ? true : false;
            $query->where('is_active', $status);
        }

        // Filtrage par pays
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $suppliers = $query->paginate(15)->appends(request()->query());

        // Statistiques
        $stats = [
            'total' => Supplier::count(),
            'active' => Supplier::where('is_active', true)->count(),
            'with_products' => Supplier::whereHas('products')->count(),
            'countries' => Supplier::distinct()->pluck('country')->filter()->count(),
        ];

        return view('suppliers.index', compact('suppliers', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'country' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'tax_number' => 'nullable|string|max:50',
            'payment_terms' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Gestion du logo
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $filename = Str::slug($data['name']) . '_' . time() . '.' . $logo->getClientOriginalExtension();
            $data['logo'] = $logo->storeAs('suppliers', $filename, 'public');
        }

        Supplier::create($data);

        return redirect()->route('suppliers.index')
            ->with('success', 'Fournisseur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        $supplier->load(['products']);
        
        // Statistiques du fournisseur
        $stats = [
            'total_products' => $supplier->products()->count(),
            'active_products' => $supplier->products()->where('is_active', true)->count(),
            'total_value' => $supplier->products()->sum(\DB::raw('price * stock_quantity')),
            'low_stock_products' => $supplier->products()->whereRaw('stock_quantity <= min_stock_level')->count(),
        ];

        return view('suppliers.show', compact('supplier', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'country' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'tax_number' => 'nullable|string|max:50',
            'payment_terms' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Gestion du logo
        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo
            if ($supplier->logo) {
                Storage::disk('public')->delete($supplier->logo);
            }
            
            $logo = $request->file('logo');
            $filename = Str::slug($data['name']) . '_' . time() . '.' . $logo->getClientOriginalExtension();
            $data['logo'] = $logo->storeAs('suppliers', $filename, 'public');
        }

        $supplier->update($data);

        return redirect()->route('suppliers.index')
            ->with('success', 'Fournisseur mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        // Vérifier si le fournisseur a des produits
        if ($supplier->products()->count() > 0) {
            return redirect()->route('suppliers.index')
                ->with('error', 'Impossible de supprimer ce fournisseur car il a des produits associés.');
        }

        // Supprimer le logo si il existe
        if ($supplier->logo) {
            Storage::disk('public')->delete($supplier->logo);
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }

    /**
     * Toggle supplier status
     */
    public function toggleStatus(Supplier $supplier)
    {
        $supplier->update(['is_active' => !$supplier->is_active]);
        
        $status = $supplier->is_active ? 'activé' : 'désactivé';
        return redirect()->back()
            ->with('success', "Fournisseur {$status} avec succès.");
    }

    /**
     * Bulk operations on suppliers
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'supplier_ids' => 'required|array|min:1',
            'supplier_ids.*' => 'exists:suppliers,id'
        ]);

        $supplierIds = $request->supplier_ids;
        $action = $request->action;
        $count = 0;

        switch ($action) {
            case 'activate':
                Supplier::whereIn('id', $supplierIds)->update(['is_active' => true]);
                $count = count($supplierIds);
                break;
            case 'deactivate':
                Supplier::whereIn('id', $supplierIds)->update(['is_active' => false]);
                $count = count($supplierIds);
                break;
            case 'delete':
                // Vérifier que les fournisseurs n'ont pas de produits
                $usedSuppliers = Supplier::whereIn('id', $supplierIds)
                    ->whereHas('products')
                    ->count();
                
                if ($usedSuppliers > 0) {
                    return redirect()->back()
                        ->with('error', 'Certains fournisseurs ne peuvent pas être supprimés car ils ont des produits associés.');
                }
                
                Supplier::whereIn('id', $supplierIds)->delete();
                $count = count($supplierIds);
                break;
        }

        return redirect()->back()
            ->with('success', "Action '{$action}' appliquée à {$count} fournisseur(s) avec succès.");
    }

    /**
     * Export suppliers to CSV
     */
    public function export(Request $request)
    {
        $query = Supplier::query();

        // Appliquer les mêmes filtres que dans index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->status === 'active' ? true : false;
            $query->where('is_active', $status);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        $suppliers = $query->get();

        $filename = 'suppliers_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($suppliers) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, [
                'ID', 'Nom', 'Contact', 'Email', 'Téléphone', 'Adresse', 
                'Ville', 'Code Postal', 'Pays', 'Site Web', 'N° TVA', 
                'Conditions de Paiement', 'Notes', 'Actif', 'Date de création'
            ]);

            // Données
            foreach ($suppliers as $supplier) {
                fputcsv($file, [
                    $supplier->id,
                    $supplier->name,
                    $supplier->contact_person,
                    $supplier->email,
                    $supplier->phone,
                    $supplier->address,
                    $supplier->city,
                    $supplier->postal_code,
                    $supplier->country,
                    $supplier->website,
                    $supplier->tax_number,
                    $supplier->payment_terms,
                    $supplier->notes,
                    $supplier->is_active ? 'Oui' : 'Non',
                    $supplier->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get suppliers for API
     */
    public function apiIndex()
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'contact_person', 'email', 'phone']);

        return response()->json([
            'success' => true,
            'data' => $suppliers
        ]);
    }
}

