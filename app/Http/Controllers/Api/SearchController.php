<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Quote;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\Product;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Payment;
use App\Models\Project;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission.soft:view_search');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'Search API endpoint',
                'available_endpoints' => [
                    'global' => 'Search across all entities',
                    'invoices' => 'Search in invoices',
                    'quotes' => 'Search in quotes',
                    'orders' => 'Search in orders',
                    'deliveries' => 'Search in deliveries',
                    'products' => 'Search in products',
                    'clients' => 'Search in clients',
                    'employees' => 'Search in employees',
                    'payments' => 'Search in payments',
                    'projects' => 'Search in projects',
                    'stock_movements' => 'Search in stock movements',
                    'suggestions' => 'Get search suggestions'
                ]
            ]
        ]);
    }

    /**
     * Perform global search.
     */
    public function global(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = [];

        if ($type === 'all' || $type === 'invoices') {
            $results['invoices'] = $this->searchInvoices($query, $limit);
        }

        if ($type === 'all' || $type === 'quotes') {
            $results['quotes'] = $this->searchQuotes($query, $limit);
        }

        if ($type === 'all' || $type === 'orders') {
            $results['orders'] = $this->searchOrders($query, $limit);
        }

        if ($type === 'all' || $type === 'deliveries') {
            $results['deliveries'] = $this->searchDeliveries($query, $limit);
        }

        if ($type === 'all' || $type === 'products') {
            $results['products'] = $this->searchProducts($query, $limit);
        }

        if ($type === 'all' || $type === 'clients') {
            $results['clients'] = $this->searchClients($query, $limit);
        }

        if ($type === 'all' || $type === 'employees') {
            $results['employees'] = $this->searchEmployees($query, $limit);
        }

        if ($type === 'all' || $type === 'payments') {
            $results['payments'] = $this->searchPayments($query, $limit);
        }

        if ($type === 'all' || $type === 'projects') {
            $results['projects'] = $this->searchProjects($query, $limit);
        }

        if ($type === 'all' || $type === 'stock_movements') {
            $results['stock_movements'] = $this->searchStockMovements($query, $limit);
        }

        $totalResults = array_sum(array_map('count', $results));

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'type' => $type,
                'total_results' => $totalResults,
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in invoices.
     */
    public function invoices(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchInvoices($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in quotes.
     */
    public function quotes(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchQuotes($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in orders.
     */
    public function orders(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchOrders($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in deliveries.
     */
    public function deliveries(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchDeliveries($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in products.
     */
    public function products(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchProducts($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in clients.
     */
    public function clients(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchClients($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in employees.
     */
    public function employees(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchEmployees($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in payments.
     */
    public function payments(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchPayments($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in projects.
     */
    public function projects(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchProjects($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Search in stock movements.
     */
    public function stockMovements(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $limit = $request->get('limit', 20);

        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = $this->searchStockMovements($query, $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'total_results' => count($results),
                'results' => $results
            ]
        ]);
    }

    /**
     * Get search suggestions.
     */
    public function suggestions(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');
        $limit = $request->get('limit', 10);

        if (empty($query) || strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        $suggestions = [];

        if ($type === 'all' || $type === 'invoices') {
            $suggestions = array_merge($suggestions, $this->getInvoiceSuggestions($query, $limit));
        }

        if ($type === 'all' || $type === 'quotes') {
            $suggestions = array_merge($suggestions, $this->getQuoteSuggestions($query, $limit));
        }

        if ($type === 'all' || $type === 'orders') {
            $suggestions = array_merge($suggestions, $this->getOrderSuggestions($query, $limit));
        }

        if ($type === 'all' || $type === 'deliveries') {
            $suggestions = array_merge($suggestions, $this->getDeliverySuggestions($query, $limit));
        }

        if ($type === 'all' || $type === 'products') {
            $suggestions = array_merge($suggestions, $this->getProductSuggestions($query, $limit));
        }

        if ($type === 'all' || $type === 'clients') {
            $suggestions = array_merge($suggestions, $this->getClientSuggestions($query, $limit));
        }

        if ($type === 'all' || $type === 'employees') {
            $suggestions = array_merge($suggestions, $this->getEmployeeSuggestions($query, $limit));
        }

        if ($type === 'all' || $type === 'payments') {
            $suggestions = array_merge($suggestions, $this->getPaymentSuggestions($query, $limit));
        }

        if ($type === 'all' || $type === 'projects') {
            $suggestions = array_merge($suggestions, $this->getProjectSuggestions($query, $limit));
        }

        // Remove duplicates and limit results
        $suggestions = array_unique($suggestions);
        $suggestions = array_slice($suggestions, 0, $limit);

        return response()->json([
            'success' => true,
            'data' => $suggestions
        ]);
    }

    /**
     * Search in invoices.
     */
    private function searchInvoices($query, $limit)
    {
        return Invoice::with(['client'])
            ->where(function($q) use ($query) {
                $q->where('invoice_number', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%")
                  ->orWhereHas('client', function($clientQuery) use ($query) {
                      $clientQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in quotes.
     */
    private function searchQuotes($query, $limit)
    {
        return Quote::with(['client'])
            ->where(function($q) use ($query) {
                $q->where('quote_number', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%")
                  ->orWhereHas('client', function($clientQuery) use ($query) {
                      $clientQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in orders.
     */
    private function searchOrders($query, $limit)
    {
        return Order::with(['client'])
            ->where(function($q) use ($query) {
                $q->where('order_number', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%")
                  ->orWhereHas('client', function($clientQuery) use ($query) {
                      $clientQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in deliveries.
     */
    private function searchDeliveries($query, $limit)
    {
        return Delivery::with(['client'])
            ->where(function($q) use ($query) {
                $q->where('delivery_number', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%")
                  ->orWhereHas('client', function($clientQuery) use ($query) {
                      $clientQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in products.
     */
    private function searchProducts($query, $limit)
    {
        return Product::with(['category'])
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%")
                  ->orWhere('barcode', 'like', "%{$query}%")
                  ->orWhereHas('category', function($categoryQuery) use ($query) {
                      $categoryQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in clients.
     */
    private function searchClients($query, $limit)
    {
        return Client::where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%")
                  ->orWhere('address', 'like', "%{$query}%")
                  ->orWhere('city', 'like', "%{$query}%")
                  ->orWhere('postal_code', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in employees.
     */
    private function searchEmployees($query, $limit)
    {
        return Employee::where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%")
                  ->orWhere('position', 'like', "%{$query}%")
                  ->orWhere('department', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in payments.
     */
    private function searchPayments($query, $limit)
    {
        return Payment::with(['client', 'invoice'])
            ->where(function($q) use ($query) {
                $q->where('payment_number', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%")
                  ->orWhereHas('client', function($clientQuery) use ($query) {
                      $clientQuery->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('invoice', function($invoiceQuery) use ($query) {
                      $invoiceQuery->where('invoice_number', 'like', "%{$query}%");
                  });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in projects.
     */
    private function searchProjects($query, $limit)
    {
        return Project::where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('status', 'like', "%{$query}%")
                  ->orWhere('priority', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search in stock movements.
     */
    private function searchStockMovements($query, $limit)
    {
        return StockMovement::with(['product', 'supplier'])
            ->where(function($q) use ($query) {
                $q->where('reference', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%")
                  ->orWhereHas('product', function($productQuery) use ($query) {
                      $productQuery->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('supplier', function($supplierQuery) use ($query) {
                      $supplierQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get invoice suggestions.
     */
    private function getInvoiceSuggestions($query, $limit)
    {
        return Invoice::where('invoice_number', 'like', "%{$query}%")
            ->pluck('invoice_number')
            ->take($limit)
            ->toArray();
    }

    /**
     * Get quote suggestions.
     */
    private function getQuoteSuggestions($query, $limit)
    {
        return Quote::where('quote_number', 'like', "%{$query}%")
            ->pluck('quote_number')
            ->take($limit)
            ->toArray();
    }

    /**
     * Get order suggestions.
     */
    private function getOrderSuggestions($query, $limit)
    {
        return Order::where('order_number', 'like', "%{$query}%")
            ->pluck('order_number')
            ->take($limit)
            ->toArray();
    }

    /**
     * Get delivery suggestions.
     */
    private function getDeliverySuggestions($query, $limit)
    {
        return Delivery::where('delivery_number', 'like', "%{$query}%")
            ->pluck('delivery_number')
            ->take($limit)
            ->toArray();
    }

    /**
     * Get product suggestions.
     */
    private function getProductSuggestions($query, $limit)
    {
        return Product::where('name', 'like', "%{$query}%")
            ->pluck('name')
            ->take($limit)
            ->toArray();
    }

    /**
     * Get client suggestions.
     */
    private function getClientSuggestions($query, $limit)
    {
        return Client::where('name', 'like', "%{$query}%")
            ->pluck('name')
            ->take($limit)
            ->toArray();
    }

    /**
     * Get employee suggestions.
     */
    private function getEmployeeSuggestions($query, $limit)
    {
        return Employee::where('name', 'like', "%{$query}%")
            ->pluck('name')
            ->take($limit)
            ->toArray();
    }

    /**
     * Get payment suggestions.
     */
    private function getPaymentSuggestions($query, $limit)
    {
        return Payment::where('payment_number', 'like', "%{$query}%")
            ->pluck('payment_number')
            ->take($limit)
            ->toArray();
    }

    /**
     * Get project suggestions.
     */
    private function getProjectSuggestions($query, $limit)
    {
        return Project::where('name', 'like', "%{$query}%")
            ->pluck('name')
            ->take($limit)
            ->toArray();
    }
}