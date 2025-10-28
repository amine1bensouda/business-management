<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;

class ProductCategoryController extends Controller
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
        $query = ProductCategory::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $categories = $query->paginate(15)->appends(request()->query());

        // Statistiques
        $stats = [
            'total' => ProductCategory::count(),
            'active' => ProductCategory::where('is_active', true)->count(),
            'with_products' => ProductCategory::whereHas('products')->count(),
        ];

        return view('product-categories.index', compact('categories', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $parentCategories = ProductCategory::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
            
        return view('product-categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:product_categories',
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:product_categories,id',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Gestion de l'image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = \Str::slug($data['name']) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $data['image'] = $image->storeAs('categories', $filename, 'public');
        }

        ProductCategory::create($data);

        return redirect()->route('product-categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductCategory $productCategory)
    {
        $productCategory->load(['products', 'parent', 'children']);
        
        // Statistiques de la catégorie
        $stats = [
            'total_products' => $productCategory->products()->count(),
            'active_products' => $productCategory->products()->where('is_active', true)->count(),
            'total_value' => $productCategory->products()->sum(DB::raw('price * stock_quantity')),
            'subcategories' => $productCategory->children()->count(),
        ];

        return view('product-categories.show', compact('productCategory', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductCategory $productCategory)
    {
        $parentCategories = ProductCategory::whereNull('parent_id')
            ->where('is_active', true)
            ->where('id', '!=', $productCategory->id)
            ->orderBy('name')
            ->get();
            
        return view('product-categories.edit', compact('productCategory', 'parentCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductCategory $productCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name,' . $productCategory->id,
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:product_categories,id',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($productCategory->image) {
                \Storage::disk('public')->delete($productCategory->image);
            }
            
            $image = $request->file('image');
            $filename = \Str::slug($data['name']) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $data['image'] = $image->storeAs('categories', $filename, 'public');
        }

        $productCategory->update($data);

        return redirect()->route('product-categories.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductCategory $productCategory)
    {
        // Vérifier si la catégorie a des produits
        if ($productCategory->products()->count() > 0) {
            return redirect()->route('product-categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.');
        }

        // Vérifier si la catégorie a des sous-catégories
        if ($productCategory->children()->count() > 0) {
            return redirect()->route('product-categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des sous-catégories.');
        }

        // Supprimer l'image si elle existe
        if ($productCategory->image) {
            \Storage::disk('public')->delete($productCategory->image);
        }

        $productCategory->delete();

        return redirect()->route('product-categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }

    /**
     * Toggle category status
     */
    public function toggleStatus(ProductCategory $productCategory)
    {
        $productCategory->update(['is_active' => !$productCategory->is_active]);
        
        $status = $productCategory->is_active ? 'activée' : 'désactivée';
        return redirect()->back()
            ->with('success', "Catégorie {$status} avec succès.");
    }

    /**
     * Bulk operations on categories
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:product_categories,id'
        ]);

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
                // Vérifier que les catégories n'ont pas de produits ou sous-catégories
                $usedCategories = ProductCategory::whereIn('id', $categoryIds)
                    ->where(function($query) {
                        $query->whereHas('products')
                              ->orWhereHas('children');
                    })->count();
                
                if ($usedCategories > 0) {
                    return redirect()->back()
                        ->with('error', 'Certaines catégories ne peuvent pas être supprimées car elles contiennent des produits ou des sous-catégories.');
                }
                
                ProductCategory::whereIn('id', $categoryIds)->delete();
                $count = count($categoryIds);
                break;
        }

        return redirect()->back()
            ->with('success', "Action '{$action}' appliquée à {$count} catégorie(s) avec succès.");
    }

    /**
     * Get categories for API
     */
    public function apiIndex()
    {
        $categories = ProductCategory::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id']);

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }
}

