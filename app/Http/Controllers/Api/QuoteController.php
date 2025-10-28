<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class QuoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:view_quotes')->only(['index', 'show']);
        $this->middleware('permission:create_quotes')->only(['store']);
        $this->middleware('permission:edit_quotes')->only(['update']);
        $this->middleware('permission:delete_quotes')->only(['destroy']);
    }

    /**
     * Display a listing of quotes
     */
    public function index(Request $request): JsonResponse
    {
        $query = Quote::with(['client', 'items.product']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by client
        if ($request->has('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        // Date range filter
        if ($request->has('date_from')) {
            $query->where('quote_date', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->where('quote_date', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('quote_number', 'like', "%{$search}%")
                  ->orWhereHas('client', function($clientQuery) use ($search) {
                      $clientQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $quotes = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $quotes
        ]);
    }

    /**
     * Store a newly created quote
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:clients,id',
            'quote_date' => 'required|date',
            'valid_until' => 'required|date|after:quote_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'billing_address' => 'nullable|string',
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

            // Generate quote number
            $quoteNumber = 'QUO-' . date('Y') . '-' . str_pad(Quote::count() + 1, 4, '0', STR_PAD_LEFT);

            $quote = Quote::create([
                'quote_number' => $quoteNumber,
                'client_id' => $request->client_id,
                'quote_date' => $request->quote_date,
                'valid_until' => $request->valid_until,
                'status' => 'draft',
                'notes' => $request->notes,
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->billing_address,
            ]);

            $subtotal = 0;
            $vatAmount = 0;

            // Add items
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                $itemTotal = $item['quantity'] * $item['price'];
                $itemVat = $itemTotal * ($product->vat_rate / 100);

                $quote->items()->create([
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

            $quote->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Quote created successfully',
                'data' => $quote->load(['client', 'items.product'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating quote: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified quote
     */
    public function show(Quote $quote): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $quote->load(['client', 'items.product'])
        ]);
    }

    /**
     * Update the specified quote
     */
    public function update(Request $request, Quote $quote): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'sometimes|exists:clients,id',
            'quote_date' => 'sometimes|date',
            'valid_until' => 'sometimes|date',
            'status' => 'sometimes|in:draft,sent,accepted,rejected,expired',
            'notes' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'billing_address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $quote->update($request->only([
            'client_id', 'quote_date', 'valid_until', 'status',
            'notes', 'shipping_address', 'billing_address'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Quote updated successfully',
            'data' => $quote->load(['client', 'items.product'])
        ]);
    }

    /**
     * Remove the specified quote
     */
    public function destroy(Quote $quote): JsonResponse
    {
        if ($quote->status === 'accepted') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete accepted quote'
            ], 403);
        }

        $quote->delete();

        return response()->json([
            'success' => true,
            'message' => 'Quote deleted successfully'
        ]);
    }

    /**
     * Change quote status
     */
    public function changeStatus(Request $request, Quote $quote): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:draft,sent,accepted,rejected,expired'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $quote->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Quote status updated successfully',
            'data' => $quote
        ]);
    }

    /**
     * Convert quote to invoice
     */
    public function convertToInvoice(Quote $quote): JsonResponse
    {
        if ($quote->status !== 'accepted') {
            return response()->json([
                'success' => false,
                'message' => 'Only accepted quotes can be converted to invoices'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Generate invoice number
            $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad(\App\Models\Invoice::count() + 1, 4, '0', STR_PAD_LEFT);

            $invoice = \App\Models\Invoice::create([
                'invoice_number' => $invoiceNumber,
                'client_id' => $quote->client_id,
                'quote_id' => $quote->id,
                'invoice_date' => now(),
                'due_date' => now()->addDays(30),
                'status' => 'draft',
                'subtotal' => $quote->subtotal,
                'vat_amount' => $quote->vat_amount,
                'total' => $quote->total,
                'notes' => $quote->notes,
                'shipping_address' => $quote->shipping_address,
                'billing_address' => $quote->billing_address,
            ]);

            // Copy quote items to invoice
            foreach ($quote->items as $item) {
                $invoice->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->total,
                    'vat_rate' => $item->vat_rate,
                    'vat_amount' => $item->vat_amount,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Quote converted to invoice successfully',
                'data' => $invoice->load(['client', 'items.product'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error converting quote: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get quote statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_quotes' => Quote::count(),
            'total_amount' => Quote::sum('total'),
            'draft_quotes' => Quote::where('status', 'draft')->count(),
            'sent_quotes' => Quote::where('status', 'sent')->count(),
            'accepted_quotes' => Quote::where('status', 'accepted')->count(),
            'rejected_quotes' => Quote::where('status', 'rejected')->count(),
            'expired_quotes' => Quote::where('status', 'expired')->count(),
            'status_breakdown' => Quote::selectRaw('status, COUNT(*) as count, SUM(total) as amount')
                ->groupBy('status')
                ->get(),
            'monthly_stats' => Quote::selectRaw('DATE_FORMAT(quote_date, "%Y-%m") as month, COUNT(*) as count, SUM(total) as amount')
                ->where('quote_date', '>=', now()->subMonths(12))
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
