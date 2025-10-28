<?php

namespace App\Http\Controllers;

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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SearchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:manage_searches');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $searchTypes = [
            'invoices' => [
                'title' => 'Factures',
                'description' => 'Rechercher dans les factures',
                'endpoint' => 'invoices'
            ],
            'quotes' => [
                'title' => 'Devis',
                'description' => 'Rechercher dans les devis',
                'endpoint' => 'quotes'
            ],
            'orders' => [
                'title' => 'Commandes',
                'description' => 'Rechercher dans les commandes',
                'endpoint' => 'orders'
            ],
            'deliveries' => [
                'title' => 'Livraisons',
                'description' => 'Rechercher dans les livraisons',
                'endpoint' => 'deliveries'
            ],
            'products' => [
                'title' => 'Produits',
                'description' => 'Rechercher dans les produits',
                'endpoint' => 'products'
            ],
            'clients' => [
                'title' => 'Clients',
                'description' => 'Rechercher dans les clients',
                'endpoint' => 'clients'
            ],
            'employees' => [
                'title' => 'Employés',
                'description' => 'Rechercher dans les employés',
                'endpoint' => 'employees'
            ],
            'payments' => [
                'title' => 'Paiements',
                'description' => 'Rechercher dans les paiements',
                'endpoint' => 'payments'
            ],
            'projects' => [
                'title' => 'Projets',
                'description' => 'Rechercher dans les projets',
                'endpoint' => 'projects'
            ],
            'stock_movements' => [
                'title' => 'Mouvements de Stock',
                'description' => 'Rechercher dans les mouvements de stock',
                'endpoint' => 'stock_movements'
            ],
        ];

        return view('searches.index', compact('searchTypes'));
    }

    /**
     * Search invoices.
     */
    public function invoices(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Invoice::query()
                ->where(function($q) use ($query) {
                    $q->where('invoice_number', 'like', "%{$query}%")
                      ->orWhere('notes', 'like', "%{$query}%")
                      ->orWhereHas('client', function($clientQuery) use ($query) {
                          $clientQuery->where('name', 'like', "%{$query}%")
                                    ->orWhere('email', 'like', "%{$query}%");
                      });
                })
                ->when(isset($filters['status']), function($q) use ($filters) {
                    $q->where('status', $filters['status']);
                })
                ->when(isset($filters['date_from']), function($q) use ($filters) {
                    $q->whereDate('invoice_date', '>=', $filters['date_from']);
                })
                ->when(isset($filters['date_to']), function($q) use ($filters) {
                    $q->whereDate('invoice_date', '<=', $filters['date_to']);
                })
                ->when(isset($filters['amount_min']), function($q) use ($filters) {
                    $q->where('total', '>=', $filters['amount_min']);
                })
                ->when(isset($filters['amount_max']), function($q) use ($filters) {
                    $q->where('total', '<=', $filters['amount_max']);
                })
                ->orderBy($sort, $order)
                ->with(['client'])
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search quotes.
     */
    public function quotes(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Quote::query()
                ->where(function($q) use ($query) {
                    $q->where('quote_number', 'like', "%{$query}%")
                      ->orWhere('notes', 'like', "%{$query}%")
                      ->orWhereHas('client', function($clientQuery) use ($query) {
                          $clientQuery->where('name', 'like', "%{$query}%")
                                    ->orWhere('email', 'like', "%{$query}%");
                      });
                })
                ->when(isset($filters['status']), function($q) use ($filters) {
                    $q->where('status', $filters['status']);
                })
                ->when(isset($filters['date_from']), function($q) use ($filters) {
                    $q->whereDate('quote_date', '>=', $filters['date_from']);
                })
                ->when(isset($filters['date_to']), function($q) use ($filters) {
                    $q->whereDate('quote_date', '<=', $filters['date_to']);
                })
                ->when(isset($filters['amount_min']), function($q) use ($filters) {
                    $q->where('total', '>=', $filters['amount_min']);
                })
                ->when(isset($filters['amount_max']), function($q) use ($filters) {
                    $q->where('total', '<=', $filters['amount_max']);
                })
                ->orderBy($sort, $order)
                ->with(['client'])
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search orders.
     */
    public function orders(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Order::query()
                ->where(function($q) use ($query) {
                    $q->where('order_number', 'like', "%{$query}%")
                      ->orWhere('notes', 'like', "%{$query}%")
                      ->orWhereHas('client', function($clientQuery) use ($query) {
                          $clientQuery->where('name', 'like', "%{$query}%")
                                    ->orWhere('email', 'like', "%{$query}%");
                      });
                })
                ->when(isset($filters['status']), function($q) use ($filters) {
                    $q->where('status', $filters['status']);
                })
                ->when(isset($filters['date_from']), function($q) use ($filters) {
                    $q->whereDate('order_date', '>=', $filters['date_from']);
                })
                ->when(isset($filters['date_to']), function($q) use ($filters) {
                    $q->whereDate('order_date', '<=', $filters['date_to']);
                })
                ->when(isset($filters['amount_min']), function($q) use ($filters) {
                    $q->where('total', '>=', $filters['amount_min']);
                })
                ->when(isset($filters['amount_max']), function($q) use ($filters) {
                    $q->where('total', '<=', $filters['amount_max']);
                })
                ->orderBy($sort, $order)
                ->with(['client'])
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search deliveries.
     */
    public function deliveries(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Delivery::query()
                ->where(function($q) use ($query) {
                    $q->where('delivery_number', 'like', "%{$query}%")
                      ->orWhere('notes', 'like', "%{$query}%")
                      ->orWhereHas('client', function($clientQuery) use ($query) {
                          $clientQuery->where('name', 'like', "%{$query}%")
                                    ->orWhere('email', 'like', "%{$query}%");
                      });
                })
                ->when(isset($filters['status']), function($q) use ($filters) {
                    $q->where('status', $filters['status']);
                })
                ->when(isset($filters['date_from']), function($q) use ($filters) {
                    $q->whereDate('delivery_date', '>=', $filters['date_from']);
                })
                ->when(isset($filters['date_to']), function($q) use ($filters) {
                    $q->whereDate('delivery_date', '<=', $filters['date_to']);
                })
                ->when(isset($filters['amount_min']), function($q) use ($filters) {
                    $q->where('total', '>=', $filters['amount_min']);
                })
                ->when(isset($filters['amount_max']), function($q) use ($filters) {
                    $q->where('total', '<=', $filters['amount_max']);
                })
                ->orderBy($sort, $order)
                ->with(['client'])
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search products.
     */
    public function products(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Product::query()
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('sku', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%")
                      ->orWhere('barcode', 'like', "%{$query}%");
                })
                ->when(isset($filters['is_active']), function($q) use ($filters) {
                    $q->where('is_active', $filters['is_active']);
                })
                ->when(isset($filters['price_min']), function($q) use ($filters) {
                    $q->where('price', '>=', $filters['price_min']);
                })
                ->when(isset($filters['price_max']), function($q) use ($filters) {
                    $q->where('price', '<=', $filters['price_max']);
                })
                ->when(isset($filters['stock_min']), function($q) use ($filters) {
                    $q->where('stock_quantity', '>=', $filters['stock_min']);
                })
                ->when(isset($filters['stock_max']), function($q) use ($filters) {
                    $q->where('stock_quantity', '<=', $filters['stock_max']);
                })
                ->orderBy($sort, $order)
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search clients.
     */
    public function clients(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Client::query()
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%")
                      ->orWhere('phone', 'like', "%{$query}%")
                      ->orWhere('address', 'like', "%{$query}%")
                      ->orWhere('city', 'like', "%{$query}%");
                })
                ->when(isset($filters['is_active']), function($q) use ($filters) {
                    $q->where('is_active', $filters['is_active']);
                })
                ->when(isset($filters['city']), function($q) use ($filters) {
                    $q->where('city', 'like', "%{$filters['city']}%");
                })
                ->orderBy($sort, $order)
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search employees.
     */
    public function employees(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Employee::query()
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%")
                      ->orWhere('phone', 'like', "%{$query}%")
                      ->orWhere('position', 'like', "%{$query}%")
                      ->orWhere('department', 'like', "%{$query}%");
                })
                ->when(isset($filters['is_active']), function($q) use ($filters) {
                    $q->where('is_active', $filters['is_active']);
                })
                ->when(isset($filters['department']), function($q) use ($filters) {
                    $q->where('department', $filters['department']);
                })
                ->when(isset($filters['position']), function($q) use ($filters) {
                    $q->where('position', 'like', "%{$filters['position']}%");
                })
                ->orderBy($sort, $order)
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search payments.
     */
    public function payments(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Payment::query()
                ->where(function($q) use ($query) {
                    $q->where('payment_number', 'like', "%{$query}%")
                      ->orWhere('notes', 'like', "%{$query}%")
                      ->orWhereHas('client', function($clientQuery) use ($query) {
                          $clientQuery->where('name', 'like', "%{$query}%")
                                    ->orWhere('email', 'like', "%{$query}%");
                      });
                })
                ->when(isset($filters['payment_method']), function($q) use ($filters) {
                    $q->where('payment_method', $filters['payment_method']);
                })
                ->when(isset($filters['date_from']), function($q) use ($filters) {
                    $q->whereDate('payment_date', '>=', $filters['date_from']);
                })
                ->when(isset($filters['date_to']), function($q) use ($filters) {
                    $q->whereDate('payment_date', '<=', $filters['date_to']);
                })
                ->when(isset($filters['amount_min']), function($q) use ($filters) {
                    $q->where('amount', '>=', $filters['amount_min']);
                })
                ->when(isset($filters['amount_max']), function($q) use ($filters) {
                    $q->where('amount', '<=', $filters['amount_max']);
                })
                ->orderBy($sort, $order)
                ->with(['client'])
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search projects.
     */
    public function projects(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = Project::query()
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->when(isset($filters['status']), function($q) use ($filters) {
                    $q->where('status', $filters['status']);
                })
                ->when(isset($filters['priority']), function($q) use ($filters) {
                    $q->where('priority', $filters['priority']);
                })
                ->when(isset($filters['date_from']), function($q) use ($filters) {
                    $q->whereDate('start_date', '>=', $filters['date_from']);
                })
                ->when(isset($filters['date_to']), function($q) use ($filters) {
                    $q->whereDate('end_date', '<=', $filters['date_to']);
                })
                ->when(isset($filters['progress_min']), function($q) use ($filters) {
                    $q->where('progress', '>=', $filters['progress_min']);
                })
                ->when(isset($filters['progress_max']), function($q) use ($filters) {
                    $q->where('progress', '<=', $filters['progress_max']);
                })
                ->orderBy($sort, $order)
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search stock movements.
     */
    public function stockMovements(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'filters' => 'array',
            'sort' => 'string',
            'order' => 'string|in:asc,desc',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $filters = $request->input('filters', []);
            $sort = $request->input('sort', 'created_at');
            $order = $request->input('order', 'desc');
            $perPage = $request->input('per_page', 15);

            $results = StockMovement::query()
                ->where(function($q) use ($query) {
                    $q->where('reference', 'like', "%{$query}%")
                      ->orWhere('notes', 'like', "%{$query}%")
                      ->orWhereHas('product', function($productQuery) use ($query) {
                          $productQuery->where('name', 'like', "%{$query}%")
                                     ->orWhere('sku', 'like', "%{$query}%");
                      });
                })
                ->when(isset($filters['type']), function($q) use ($filters) {
                    $q->where('type', $filters['type']);
                })
                ->when(isset($filters['date_from']), function($q) use ($filters) {
                    $q->whereDate('movement_date', '>=', $filters['date_from']);
                })
                ->when(isset($filters['date_to']), function($q) use ($filters) {
                    $q->whereDate('movement_date', '<=', $filters['date_to']);
                })
                ->when(isset($filters['quantity_min']), function($q) use ($filters) {
                    $q->where('quantity', '>=', $filters['quantity_min']);
                })
                ->when(isset($filters['quantity_max']), function($q) use ($filters) {
                    $q->where('quantity', '<=', $filters['quantity_max']);
                })
                ->orderBy($sort, $order)
                ->with(['product'])
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Global search across all entities.
     */
    public function global(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'entities' => 'array',
            'per_page' => 'integer|min:1|max:100',
        ]);

        try {
            $query = $request->input('query');
            $entities = $request->input('entities', ['invoices', 'quotes', 'orders', 'deliveries', 'products', 'clients', 'employees', 'payments', 'projects', 'stock_movements']);
            $perPage = $request->input('per_page', 15);

            $results = [];

            foreach ($entities as $entity) {
                switch ($entity) {
                    case 'invoices':
                        $results['invoices'] = Invoice::query()
                            ->where(function($q) use ($query) {
                                $q->where('invoice_number', 'like', "%{$query}%")
                                  ->orWhere('notes', 'like', "%{$query}%")
                                  ->orWhereHas('client', function($clientQuery) use ($query) {
                                      $clientQuery->where('name', 'like', "%{$query}%")
                                                ->orWhere('email', 'like', "%{$query}%");
                                  });
                            })
                            ->with(['client'])
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'quotes':
                        $results['quotes'] = Quote::query()
                            ->where(function($q) use ($query) {
                                $q->where('quote_number', 'like', "%{$query}%")
                                  ->orWhere('notes', 'like', "%{$query}%")
                                  ->orWhereHas('client', function($clientQuery) use ($query) {
                                      $clientQuery->where('name', 'like', "%{$query}%")
                                                ->orWhere('email', 'like', "%{$query}%");
                                  });
                            })
                            ->with(['client'])
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'orders':
                        $results['orders'] = Order::query()
                            ->where(function($q) use ($query) {
                                $q->where('order_number', 'like', "%{$query}%")
                                  ->orWhere('notes', 'like', "%{$query}%")
                                  ->orWhereHas('client', function($clientQuery) use ($query) {
                                      $clientQuery->where('name', 'like', "%{$query}%")
                                                ->orWhere('email', 'like', "%{$query}%");
                                  });
                            })
                            ->with(['client'])
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'deliveries':
                        $results['deliveries'] = Delivery::query()
                            ->where(function($q) use ($query) {
                                $q->where('delivery_number', 'like', "%{$query}%")
                                  ->orWhere('notes', 'like', "%{$query}%")
                                  ->orWhereHas('client', function($clientQuery) use ($query) {
                                      $clientQuery->where('name', 'like', "%{$query}%")
                                                ->orWhere('email', 'like', "%{$query}%");
                                  });
                            })
                            ->with(['client'])
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'products':
                        $results['products'] = Product::query()
                            ->where(function($q) use ($query) {
                                $q->where('name', 'like', "%{$query}%")
                                  ->orWhere('sku', 'like', "%{$query}%")
                                  ->orWhere('description', 'like', "%{$query}%")
                                  ->orWhere('barcode', 'like', "%{$query}%");
                            })
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'clients':
                        $results['clients'] = Client::query()
                            ->where(function($q) use ($query) {
                                $q->where('name', 'like', "%{$query}%")
                                  ->orWhere('email', 'like', "%{$query}%")
                                  ->orWhere('phone', 'like', "%{$query}%")
                                  ->orWhere('address', 'like', "%{$query}%")
                                  ->orWhere('city', 'like', "%{$query}%");
                            })
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'employees':
                        $results['employees'] = Employee::query()
                            ->where(function($q) use ($query) {
                                $q->where('name', 'like', "%{$query}%")
                                  ->orWhere('email', 'like', "%{$query}%")
                                  ->orWhere('phone', 'like', "%{$query}%")
                                  ->orWhere('position', 'like', "%{$query}%")
                                  ->orWhere('department', 'like', "%{$query}%");
                            })
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'payments':
                        $results['payments'] = Payment::query()
                            ->where(function($q) use ($query) {
                                $q->where('payment_number', 'like', "%{$query}%")
                                  ->orWhere('notes', 'like', "%{$query}%")
                                  ->orWhereHas('client', function($clientQuery) use ($query) {
                                      $clientQuery->where('name', 'like', "%{$query}%")
                                                ->orWhere('email', 'like', "%{$query}%");
                                  });
                            })
                            ->with(['client'])
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'projects':
                        $results['projects'] = Project::query()
                            ->where(function($q) use ($query) {
                                $q->where('name', 'like', "%{$query}%")
                                  ->orWhere('description', 'like', "%{$query}%");
                            })
                            ->limit($perPage)
                            ->get();
                        break;

                    case 'stock_movements':
                        $results['stock_movements'] = StockMovement::query()
                            ->where(function($q) use ($query) {
                                $q->where('reference', 'like', "%{$query}%")
                                  ->orWhere('notes', 'like', "%{$query}%")
                                  ->orWhereHas('product', function($productQuery) use ($query) {
                                      $productQuery->where('name', 'like', "%{$query}%")
                                                 ->orWhere('sku', 'like', "%{$query}%");
                                  });
                            })
                            ->with(['product'])
                            ->limit($perPage)
                            ->get();
                        break;
                }
            }

            return response()->json([
                'success' => true,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during search: ' . $e->getMessage()
            ], 500);
        }
    }
}