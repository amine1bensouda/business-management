<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:view_suppliers')->only(['index', 'show']);
        $this->middleware('permission:create_suppliers')->only(['store']);
        $this->middleware('permission:edit_suppliers')->only(['update']);
        $this->middleware('permission:delete_suppliers')->only(['destroy']);
    }

    /**
     * Display a listing of suppliers
     */
    public function index(Request $request): JsonResponse
    {
        $query = Supplier::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $status = $request->status === 'active' ? true : false;
            $query->where('is_active', $status);
        }

        // Filter by country
        if ($request->has('country')) {
            $query->where('country', $request->country);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $suppliers = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $suppliers
        ]);
    }

    /**
     * Store a newly created supplier
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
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
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        $supplier = Supplier::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Supplier created successfully',
            'data' => $supplier
        ], 201);
    }

    /**
     * Display the specified supplier
     */
    public function show(Supplier $supplier): JsonResponse
    {
        $supplier->load(['products']);

        // Supplier statistics
        $stats = [
            'total_products' => $supplier->products()->count(),
            'active_products' => $supplier->products()->where('is_active', true)->count(),
            'total_value' => $supplier->products()->sum(\DB::raw('price * stock_quantity')),
            'low_stock_products' => $supplier->products()->whereRaw('stock_quantity <= min_stock_level')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'supplier' => $supplier,
                'stats' => $stats
            ]
        ]);
    }

    /**
     * Update the specified supplier
     */
    public function update(Request $request, Supplier $supplier): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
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
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        $supplier->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Supplier updated successfully',
            'data' => $supplier
        ]);
    }

    /**
     * Remove the specified supplier
     */
    public function destroy(Supplier $supplier): JsonResponse
    {
        // Check if supplier has products
        if ($supplier->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete supplier with associated products'
            ], 422);
        }

        $supplier->delete();

        return response()->json([
            'success' => true,
            'message' => 'Supplier deleted successfully'
        ]);
    }

    /**
     * Toggle supplier status
     */
    public function toggleStatus(Supplier $supplier): JsonResponse
    {
        $supplier->update(['is_active' => !$supplier->is_active]);

        $status = $supplier->is_active ? 'activated' : 'deactivated';
        return response()->json([
            'success' => true,
            'message' => "Supplier {$status} successfully",
            'data' => $supplier
        ]);
    }

    /**
     * Get supplier statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_suppliers' => Supplier::count(),
            'active_suppliers' => Supplier::where('is_active', true)->count(),
            'inactive_suppliers' => Supplier::where('is_active', false)->count(),
            'suppliers_with_products' => Supplier::whereHas('products')->count(),
            'countries' => Supplier::distinct()->pluck('country')->filter()->count(),
            'country_breakdown' => Supplier::selectRaw('country, COUNT(*) as count')
                ->whereNotNull('country')
                ->groupBy('country')
                ->orderBy('count', 'desc')
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get active suppliers for dropdowns
     */
    public function active(): JsonResponse
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'contact_person', 'email', 'phone']);

        return response()->json([
            'success' => true,
            'data' => $suppliers
        ]);
    }

    /**
     * Bulk operations on suppliers
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'supplier_ids' => 'required|array|min:1',
            'supplier_ids.*' => 'exists:suppliers,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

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
                // Check if suppliers have products
                $usedSuppliers = Supplier::whereIn('id', $supplierIds)
                    ->whereHas('products')
                    ->count();
                
                if ($usedSuppliers > 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Some suppliers cannot be deleted because they have associated products'
                    ], 422);
                }
                
                Supplier::whereIn('id', $supplierIds)->delete();
                $count = count($supplierIds);
                break;
        }

        return response()->json([
            'success' => true,
            'message' => "Action '{$action}' applied to {$count} supplier(s) successfully"
        ]);
    }
}
