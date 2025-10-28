<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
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
        $query = Product::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Filtrage par catégorie
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filtrage par stock
        if ($request->filled('stock')) {
            if ($request->stock === 'low') {
                $query->lowStock();
            } elseif ($request->stock === 'out') {
                $query->where('stock_quantity', 0);
            }
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->paginate(15)->appends(request()->query());

        // Statistiques
        $stats = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'low_stock' => Product::lowStock()->count(),
            'out_of_stock' => Product::where('stock_quantity', 0)->count(),
        ];

        return view('products.index', compact('products', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Product::distinct()->pluck('category')->filter()->sort()->values();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        // Gestion de l'image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = Str::slug($data['name']) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $data['image'] = $image->storeAs('products', $filename, 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['quoteItems', 'invoiceItems', 'orderItems']);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Product::distinct()->pluck('category')->filter()->sort()->values();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            
            $image = $request->file('image');
            $filename = Str::slug($data['name']) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $data['image'] = $image->storeAs('products', $filename, 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Produit modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Vérifier si le produit est utilisé dans des commandes/devis/factures
        if ($product->quoteItems()->exists() || $product->invoiceItems()->exists() || $product->orderItems()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Impossible de supprimer ce produit car il est utilisé dans des commandes, devis ou factures.');
        }

        // Supprimer l'image si elle existe
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }

    /**
     * Toggle product status
     */
    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        
        $status = $product->is_active ? 'activé' : 'désactivé';
        return redirect()->back()
            ->with('success', "Produit {$status} avec succès.");
    }

    /**
     * Update stock quantity
     */
    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock_quantity' => 'required|integer|min:0',
            'action' => 'required|in:set,add,subtract'
        ]);

        $currentStock = $product->stock_quantity;
        $newStock = $request->stock_quantity;

        switch ($request->action) {
            case 'set':
                $product->update(['stock_quantity' => $newStock]);
                break;
            case 'add':
                $product->update(['stock_quantity' => $currentStock + $newStock]);
                break;
            case 'subtract':
                $product->update(['stock_quantity' => max(0, $currentStock - $newStock)]);
                break;
        }

        return redirect()->back()
            ->with('success', 'Stock mis à jour avec succès.');
    }

    /**
     * Bulk operations on products
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete,update_stock,update_price',
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id'
        ]);

        $productIds = $request->product_ids;
        $action = $request->action;
        $count = 0;

        switch ($action) {
            case 'activate':
                Product::whereIn('id', $productIds)->update(['is_active' => true]);
                $count = count($productIds);
                break;
            case 'deactivate':
                Product::whereIn('id', $productIds)->update(['is_active' => false]);
                $count = count($productIds);
                break;
            case 'delete':
                // Vérifier que les produits ne sont pas utilisés
                $usedProducts = Product::whereIn('id', $productIds)
                    ->where(function($query) {
                        $query->whereHas('quoteItems')
                              ->orWhereHas('invoiceItems')
                              ->orWhereHas('orderItems');
                    })->count();
                
                if ($usedProducts > 0) {
                    return redirect()->back()
                        ->with('error', 'Certains produits ne peuvent pas être supprimés car ils sont utilisés dans des commandes, devis ou factures.');
                }
                
                Product::whereIn('id', $productIds)->delete();
                $count = count($productIds);
                break;
            case 'update_stock':
                $request->validate([
                    'stock_quantity' => 'required|integer|min:0',
                    'stock_action' => 'required|in:set,add,subtract'
                ]);
                
                foreach ($productIds as $productId) {
                    $product = Product::find($productId);
                    $currentStock = $product->stock_quantity;
                    $newStock = $request->stock_quantity;
                    
                    switch ($request->stock_action) {
                        case 'set':
                            $product->update(['stock_quantity' => $newStock]);
                            break;
                        case 'add':
                            $product->update(['stock_quantity' => $currentStock + $newStock]);
                            break;
                        case 'subtract':
                            $product->update(['stock_quantity' => max(0, $currentStock - $newStock)]);
                            break;
                    }
                }
                $count = count($productIds);
                break;
            case 'update_price':
                $request->validate([
                    'price_action' => 'required|in:set,percentage_increase,percentage_decrease',
                    'price_value' => 'required|numeric|min:0'
                ]);
                
                foreach ($productIds as $productId) {
                    $product = Product::find($productId);
                    $currentPrice = $product->price;
                    $priceValue = $request->price_value;
                    
                    switch ($request->price_action) {
                        case 'set':
                            $product->update(['price' => $priceValue]);
                            break;
                        case 'percentage_increase':
                            $newPrice = $currentPrice * (1 + $priceValue / 100);
                            $product->update(['price' => $newPrice]);
                            break;
                        case 'percentage_decrease':
                            $newPrice = $currentPrice * (1 - $priceValue / 100);
                            $product->update(['price' => max(0, $newPrice)]);
                            break;
                    }
                }
                $count = count($productIds);
                break;
        }

        return redirect()->back()
            ->with('success', "Action '{$action}' appliquée à {$count} produit(s) avec succès.");
    }

    /**
     * Import products from CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file');
        $path = $file->store('temp');
        $fullPath = storage_path('app/' . $path);

        $imported = 0;
        $errors = [];

        if (($handle = fopen($fullPath, 'r')) !== FALSE) {
            $header = fgetcsv($handle, 1000, ',');
            
            while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                try {
                    $productData = array_combine($header, $data);
                    
                    // Validation des données
                    $validatedData = [
                        'name' => $productData['name'] ?? '',
                        'sku' => $productData['sku'] ?? '',
                        'description' => $productData['description'] ?? '',
                        'price' => floatval($productData['price'] ?? 0),
                        'cost_price' => floatval($productData['cost_price'] ?? 0),
                        'stock_quantity' => intval($productData['stock_quantity'] ?? 0),
                        'min_stock_level' => intval($productData['min_stock_level'] ?? 0),
                        'unit' => $productData['unit'] ?? 'pcs',
                        'vat_rate' => floatval($productData['vat_rate'] ?? 20),
                        'category' => $productData['category'] ?? '',
                        'is_active' => filter_var($productData['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN)
                    ];

                    Product::create($validatedData);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Ligne " . ($imported + count($errors) + 1) . ": " . $e->getMessage();
                }
            }
            fclose($handle);
        }

        // Nettoyer le fichier temporaire
        unlink($fullPath);

        $message = "Import terminé: {$imported} produit(s) importé(s)";
        if (!empty($errors)) {
            $message .= ", " . count($errors) . " erreur(s)";
        }

        return redirect()->back()
            ->with('success', $message)
            ->with('import_errors', $errors);
    }

    /**
     * Export products to CSV
     */
    public function export(Request $request)
    {
        $query = Product::query();

        // Appliquer les mêmes filtres que dans index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('stock')) {
            if ($request->stock === 'low') {
                $query->lowStock();
            } elseif ($request->stock === 'out') {
                $query->where('stock_quantity', 0);
            }
        }

        $products = $query->get();

        $filename = 'products_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, [
                'ID', 'Nom', 'SKU', 'Description', 'Prix', 'Prix de revient',
                'Stock', 'Stock minimum', 'Unité', 'TVA (%)', 'Catégorie', 'Actif',
                'Date de création', 'Date de modification'
            ]);

            // Données
            foreach ($products as $product) {
                fputcsv($file, [
                    $product->id,
                    $product->name,
                    $product->sku,
                    $product->description,
                    $product->price,
                    $product->cost_price,
                    $product->stock_quantity,
                    $product->min_stock_level,
                    $product->unit,
                    $product->vat_rate,
                    $product->category,
                    $product->is_active ? 'Oui' : 'Non',
                    $product->created_at->format('Y-m-d H:i:s'),
                    $product->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get product statistics
     */
    public function statistics()
    {
        $stats = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'inactive' => Product::where('is_active', false)->count(),
            'low_stock' => Product::lowStock()->count(),
            'out_of_stock' => Product::where('stock_quantity', 0)->count(),
            'categories' => Product::distinct()->pluck('category')->filter()->count(),
            'total_value' => Product::sum(DB::raw('price * stock_quantity')),
            'total_cost' => Product::sum(DB::raw('cost_price * stock_quantity')),
        ];

        return response()->json($stats);
    }

    /**
     * Generate barcode for product
     */
    public function generateBarcode(Product $product)
    {
        // Générer un code-barres EAN-13 basé sur l'ID du produit
        $barcode = str_pad($product->id, 12, '0', STR_PAD_LEFT);
        $barcode = '2' . $barcode; // Préfixe pour identifier nos produits
        
        // Calculer la clé de contrôle EAN-13
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += intval($barcode[$i]) * (($i % 2 == 0) ? 1 : 3);
        }
        $checkDigit = (10 - ($sum % 10)) % 10;
        $barcode .= $checkDigit;

        $product->update(['barcode' => $barcode]);

        return redirect()->back()
            ->with('success', "Code-barres généré: {$barcode}");
    }
}
