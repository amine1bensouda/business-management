<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher la gestion des stocks
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Filtres
        if ($request->has('status')) {
            switch ($request->status) {
                case 'low_stock':
                    $query->where('stock_quantity', '<=', DB::raw('min_stock'));
                    break;
                case 'out_of_stock':
                    $query->where('stock_quantity', 0);
                    break;
                case 'active':
                    $query->where('is_active', true);
                    break;
                case 'inactive':
                    $query->where('is_active', false);
                    break;
            }
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('stock_quantity', 'asc')->paginate(20);
        
        // Statistiques
        $stats = [
            'total_products' => Product::count(),
            'low_stock' => Product::where('stock_quantity', '<=', DB::raw('min_stock'))->count(),
            'out_of_stock' => Product::where('stock_quantity', 0)->count(),
            'total_value' => Product::sum(DB::raw('price * stock_quantity')),
        ];

        // Catégories pour le filtre
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('stock.index', compact('products', 'stats', 'categories'));
    }

    /**
     * Afficher l'historique des mouvements de stock
     */
    public function history(Product $product)
    {
        $movements = StockMovement::where('product_id', $product->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('stock.history', compact('product', 'movements'));
    }

    /**
     * Ajuster le stock d'un produit
     */
    public function adjust(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer',
            'type' => 'required|in:add,remove,set',
            'reason' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $oldStock = $product->stock_quantity;
            $adjustment = $request->quantity;

            switch ($request->type) {
                case 'add':
                    $newStock = $oldStock + $adjustment;
                    break;
                case 'remove':
                    $newStock = $oldStock - $adjustment;
                    break;
                case 'set':
                    $newStock = $adjustment;
                    break;
            }

            // Vérifier que le stock ne devient pas négatif
            if ($newStock < 0) {
                return redirect()->back()->with('error', 'Le stock ne peut pas être négatif.');
            }

            // Mettre à jour le stock
            $product->update(['stock_quantity' => $newStock]);

            // Enregistrer le mouvement
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'quantity' => $adjustment,
                'old_stock' => $oldStock,
                'new_stock' => $newStock,
                'reason' => $request->reason,
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Stock ajusté avec succès.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erreur lors de l\'ajustement du stock.');
        }
    }

    /**
     * Inventaire physique
     */
    public function inventory(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'inventory' => 'required|array',
                'inventory.*.product_id' => 'required|exists:products,id',
                'inventory.*.counted_quantity' => 'required|integer|min:0',
                'inventory.*.reason' => 'nullable|string|max:255',
            ]);

            DB::beginTransaction();
            try {
                foreach ($request->inventory as $item) {
                    $product = Product::find($item['product_id']);
                    $oldStock = $product->stock_quantity;
                    $countedQuantity = $item['counted_quantity'];
                    $difference = $countedQuantity - $oldStock;

                    if ($difference != 0) {
                        // Mettre à jour le stock
                        $product->update(['stock_quantity' => $countedQuantity]);

                        // Enregistrer le mouvement
                        StockMovement::create([
                            'product_id' => $product->id,
                            'user_id' => Auth::id(),
                            'type' => 'inventory',
                            'quantity' => $difference,
                            'old_stock' => $oldStock,
                            'new_stock' => $countedQuantity,
                            'reason' => $item['reason'] ?? 'Inventaire physique',
                        ]);
                    }
                }

                DB::commit();
                return redirect()->back()->with('success', 'Inventaire enregistré avec succès.');
            } catch (\Exception $e) {
                DB::rollback();
                return redirect()->back()->with('error', 'Erreur lors de l\'inventaire.');
            }
        }

        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('stock.inventory', compact('products'));
    }

    /**
     * Alertes de stock
     */
    public function alerts()
    {
        $lowStockProducts = Product::where('stock_quantity', '<=', DB::raw('min_stock'))
            ->where('is_active', true)
            ->orderBy('stock_quantity', 'asc')
            ->get();

        $outOfStockProducts = Product::where('stock_quantity', 0)
            ->where('is_active', true)
            ->get();

        return view('stock.alerts', compact('lowStockProducts', 'outOfStockProducts'));
    }

    /**
     * Rapports de stock
     */
    public function reports()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_value' => Product::sum(DB::raw('price * stock_quantity')),
            'total_cost' => Product::sum(DB::raw('cost_price * stock_quantity')),
            'low_stock_count' => Product::where('stock_quantity', '<=', DB::raw('min_stock'))->count(),
            'out_of_stock_count' => Product::where('stock_quantity', 0)->count(),
        ];

        // Top 10 des produits par valeur
        $topProductsByValue = Product::orderBy(DB::raw('price * stock_quantity'), 'desc')
            ->take(10)
            ->get();

        // Mouvements récents
        $recentMovements = StockMovement::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        return view('stock.reports', compact('stats', 'topProductsByValue', 'recentMovements'));
    }
}



