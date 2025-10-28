<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Discount;
use Illuminate\Validation\Rule;

class DiscountController extends Controller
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
        $query = Discount::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            $status = $request->status === 'active' ? true : false;
            $query->where('is_active', $status);
        }

        // Filtrage par type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $discounts = $query->paginate(15)->appends(request()->query());

        // Statistiques
        $stats = [
            'total' => Discount::count(),
            'active' => Discount::where('is_active', true)->count(),
            'percentage' => Discount::where('type', 'percentage')->count(),
            'fixed' => Discount::where('type', 'fixed')->count(),
        ];

        return view('discounts.index', compact('discounts', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('discounts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:discounts',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'used_count' => 'nullable|integer|min:0',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'is_active' => 'boolean',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['used_count'] = $data['used_count'] ?? 0;

        // Validation spécifique selon le type
        if ($data['type'] === 'percentage' && $data['value'] > 100) {
            return redirect()->back()
                ->withErrors(['value' => 'Le pourcentage ne peut pas dépasser 100%.'])
                ->withInput();
        }

        Discount::create($data);

        return redirect()->route('discounts.index')
            ->with('success', 'Remise créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Discount $discount)
    {
        // Statistiques de la remise
        $stats = [
            'usage_count' => $discount->used_count,
            'remaining_uses' => $discount->usage_limit ? ($discount->usage_limit - $discount->used_count) : null,
            'is_expired' => $discount->expires_at && $discount->expires_at < now(),
            'is_active' => $discount->is_active && (!$discount->expires_at || $discount->expires_at > now()),
        ];

        return view('discounts.show', compact('discount', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Discount $discount)
    {
        return view('discounts.edit', compact('discount'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Discount $discount)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['nullable', 'string', 'max:50', Rule::unique('discounts')->ignore($discount->id)],
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'used_count' => 'nullable|integer|min:0',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'is_active' => 'boolean',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Validation spécifique selon le type
        if ($data['type'] === 'percentage' && $data['value'] > 100) {
            return redirect()->back()
                ->withErrors(['value' => 'Le pourcentage ne peut pas dépasser 100%.'])
                ->withInput();
        }

        $discount->update($data);

        return redirect()->route('discounts.index')
            ->with('success', 'Remise mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Discount $discount)
    {
        $discount->delete();

        return redirect()->route('discounts.index')
            ->with('success', 'Remise supprimée avec succès.');
    }

    /**
     * Toggle discount status
     */
    public function toggleStatus(Discount $discount)
    {
        $discount->update(['is_active' => !$discount->is_active]);
        
        $status = $discount->is_active ? 'activée' : 'désactivée';
        return redirect()->back()
            ->with('success', "Remise {$status} avec succès.");
    }

    /**
     * Validate discount code
     */
    public function validateCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'amount' => 'required|numeric|min:0'
        ]);

        $discount = Discount::where('code', $request->code)
            ->where('is_active', true)
            ->first();

        if (!$discount) {
            return response()->json([
                'success' => false,
                'message' => 'Code de remise invalide.'
            ]);
        }

        // Vérifier les dates
        if ($discount->starts_at && $discount->starts_at > now()) {
            return response()->json([
                'success' => false,
                'message' => 'Cette remise n\'est pas encore active.'
            ]);
        }

        if ($discount->expires_at && $discount->expires_at < now()) {
            return response()->json([
                'success' => false,
                'message' => 'Cette remise a expiré.'
            ]);
        }

        // Vérifier la limite d'utilisation
        if ($discount->usage_limit && $discount->used_count >= $discount->usage_limit) {
            return response()->json([
                'success' => false,
                'message' => 'Cette remise a atteint sa limite d\'utilisation.'
            ]);
        }

        // Vérifier le montant minimum
        if ($discount->min_amount && $request->amount < $discount->min_amount) {
            return response()->json([
                'success' => false,
                'message' => 'Le montant minimum requis est de ' . money($discount->min_amount) . '.'
            ]);
        }

        // Calculer la remise
        $discountAmount = $discount->calculateDiscount($request->amount);

        // Vérifier le montant maximum de remise
        if ($discount->max_amount && $discountAmount > $discount->max_amount) {
            $discountAmount = $discount->max_amount;
        }

        return response()->json([
            'success' => true,
            'discount' => [
                'id' => $discount->id,
                'name' => $discount->name,
                'type' => $discount->type,
                'value' => $discount->value,
                'amount' => $discountAmount,
                'final_amount' => $request->amount - $discountAmount
            ]
        ]);
    }

    /**
     * Apply discount
     */
    public function apply(Request $request)
    {
        $request->validate([
            'discount_id' => 'required|exists:discounts,id',
            'amount' => 'required|numeric|min:0'
        ]);

        $discount = Discount::find($request->discount_id);

        // Incrémenter le compteur d'utilisation
        $discount->increment('used_count');

        return response()->json([
            'success' => true,
            'message' => 'Remise appliquée avec succès.',
            'discount_amount' => $discount->calculateDiscount($request->amount)
        ]);
    }

    /**
     * Bulk operations on discounts
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'discount_ids' => 'required|array|min:1',
            'discount_ids.*' => 'exists:discounts,id'
        ]);

        $discountIds = $request->discount_ids;
        $action = $request->action;
        $count = 0;

        switch ($action) {
            case 'activate':
                Discount::whereIn('id', $discountIds)->update(['is_active' => true]);
                $count = count($discountIds);
                break;
            case 'deactivate':
                Discount::whereIn('id', $discountIds)->update(['is_active' => false]);
                $count = count($discountIds);
                break;
            case 'delete':
                Discount::whereIn('id', $discountIds)->delete();
                $count = count($discountIds);
                break;
        }

        return redirect()->back()
            ->with('success', "Action '{$action}' appliquée à {$count} remise(s) avec succès.");
    }

    /**
     * Get discounts for API
     */
    public function apiIndex()
    {
        $discounts = Discount::where('is_active', true)
            ->where(function($query) {
                $query->whereNull('starts_at')
                      ->orWhere('starts_at', '<=', now());
            })
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'type', 'value', 'min_amount', 'max_amount']);

        return response()->json([
            'success' => true,
            'data' => $discounts
        ]);
    }
}

