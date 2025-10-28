<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class TaxRateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission.soft:manage_settings');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $taxRate = TaxRate::create([
                'name' => $request->name,
                'description' => $request->description,
                'rate' => $request->rate,
                'is_active' => $request->boolean('is_active', true),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tax rate created successfully',
                'data' => $taxRate
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating tax rate: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TaxRate $taxRate): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $taxRate
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TaxRate $taxRate): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $taxRate->update([
                'name' => $request->name,
                'description' => $request->description,
                'rate' => $request->rate,
                'is_active' => $request->boolean('is_active', $taxRate->is_active),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tax rate updated successfully',
                'data' => $taxRate
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating tax rate: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TaxRate $taxRate): JsonResponse
    {
        try {
            // Check if tax rate is used in products
            $usedInProducts = $taxRate->products()->count();
            
            if ($usedInProducts > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'This tax rate cannot be deleted because it is used in products'
                ], 422);
            }

            $taxRate->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tax rate deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting tax rate: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle tax rate active status.
     */
    public function toggleStatus(TaxRate $taxRate): JsonResponse
    {
        try {
            $taxRate->update(['is_active' => !$taxRate->is_active]);
            
            $status = $taxRate->is_active ? 'activated' : 'deactivated';
            
            return response()->json([
                'success' => true,
                'message' => "Tax rate {$status} successfully",
                'data' => $taxRate
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error changing tax rate status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions on tax rates.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'tax_rate_ids' => 'required|array|min:1',
            'tax_rate_ids.*' => 'exists:tax_rates,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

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
                        return response()->json([
                            'success' => false,
                            'message' => 'Some tax rates cannot be deleted because they are used in products'
                        ], 422);
                    }
                    
                    TaxRate::whereIn('id', $taxRateIds)->delete();
                    $count = count($taxRateIds);
                    break;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Bulk action '{$action}' applied to {$count} tax rate(s) successfully"
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error performing bulk action: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tax rate statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_tax_rates' => TaxRate::count(),
            'active_tax_rates' => TaxRate::where('is_active', true)->count(),
            'inactive_tax_rates' => TaxRate::where('is_active', false)->count(),
            'average_rate' => TaxRate::where('is_active', true)->avg('rate'),
            'highest_rate' => TaxRate::where('is_active', true)->max('rate'),
            'lowest_rate' => TaxRate::where('is_active', true)->min('rate'),
            'by_rate_range' => [
                '0-5%' => TaxRate::where('is_active', true)->whereBetween('rate', [0, 5])->count(),
                '5-10%' => TaxRate::where('is_active', true)->whereBetween('rate', [5, 10])->count(),
                '10-20%' => TaxRate::where('is_active', true)->whereBetween('rate', [10, 20])->count(),
                '20%+' => TaxRate::where('is_active', true)->where('rate', '>', 20)->count(),
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get active tax rates.
     */
    public function active(): JsonResponse
    {
        $taxRates = TaxRate::where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $taxRates
        ]);
    }
}