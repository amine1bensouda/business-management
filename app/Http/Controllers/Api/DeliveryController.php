<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DeliveryController extends Controller
{
    /**
     * Display a listing of deliveries
     */
    public function index(Request $request): JsonResponse
    {
        $query = Delivery::with(['order.client', 'items.product']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by order
        if ($request->has('order_id')) {
            $query->where('order_id', $request->order_id);
        }

        // Filter by client
        if ($request->has('client_id')) {
            $query->whereHas('order', function($q) use ($request) {
                $q->where('client_id', $request->client_id);
            });
        }

        // Date range filter
        if ($request->has('date_from')) {
            $query->where('delivery_date', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->where('delivery_date', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('delivery_number', 'like', "%{$search}%")
                  ->orWhereHas('order.client', function($clientQuery) use ($search) {
                      $clientQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $deliveries = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $deliveries
        ]);
    }

    /**
     * Store a newly created delivery
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'delivery_date' => 'required|date',
            'delivery_address' => 'required|string',
            'tracking_number' => 'nullable|string',
            'carrier' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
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

            // Generate delivery number
            $deliveryNumber = 'DEL-' . date('Y') . '-' . str_pad(Delivery::count() + 1, 4, '0', STR_PAD_LEFT);

            $delivery = Delivery::create([
                'delivery_number' => $deliveryNumber,
                'order_id' => $request->order_id,
                'delivery_date' => $request->delivery_date,
                'delivery_address' => $request->delivery_address,
                'tracking_number' => $request->tracking_number,
                'carrier' => $request->carrier,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            $subtotal = 0;
            $vatAmount = 0;

            // Add items
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                $itemTotal = $item['quantity'] * $item['price'];
                $itemVat = $itemTotal * ($product->vat_rate / 100);

                $delivery->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $itemTotal,
                    'vat_rate' => $product->vat_rate,
                    'vat_amount' => $itemVat,
                ]);

                $subtotal += $itemTotal;
                $vatAmount += $itemVat;
            }

            $total = $subtotal + $vatAmount;

            $delivery->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Delivery created successfully',
                'data' => $delivery->load(['order.client', 'items.product'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating delivery: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified delivery
     */
    public function show(Delivery $delivery): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $delivery->load(['order.client', 'items.product'])
        ]);
    }

    /**
     * Update the specified delivery
     */
    public function update(Request $request, Delivery $delivery): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'sometimes|exists:orders,id',
            'delivery_date' => 'sometimes|date',
            'delivery_address' => 'sometimes|string',
            'tracking_number' => 'nullable|string',
            'carrier' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_transit,delivered,failed,returned',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $delivery->update($request->only([
            'order_id', 'delivery_date', 'delivery_address', 'tracking_number',
            'carrier', 'status', 'notes'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Delivery updated successfully',
            'data' => $delivery->load(['order.client', 'items.product'])
        ]);
    }

    /**
     * Remove the specified delivery
     */
    public function destroy(Delivery $delivery): JsonResponse
    {
        if ($delivery->status === 'delivered') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete delivered delivery'
            ], 403);
        }

        $delivery->delete();

        return response()->json([
            'success' => true,
            'message' => 'Delivery deleted successfully'
        ]);
    }

    /**
     * Change delivery status
     */
    public function changeStatus(Request $request, Delivery $delivery): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,in_transit,delivered,failed,returned'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $delivery->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Delivery status updated successfully',
            'data' => $delivery
        ]);
    }

    /**
     * Mark delivery as delivered
     */
    public function markAsDelivered(Delivery $delivery): JsonResponse
    {
        if ($delivery->status === 'delivered') {
            return response()->json([
                'success' => false,
                'message' => 'Delivery is already marked as delivered'
            ], 400);
        }

        $delivery->update(['status' => 'delivered']);

        return response()->json([
            'success' => true,
            'message' => 'Delivery marked as delivered successfully',
            'data' => $delivery
        ]);
    }

    /**
     * Get delivery statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_deliveries' => Delivery::count(),
            'total_amount' => Delivery::sum('total'),
            'pending_deliveries' => Delivery::where('status', 'pending')->count(),
            'in_transit_deliveries' => Delivery::where('status', 'in_transit')->count(),
            'delivered_deliveries' => Delivery::where('status', 'delivered')->count(),
            'failed_deliveries' => Delivery::where('status', 'failed')->count(),
            'returned_deliveries' => Delivery::where('status', 'returned')->count(),
            'status_breakdown' => Delivery::selectRaw('status, COUNT(*) as count, SUM(total) as amount')
                ->groupBy('status')
                ->get(),
            'monthly_stats' => Delivery::selectRaw('DATE_FORMAT(delivery_date, "%Y-%m") as month, COUNT(*) as count, SUM(total) as amount')
                ->where('delivery_date', '>=', now()->subMonths(12))
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}






