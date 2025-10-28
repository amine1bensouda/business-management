<?php

namespace App\Http\Controllers;

use App\Models\PricingRule;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PricingRuleController extends Controller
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

        return view('pricing-rules.index', compact('pricingRules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $categories = ProductCategory::where('is_active', true)->orderBy('name')->get();
        
        return view('pricing-rules.create', compact('products', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Validate that either product_id or category_id is provided
            if (!$request->product_id && !$request->category_id) {
                return redirect()->back()
                    ->with('error', 'Vous devez sélectionner un produit ou une catégorie.')
                    ->withInput();
            }

            PricingRule::create([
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

            return redirect()->route('pricing-rules.index')
                ->with('success', 'Règle de tarification créée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la règle de tarification: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PricingRule $pricingRule)
    {
        return view('pricing-rules.show', compact('pricingRule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PricingRule $pricingRule)
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $categories = ProductCategory::where('is_active', true)->orderBy('name')->get();
        
        return view('pricing-rules.edit', compact('pricingRule', 'products', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PricingRule $pricingRule)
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
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Validate that either product_id or category_id is provided
            if (!$request->product_id && !$request->category_id) {
                return redirect()->back()
                    ->with('error', 'Vous devez sélectionner un produit ou une catégorie.')
                    ->withInput();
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

            return redirect()->route('pricing-rules.index')
                ->with('success', 'Règle de tarification mise à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour de la règle de tarification: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PricingRule $pricingRule)
    {
        try {
            $pricingRule->delete();

            return redirect()->route('pricing-rules.index')
                ->with('success', 'Règle de tarification supprimée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de la règle de tarification: ' . $e->getMessage());
        }
    }

    /**
     * Toggle pricing rule active status.
     */
    public function toggleStatus(PricingRule $pricingRule)
    {
        try {
            $pricingRule->update(['is_active' => !$pricingRule->is_active]);
            
            $status = $pricingRule->is_active ? 'activée' : 'désactivée';
            
            return redirect()->back()
                ->with('success', "Règle de tarification {$status} avec succès.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du changement de statut: ' . $e->getMessage());
        }
    }

    /**
     * Test pricing rule.
     */
    public function test(Request $request, PricingRule $pricingRule)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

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

            return redirect()->back()
                ->with('test_result', $result)
                ->with('success', 'Test de la règle de tarification effectué avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors du test de la règle de tarification: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions on pricing rules.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'pricing_rule_ids' => 'required|array|min:1',
            'pricing_rule_ids.*' => 'exists:pricing_rules,id'
        ]);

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

            return redirect()->back()
                ->with('success', "Action '{$action}' appliquée à {$count} règle(s) de tarification avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'action en lot: ' . $e->getMessage());
        }
    }

    /**
     * Export pricing rules.
     */
    public function export(Request $request)
    {
        $query = PricingRule::with(['product', 'category']);

        // Apply filters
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

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $pricingRules = $query->orderBy('created_at', 'desc')->get();

        $filename = 'pricing_rules_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($pricingRules) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['ID', 'Nom', 'Description', 'Type', 'Valeur', 'Quantité Min', 'Quantité Max', 'Date Début', 'Date Fin', 'Produit', 'Catégorie', 'Actif', 'Créé le', 'Mis à jour le']);
            
            // Add data rows
            foreach ($pricingRules as $rule) {
                fputcsv($file, [
                    $rule->id,
                    $rule->name,
                    $rule->description,
                    $rule->type,
                    $rule->value,
                    $rule->min_quantity,
                    $rule->max_quantity,
                    $rule->start_date ? $rule->start_date->format('d/m/Y') : '',
                    $rule->end_date ? $rule->end_date->format('d/m/Y') : '',
                    $rule->product ? $rule->product->name : '',
                    $rule->category ? $rule->category->name : '',
                    $rule->is_active ? 'Oui' : 'Non',
                    $rule->created_at->format('d/m/Y H:i'),
                    $rule->updated_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API index for pricing rules.
     */
    public function apiIndex(Request $request)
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