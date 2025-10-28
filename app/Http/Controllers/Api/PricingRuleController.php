<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PricingRule;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PricingRuleController extends Controller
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
        $query = PricingRule::with(['product', 'category']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('product', function($productQuery) use ($search) {
                      $productQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('category', function($categoryQuery) use ($search) {
                      $categoryQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $pricingRules = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $pricingRules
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
            'type' => 'required|in:percentage_discount,fixed_discount,bulk_pricing,seasonal_pricing',
            'value' => 'required|numeric|min:0',
            'min_quantity' => 'nullable|integer|min:1',
            'max_quantity' => 'nullable|integer|min:1|gte:min_quantity',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'product_id' => 'nullable|exists:products,id',
            'category_id' => 'nullable|exists:product_categories,id',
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
            // Validate that either product_id or category_id is provided
            if (!$request->product_id && !$request->category_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Either product_id or category_id must be provided'
                ], 422);
            }

            $pricingRule = PricingRule::create([
                'name' => $request->name,
                'description' => $request->description,
                'type' => $request->type,
                'value' => $request->value,
                'min_quantity' => $request->min_quantity,
                'max_quantity' => $request->max_quantity,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'product_id' => $request->product_id,
                'category_id' => $request->category_id,
                'is_active' => $request->boolean('is_active', true),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pricing rule created successfully',
                'data' => $pricingRule->load(['product', 'category'])
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PricingRule $pricingRule): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $pricingRule->load(['product', 'category'])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PricingRule $pricingRule): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:percentage_discount,fixed_discount,bulk_pricing,seasonal_pricing',
            'value' => 'required|numeric|min:0',
            'min_quantity' => 'nullable|integer|min:1',
            'max_quantity' => 'nullable|integer|min:1|gte:min_quantity',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'product_id' => 'nullable|exists:products,id',
            'category_id' => 'nullable|exists:product_categories,id',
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
            // Validate that either product_id or category_id is provided
            if (!$request->product_id && !$request->category_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Either product_id or category_id must be provided'
                ], 422);
            }

            $pricingRule->update([
                'name' => $request->name,
                'description' => $request->description,
                'type' => $request->type,
                'value' => $request->value,
                'min_quantity' => $request->min_quantity,
                'max_quantity' => $request->max_quantity,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'product_id' => $request->product_id,
                'category_id' => $request->category_id,
                'is_active' => $request->boolean('is_active', $pricingRule->is_active),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pricing rule updated successfully',
                'data' => $pricingRule->fresh(['product', 'category'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PricingRule $pricingRule): JsonResponse
    {
        try {
            $pricingRule->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pricing rule deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle pricing rule active status.
     */
    public function toggleStatus(PricingRule $pricingRule): JsonResponse
    {
        try {
            $pricingRule->update(['is_active' => !$pricingRule->is_active]);
            
            $status = $pricingRule->is_active ? 'activated' : 'deactivated';
            
            return response()->json([
                'success' => true,
                'message' => "Pricing rule {$status} successfully",
                'data' => $pricingRule
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error changing pricing rule status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test pricing rule.
     */
    public function test(Request $request, PricingRule $pricingRule): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $product = Product::find($request->product_id);
            $quantity = $request->quantity;
            
            // Calculate original price
            $originalPrice = $product->price * $quantity;
            
            // Apply pricing rule
            $discountedPrice = $this->applyPricingRule($pricingRule, $product, $quantity);
            
            $result = [
                'original_price' => $originalPrice,
                'discounted_price' => $discountedPrice,
                'savings' => $originalPrice - $discountedPrice,
                'savings_percentage' => $originalPrice > 0 ? (($originalPrice - $discountedPrice) / $originalPrice) * 100 : 0,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Pricing rule test completed successfully',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error testing pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions on pricing rules.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'pricing_rule_ids' => 'required|array|min:1',
            'pricing_rule_ids.*' => 'exists:pricing_rules,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $pricingRuleIds = $request->pricing_rule_ids;
        $action = $request->action;
        $count = 0;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'activate':
                    PricingRule::whereIn('id', $pricingRuleIds)->update(['is_active' => true]);
                    $count = count($pricingRuleIds);
                    break;

                case 'deactivate':
                    PricingRule::whereIn('id', $pricingRuleIds)->update(['is_active' => false]);
                    $count = count($pricingRuleIds);
                    break;

                case 'delete':
                    PricingRule::whereIn('id', $pricingRuleIds)->delete();
                    $count = count($pricingRuleIds);
                    break;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Bulk action '{$action}' applied to {$count} pricing rule(s) successfully"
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
     * Get pricing rule statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_pricing_rules' => PricingRule::count(),
            'active_pricing_rules' => PricingRule::where('is_active', true)->count(),
            'inactive_pricing_rules' => PricingRule::where('is_active', false)->count(),
            'by_type' => PricingRule::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type'),
            'by_product' => PricingRule::with('product')
                ->selectRaw('product_id, COUNT(*) as count')
                ->whereNotNull('product_id')
                ->groupBy('product_id')
                ->get()
                ->map(function($item) {
                    return [
                        'product' => $item->product,
                        'count' => $item->count
                    ];
                }),
            'by_category' => PricingRule::with('category')
                ->selectRaw('category_id, COUNT(*) as count')
                ->whereNotNull('category_id')
                ->groupBy('category_id')
                ->get()
                ->map(function($item) {
                    return [
                        'category' => $item->category,
                        'count' => $item->count
                    ];
                }),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get active pricing rules.
     */
    public function active(): JsonResponse
    {
        $pricingRules = PricingRule::where('is_active', true)
            ->with(['product', 'category'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pricingRules
        ]);
    }

    /**
     * Apply pricing rule to calculate discounted price.
     */
    private function applyPricingRule(PricingRule $rule, Product $product, int $quantity): float
    {
        // Check if rule applies to this product
        if ($rule->product_id && $rule->product_id !== $product->id) {
            return $product->price * $quantity;
        }

        // Check if rule applies to this category
        if ($rule->category_id && $rule->category_id !== $product->category_id) {
            return $product->price * $quantity;
        }

        // Check quantity constraints
        if ($rule->min_quantity && $quantity < $rule->min_quantity) {
            return $product->price * $quantity;
        }

        if ($rule->max_quantity && $quantity > $rule->max_quantity) {
            return $product->price * $quantity;
        }

        // Check date constraints
        $now = now();
        if ($rule->start_date && $now->lt($rule->start_date)) {
            return $product->price * $quantity;
        }

        if ($rule->end_date && $now->gt($rule->end_date)) {
            return $product->price * $quantity;
        }

        // Apply the rule
        $originalPrice = $product->price * $quantity;

        switch ($rule->type) {
            case 'percentage_discount':
                return $originalPrice * (1 - $rule->value / 100);
            case 'fixed_discount':
                return max(0, $originalPrice - $rule->value);
            case 'bulk_pricing':
                return $originalPrice * (1 - $rule->value / 100);
            case 'seasonal_pricing':
                return $originalPrice * (1 - $rule->value / 100);
            default:
                return $originalPrice;
        }
    }
}