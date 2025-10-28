<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission.soft:manage_inventory');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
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
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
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
                        return response()->json([
                            'success' => false,
                            'message' => 'Insufficient stock. Current stock: ' . $currentStock
                        ], 422);
                    }
                    $newStock = $currentStock - $request->quantity;
                    break;
                case 'adjustment':
                    $newStock = $request->quantity;
                    break;
                case 'transfer':
                    if ($currentStock < $request->quantity) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Insufficient stock for transfer. Current stock: ' . $currentStock
                        ], 422);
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

            return response()->json([
                'success' => true,
                'message' => 'Stock movement created successfully',
                'data' => $stockMovement->load(['product', 'supplier'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating stock movement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(StockMovement $stockMovement): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $stockMovement->load(['product', 'supplier'])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockMovement $stockMovement): JsonResponse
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
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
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
                        return response()->json([
                            'success' => false,
                            'message' => 'Insufficient stock. Available stock: ' . $revertedStock
                        ], 422);
                    }
                    $newStock = $revertedStock - $request->quantity;
                    break;
                case 'adjustment':
                    $newStock = $request->quantity;
                    break;
                case 'transfer':
                    if ($revertedStock < $request->quantity) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Insufficient stock for transfer. Available stock: ' . $revertedStock
                        ], 422);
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

            return response()->json([
                'success' => true,
                'message' => 'Stock movement updated successfully',
                'data' => $stockMovement->fresh(['product', 'supplier'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error updating stock movement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockMovement $stockMovement): JsonResponse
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

            return response()->json([
                'success' => true,
                'message' => 'Stock movement deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting stock movement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions on stock movements.
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:delete',
            'stock_movement_ids' => 'required|array|min:1',
            'stock_movement_ids.*' => 'exists:stock_movements,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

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

            return response()->json([
                'success' => true,
                'message' => "Bulk action '{$action}' applied to {$count} stock movement(s) successfully"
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
     * Get stock movements by product.
     */
    public function byProduct(Product $product): JsonResponse
    {
        $stockMovements = StockMovement::where('product_id', $product->id)
            ->with(['supplier'])
            ->orderBy('movement_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $stockMovements
        ]);
    }

    /**
     * Get stock movements by supplier.
     */
    public function bySupplier(Supplier $supplier): JsonResponse
    {
        $stockMovements = StockMovement::where('supplier_id', $supplier->id)
            ->with(['product'])
            ->orderBy('movement_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $stockMovements
        ]);
    }

    /**
     * Get stock movement statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_movements' => StockMovement::count(),
            'by_type' => StockMovement::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type'),
            'by_product' => StockMovement::with('product')
                ->selectRaw('product_id, COUNT(*) as count')
                ->groupBy('product_id')
                ->get()
                ->map(function($item) {
                    return [
                        'product' => $item->product,
                        'count' => $item->count
                    ];
                }),
            'by_supplier' => StockMovement::with('supplier')
                ->selectRaw('supplier_id, COUNT(*) as count')
                ->whereNotNull('supplier_id')
                ->groupBy('supplier_id')
                ->get()
                ->map(function($item) {
                    return [
                        'supplier' => $item->supplier,
                        'count' => $item->count
                    ];
                }),
            'total_quantity_in' => StockMovement::where('type', 'in')->sum('quantity'),
            'total_quantity_out' => StockMovement::where('type', 'out')->sum('quantity'),
            'total_quantity_adjusted' => StockMovement::where('type', 'adjustment')->sum('quantity'),
            'total_quantity_transferred' => StockMovement::where('type', 'transfer')->sum('quantity'),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get recent stock movements.
     */
    public function recent(): JsonResponse
    {
        $stockMovements = StockMovement::with(['product', 'supplier'])
            ->orderBy('movement_date', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $stockMovements
        ]);
    }
}