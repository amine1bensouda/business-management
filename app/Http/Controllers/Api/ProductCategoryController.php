<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:view_products')->only(['index', 'show']);
        $this->middleware('permission:create_products')->only(['store']);
        $this->middleware('permission:edit_products')->only(['update']);
        $this->middleware('permission:delete_products')->only(['destroy']);
    }

    /**
     * Display a listing of product categories
     */
    public function index(Request $request): JsonResponse
    {
        $query = ProductCategory::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by parent
        if ($request->has('parent_id')) {
            if ($request->parent_id === 'null') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        // Filter by status
        if ($request->has('status')) {
            $status = $request->status === 'active' ? true : false;
            $query->where('is_active', $status);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $categories = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:product_categories',
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:product_categories,id',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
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

        $category = ProductCategory::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    /**
     * Display the specified category
     */
    public function show(ProductCategory $productCategory): JsonResponse
    {
        $productCategory->load(['products', 'parent', 'children']);

        // Category statistics
        $stats = [
            'total_products' => $productCategory->products()->count(),
            'active_products' => $productCategory->products()->where('is_active', true)->count(),
            'total_value' => $productCategory->products()->sum(\DB::raw('price * stock_quantity')),
            'subcategories' => $productCategory->children()->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'category' => $productCategory,
                'stats' => $stats
            ]
        ]);
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, ProductCategory $productCategory): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255|unique:product_categories,name,' . $productCategory->id,
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:product_categories,id',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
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

        $productCategory->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'data' => $productCategory
        ]);
    }

    /**
     * Remove the specified category
     */
    public function destroy(ProductCategory $productCategory): JsonResponse
    {
        // Check if category has products
        if ($productCategory->products()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with associated products'
            ], 422);
        }

        // Check if category has subcategories
        if ($productCategory->children()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete category with subcategories'
            ], 422);
        }

        $productCategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully'
        ]);
    }

    /**
     * Toggle category status
     */
    public function toggleStatus(ProductCategory $productCategory): JsonResponse
    {
        $productCategory->update(['is_active' => !$productCategory->is_active]);

        $status = $productCategory->is_active ? 'activated' : 'deactivated';
        return response()->json([
            'success' => true,
            'message' => "Category {$status} successfully",
            'data' => $productCategory
        ]);
    }

    /**
     * Get category statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_categories' => ProductCategory::count(),
            'active_categories' => ProductCategory::where('is_active', true)->count(),
            'inactive_categories' => ProductCategory::where('is_active', false)->count(),
            'categories_with_products' => ProductCategory::whereHas('products')->count(),
            'parent_categories' => ProductCategory::whereNull('parent_id')->count(),
            'subcategories' => ProductCategory::whereNotNull('parent_id')->count(),
            'category_hierarchy' => ProductCategory::with('children')
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'parent_id']),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get active categories for dropdowns
     */
    public function active(): JsonResponse
    {
        $categories = ProductCategory::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id']);

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Get category tree structure
     */
    public function tree(): JsonResponse
    {
        $categories = ProductCategory::with('children')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id', 'sort_order']);

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Bulk operations on categories
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:product_categories,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $categoryIds = $request->category_ids;
        $action = $request->action;
        $count = 0;

        switch ($action) {
            case 'activate':
                ProductCategory::whereIn('id', $categoryIds)->update(['is_active' => true]);
                $count = count($categoryIds);
                break;
            case 'deactivate':
                ProductCategory::whereIn('id', $categoryIds)->update(['is_active' => false]);
                $count = count($categoryIds);
                break;
            case 'delete':
                // Check if categories have products or subcategories
                $usedCategories = ProductCategory::whereIn('id', $categoryIds)
                    ->where(function($query) {
                        $query->whereHas('products')
                              ->orWhereHas('children');
                    })->count();
                
                if ($usedCategories > 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Some categories cannot be deleted because they contain products or subcategories'
                    ], 422);
                }
                
                ProductCategory::whereIn('id', $categoryIds)->delete();
                $count = count($categoryIds);
                break;
        }

        return response()->json([
            'success' => true,
            'message' => "Action '{$action}' applied to {$count} category(ies) successfully"
        ]);
    }
}
