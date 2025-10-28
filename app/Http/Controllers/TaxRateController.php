<?php

namespace App\Http\Controllers;

use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class TaxRateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:manage_settings');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TaxRate::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $taxRates = $query->orderBy('name')->paginate($perPage);

        return view('tax-rates.index', compact('taxRates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tax-rates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            TaxRate::create([
                'name' => $request->name,
                'description' => $request->description,
                'rate' => $request->rate,
                'is_active' => $request->boolean('is_active', true),
            ]);

            return redirect()->route('tax-rates.index')
                ->with('success', 'Taux de TVA créé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création du taux de TVA: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TaxRate $taxRate)
    {
        return view('tax-rates.show', compact('taxRate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TaxRate $taxRate)
    {
        return view('tax-rates.edit', compact('taxRate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TaxRate $taxRate)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $taxRate->update([
                'name' => $request->name,
                'description' => $request->description,
                'rate' => $request->rate,
                'is_active' => $request->boolean('is_active', $taxRate->is_active),
            ]);

            return redirect()->route('tax-rates.index')
                ->with('success', 'Taux de TVA mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du taux de TVA: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TaxRate $taxRate)
    {
        try {
            // Check if tax rate is used in products
            $usedInProducts = $taxRate->products()->count();
            
            if ($usedInProducts > 0) {
                return redirect()->back()
                    ->with('error', 'Ce taux de TVA ne peut pas être supprimé car il est utilisé dans des produits.');
            }

            $taxRate->delete();

            return redirect()->route('tax-rates.index')
                ->with('success', 'Taux de TVA supprimé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du taux de TVA: ' . $e->getMessage());
        }
    }

    /**
     * Toggle tax rate active status.
     */
    public function toggleStatus(TaxRate $taxRate)
    {
        try {
            $taxRate->update(['is_active' => !$taxRate->is_active]);
            
            $status = $taxRate->is_active ? 'activé' : 'désactivé';
            
            return redirect()->back()
                ->with('success', "Taux de TVA {$status} avec succès.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du changement de statut: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions on tax rates.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'tax_rate_ids' => 'required|array|min:1',
            'tax_rate_ids.*' => 'exists:tax_rates,id'
        ]);

        $taxRateIds = $request->tax_rate_ids;
        $action = $request->action;
        $count = 0;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'activate':
                    TaxRate::whereIn('id', $taxRateIds)->update(['is_active' => true]);
                    $count = count($taxRateIds);
                    break;

                case 'deactivate':
                    TaxRate::whereIn('id', $taxRateIds)->update(['is_active' => false]);
                    $count = count($taxRateIds);
                    break;

                case 'delete':
                    // Check if any tax rate is used in products
                    $usedTaxRates = TaxRate::whereIn('id', $taxRateIds)
                        ->whereHas('products')
                        ->count();
                    
                    if ($usedTaxRates > 0) {
                        return redirect()->back()
                            ->with('error', 'Certains taux de TVA ne peuvent pas être supprimés car ils sont utilisés dans des produits.');
                    }
                    
                    TaxRate::whereIn('id', $taxRateIds)->delete();
                    $count = count($taxRateIds);
                    break;
            }

            DB::commit();

            return redirect()->back()
                ->with('success', "Action '{$action}' appliquée à {$count} taux de TVA avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'action en lot: ' . $e->getMessage());
        }
    }

    /**
     * Export tax rates.
     */
    public function export(Request $request)
    {
        $query = TaxRate::query();

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $taxRates = $query->orderBy('name')->get();

        $filename = 'tax_rates_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($taxRates) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['ID', 'Nom', 'Description', 'Taux (%)', 'Actif', 'Créé le', 'Mis à jour le']);
            
            // Add data rows
            foreach ($taxRates as $taxRate) {
                fputcsv($file, [
                    $taxRate->id,
                    $taxRate->name,
                    $taxRate->description,
                    $taxRate->rate,
                    $taxRate->is_active ? 'Oui' : 'Non',
                    $taxRate->created_at->format('d/m/Y H:i'),
                    $taxRate->updated_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API index for tax rates.
     */
    public function apiIndex(Request $request)
    {
        $query = TaxRate::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $taxRates = $query->orderBy('name')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $taxRates
        ]);
    }
}