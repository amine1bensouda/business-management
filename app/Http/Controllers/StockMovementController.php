<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:manage_inventory');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'supplier']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('product', function($productQuery) use ($search) {
                      $productQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('supplier', function($supplierQuery) use ($search) {
                      $supplierQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Filter by supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('movement_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('movement_date', '<=', $request->date_to);
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $stockMovements = $query->orderBy('movement_date', 'desc')->paginate($perPage);

        // Get filter options
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        return view('stock-movements.index', compact('stockMovements', 'products', 'suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        
        return view('stock-movements.create', compact('products', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out,adjustment,transfer',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
            'movement_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $product = Product::find($request->product_id);
            $currentStock = $product->stock_quantity;
            $newStock = $currentStock;

            // Calculate new stock based on movement type
            switch ($request->type) {
                case 'in':
                    $newStock = $currentStock + $request->quantity;
                    break;
                case 'out':
                    if ($currentStock < $request->quantity) {
                        return redirect()->back()
                            ->with('error', 'Stock insuffisant. Stock actuel: ' . $currentStock)
                            ->withInput();
                    }
                    $newStock = $currentStock - $request->quantity;
                    break;
                case 'adjustment':
                    $newStock = $request->quantity;
                    break;
                case 'transfer':
                    if ($currentStock < $request->quantity) {
                        return redirect()->back()
                            ->with('error', 'Stock insuffisant pour le transfert. Stock actuel: ' . $currentStock)
                            ->withInput();
                    }
                    $newStock = $currentStock - $request->quantity;
                    break;
            }

            // Create stock movement
            $stockMovement = StockMovement::create([
                'product_id' => $request->product_id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'unit_cost' => $request->unit_cost,
                'supplier_id' => $request->supplier_id,
                'reference' => $request->reference,
                'notes' => $request->notes,
                'movement_date' => $request->movement_date,
                'previous_stock' => $currentStock,
                'new_stock' => $newStock,
            ]);

            // Update product stock
            $product->update(['stock_quantity' => $newStock]);

            DB::commit();

            return redirect()->route('stock-movements.index')
                ->with('success', 'Mouvement de stock créé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la création du mouvement de stock: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(StockMovement $stockMovement)
    {
        return view('stock-movements.show', compact('stockMovement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockMovement $stockMovement)
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        
        return view('stock-movements.edit', compact('stockMovement', 'products', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockMovement $stockMovement)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out,adjustment,transfer',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
            'movement_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $product = Product::find($request->product_id);
            $currentStock = $product->stock_quantity;
            $oldMovement = $stockMovement;

            // Revert the old movement
            $revertedStock = $currentStock;
            switch ($oldMovement->type) {
                case 'in':
                    $revertedStock = $currentStock - $oldMovement->quantity;
                    break;
                case 'out':
                    $revertedStock = $currentStock + $oldMovement->quantity;
                    break;
                case 'adjustment':
                    $revertedStock = $oldMovement->previous_stock;
                    break;
                case 'transfer':
                    $revertedStock = $currentStock + $oldMovement->quantity;
                    break;
            }

            // Calculate new stock based on new movement
            $newStock = $revertedStock;
            switch ($request->type) {
                case 'in':
                    $newStock = $revertedStock + $request->quantity;
                    break;
                case 'out':
                    if ($revertedStock < $request->quantity) {
                        return redirect()->back()
                            ->with('error', 'Stock insuffisant. Stock disponible: ' . $revertedStock)
                            ->withInput();
                    }
                    $newStock = $revertedStock - $request->quantity;
                    break;
                case 'adjustment':
                    $newStock = $request->quantity;
                    break;
                case 'transfer':
                    if ($revertedStock < $request->quantity) {
                        return redirect()->back()
                            ->with('error', 'Stock insuffisant pour le transfert. Stock disponible: ' . $revertedStock)
                            ->withInput();
                    }
                    $newStock = $revertedStock - $request->quantity;
                    break;
            }

            // Update stock movement
            $stockMovement->update([
                'product_id' => $request->product_id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'unit_cost' => $request->unit_cost,
                'supplier_id' => $request->supplier_id,
                'reference' => $request->reference,
                'notes' => $request->notes,
                'movement_date' => $request->movement_date,
                'previous_stock' => $revertedStock,
                'new_stock' => $newStock,
            ]);

            // Update product stock
            $product->update(['stock_quantity' => $newStock]);

            DB::commit();

            return redirect()->route('stock-movements.index')
                ->with('success', 'Mouvement de stock mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du mouvement de stock: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockMovement $stockMovement)
    {
        try {
            DB::beginTransaction();

            $product = Product::find($stockMovement->product_id);
            $currentStock = $product->stock_quantity;

            // Revert the movement
            $revertedStock = $currentStock;
            switch ($stockMovement->type) {
                case 'in':
                    $revertedStock = $currentStock - $stockMovement->quantity;
                    break;
                case 'out':
                    $revertedStock = $currentStock + $stockMovement->quantity;
                    break;
                case 'adjustment':
                    $revertedStock = $stockMovement->previous_stock;
                    break;
                case 'transfer':
                    $revertedStock = $currentStock + $stockMovement->quantity;
                    break;
            }

            // Update product stock
            $product->update(['stock_quantity' => $revertedStock]);

            // Delete the movement
            $stockMovement->delete();

            DB::commit();

            return redirect()->route('stock-movements.index')
                ->with('success', 'Mouvement de stock supprimé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du mouvement de stock: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions on stock movements.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete',
            'stock_movement_ids' => 'required|array|min:1',
            'stock_movement_ids.*' => 'exists:stock_movements,id'
        ]);

        $stockMovementIds = $request->stock_movement_ids;
        $action = $request->action;
        $count = 0;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'delete':
                    foreach ($stockMovementIds as $movementId) {
                        $movement = StockMovement::find($movementId);
                        $product = Product::find($movement->product_id);
                        $currentStock = $product->stock_quantity;

                        // Revert the movement
                        $revertedStock = $currentStock;
                        switch ($movement->type) {
                            case 'in':
                                $revertedStock = $currentStock - $movement->quantity;
                                break;
                            case 'out':
                                $revertedStock = $currentStock + $movement->quantity;
                                break;
                            case 'adjustment':
                                $revertedStock = $movement->previous_stock;
                                break;
                            case 'transfer':
                                $revertedStock = $currentStock + $movement->quantity;
                                break;
                        }

                        // Update product stock
                        $product->update(['stock_quantity' => $revertedStock]);

                        // Delete the movement
                        $movement->delete();
                    }
                    $count = count($stockMovementIds);
                    break;
            }

            DB::commit();

            return redirect()->back()
                ->with('success', "Action '{$action}' appliquée à {$count} mouvement(s) de stock avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'action en lot: ' . $e->getMessage());
        }
    }

    /**
     * Export stock movements.
     */
    public function export(Request $request)
    {
        $query = StockMovement::with(['product', 'supplier']);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('product', function($productQuery) use ($search) {
                      $productQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('supplier', function($supplierQuery) use ($search) {
                      $supplierQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('movement_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('movement_date', '<=', $request->date_to);
        }

        $stockMovements = $query->orderBy('movement_date', 'desc')->get();

        $filename = 'stock_movements_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($stockMovements) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['ID', 'Produit', 'Type', 'Quantité', 'Coût Unitaire', 'Fournisseur', 'Référence', 'Notes', 'Date', 'Stock Précédent', 'Nouveau Stock', 'Créé le']);
            
            // Add data rows
            foreach ($stockMovements as $movement) {
                fputcsv($file, [
                    $movement->id,
                    $movement->product ? $movement->product->name : '',
                    $movement->type,
                    $movement->quantity,
                    $movement->unit_cost,
                    $movement->supplier ? $movement->supplier->name : '',
                    $movement->reference,
                    $movement->notes,
                    $movement->movement_date->format('d/m/Y'),
                    $movement->previous_stock,
                    $movement->new_stock,
                    $movement->created_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API index for stock movements.
     */
    public function apiIndex(Request $request)
    {
        $query = StockMovement::with(['product', 'supplier']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('product', function($productQuery) use ($search) {
                      $productQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('supplier', function($supplierQuery) use ($search) {
                      $supplierQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Filter by supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('movement_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('movement_date', '<=', $request->date_to);
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $stockMovements = $query->orderBy('movement_date', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $stockMovements
        ]);
    }
}