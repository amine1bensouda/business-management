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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ImportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission.soft:manage_imports');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $importTypes = [
            'invoices' => [
                'title' => 'Factures',
                'description' => 'Importer des factures',
                'endpoint' => 'invoices'
            ],
            'quotes' => [
                'title' => 'Devis',
                'description' => 'Importer des devis',
                'endpoint' => 'quotes'
            ],
            'orders' => [
                'title' => 'Commandes',
                'description' => 'Importer des commandes',
                'endpoint' => 'orders'
            ],
            'deliveries' => [
                'title' => 'Livraisons',
                'description' => 'Importer des livraisons',
                'endpoint' => 'deliveries'
            ],
            'products' => [
                'title' => 'Produits',
                'description' => 'Importer des produits',
                'endpoint' => 'products'
            ],
            'clients' => [
                'title' => 'Clients',
                'description' => 'Importer des clients',
                'endpoint' => 'clients'
            ],
            'employees' => [
                'title' => 'Employés',
                'description' => 'Importer des employés',
                'endpoint' => 'employees'
            ],
            'payments' => [
                'title' => 'Paiements',
                'description' => 'Importer des paiements',
                'endpoint' => 'payments'
            ],
            'projects' => [
                'title' => 'Projets',
                'description' => 'Importer des projets',
                'endpoint' => 'projects'
            ],
            'stock_movements' => [
                'title' => 'Mouvements de Stock',
                'description' => 'Importer des mouvements de stock',
                'endpoint' => 'stock_movements'
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $importTypes
        ]);
    }

    /**
     * Import invoices.
     */
    public function invoices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importInvoices($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import quotes.
     */
    public function quotes(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importQuotes($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import orders.
     */
    public function orders(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importOrders($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import deliveries.
     */
    public function deliveries(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importDeliveries($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import products.
     */
    public function products(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importProducts($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import clients.
     */
    public function clients(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importClients($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import employees.
     */
    public function employees(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importEmployees($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import payments.
     */
    public function payments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importPayments($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import projects.
     */
    public function projects(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importProjects($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import stock movements.
     */
    public function stockMovements(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $updateExisting = $request->boolean('update_existing', false);
            
            $data = $this->parseFile($file);
            $results = $this->importStockMovements($data, $updateExisting);

            return response()->json([
                'success' => true,
                'message' => 'Import completed successfully',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Parse uploaded file.
     */
    private function parseFile($file)
    {
        $extension = $file->getClientOriginalExtension();
        
        switch ($extension) {
            case 'csv':
                return $this->parseCsv($file);
            case 'xlsx':
            case 'xls':
                return $this->parseExcel($file);
            default:
                throw new \Exception('Unsupported file format');
        }
    }

    /**
     * Parse CSV file.
     */
    private function parseCsv($file)
    {
        $data = [];
        $handle = fopen($file->getPathname(), 'r');
        
        if ($handle !== false) {
            $headers = fgetcsv($handle);
            
            while (($row = fgetcsv($handle)) !== false) {
                $data[] = array_combine($headers, $row);
            }
            
            fclose($handle);
        }
        
        return $data;
    }

    /**
     * Parse Excel file.
     */
    private function parseExcel($file)
    {
        // This would require a package like Laravel Excel
        // For now, we'll return an empty array
        return [];
    }

    /**
     * Import invoices.
     */
    private function importInvoices($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'invoice_number' => 'required|string',
                    'client_name' => 'required|string',
                    'invoice_date' => 'required|date',
                    'status' => 'required|string',
                    'subtotal' => 'required|numeric',
                    'vat_amount' => 'required|numeric',
                    'total' => 'required|numeric',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $client = Client::where('name', $row['client_name'])->first();
                if (!$client) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => ['client_name' => ['Client not found']]
                    ];
                    continue;
                }

                $existingInvoice = Invoice::where('invoice_number', $row['invoice_number'])->first();

                if ($existingInvoice && $updateExisting) {
                    $existingInvoice->update([
                        'client_id' => $client->id,
                        'invoice_date' => $row['invoice_date'],
                        'status' => $row['status'],
                        'subtotal' => $row['subtotal'],
                        'vat_amount' => $row['vat_amount'],
                        'total' => $row['total'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['updated']++;
                } elseif (!$existingInvoice) {
                    Invoice::create([
                        'invoice_number' => $row['invoice_number'],
                        'client_id' => $client->id,
                        'invoice_date' => $row['invoice_date'],
                        'status' => $row['status'],
                        'subtotal' => $row['subtotal'],
                        'vat_amount' => $row['vat_amount'],
                        'total' => $row['total'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import quotes.
     */
    private function importQuotes($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'quote_number' => 'required|string',
                    'client_name' => 'required|string',
                    'quote_date' => 'required|date',
                    'valid_until' => 'required|date',
                    'status' => 'required|string',
                    'subtotal' => 'required|numeric',
                    'vat_amount' => 'required|numeric',
                    'total' => 'required|numeric',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $client = Client::where('name', $row['client_name'])->first();
                if (!$client) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => ['client_name' => ['Client not found']]
                    ];
                    continue;
                }

                $existingQuote = Quote::where('quote_number', $row['quote_number'])->first();

                if ($existingQuote && $updateExisting) {
                    $existingQuote->update([
                        'client_id' => $client->id,
                        'quote_date' => $row['quote_date'],
                        'valid_until' => $row['valid_until'],
                        'status' => $row['status'],
                        'subtotal' => $row['subtotal'],
                        'vat_amount' => $row['vat_amount'],
                        'total' => $row['total'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['updated']++;
                } elseif (!$existingQuote) {
                    Quote::create([
                        'quote_number' => $row['quote_number'],
                        'client_id' => $client->id,
                        'quote_date' => $row['quote_date'],
                        'valid_until' => $row['valid_until'],
                        'status' => $row['status'],
                        'subtotal' => $row['subtotal'],
                        'vat_amount' => $row['vat_amount'],
                        'total' => $row['total'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import orders.
     */
    private function importOrders($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'order_number' => 'required|string',
                    'client_name' => 'required|string',
                    'order_date' => 'required|date',
                    'status' => 'required|string',
                    'subtotal' => 'required|numeric',
                    'vat_amount' => 'required|numeric',
                    'total' => 'required|numeric',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $client = Client::where('name', $row['client_name'])->first();
                if (!$client) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => ['client_name' => ['Client not found']]
                    ];
                    continue;
                }

                $existingOrder = Order::where('order_number', $row['order_number'])->first();

                if ($existingOrder && $updateExisting) {
                    $existingOrder->update([
                        'client_id' => $client->id,
                        'order_date' => $row['order_date'],
                        'status' => $row['status'],
                        'subtotal' => $row['subtotal'],
                        'vat_amount' => $row['vat_amount'],
                        'total' => $row['total'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['updated']++;
                } elseif (!$existingOrder) {
                    Order::create([
                        'order_number' => $row['order_number'],
                        'client_id' => $client->id,
                        'order_date' => $row['order_date'],
                        'status' => $row['status'],
                        'subtotal' => $row['subtotal'],
                        'vat_amount' => $row['vat_amount'],
                        'total' => $row['total'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import deliveries.
     */
    private function importDeliveries($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'delivery_number' => 'required|string',
                    'client_name' => 'required|string',
                    'delivery_date' => 'required|date',
                    'status' => 'required|string',
                    'subtotal' => 'required|numeric',
                    'vat_amount' => 'required|numeric',
                    'total' => 'required|numeric',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $client = Client::where('name', $row['client_name'])->first();
                if (!$client) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => ['client_name' => ['Client not found']]
                    ];
                    continue;
                }

                $existingDelivery = Delivery::where('delivery_number', $row['delivery_number'])->first();

                if ($existingDelivery && $updateExisting) {
                    $existingDelivery->update([
                        'client_id' => $client->id,
                        'delivery_date' => $row['delivery_date'],
                        'status' => $row['status'],
                        'subtotal' => $row['subtotal'],
                        'vat_amount' => $row['vat_amount'],
                        'total' => $row['total'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['updated']++;
                } elseif (!$existingDelivery) {
                    Delivery::create([
                        'delivery_number' => $row['delivery_number'],
                        'client_id' => $client->id,
                        'delivery_date' => $row['delivery_date'],
                        'status' => $row['status'],
                        'subtotal' => $row['subtotal'],
                        'vat_amount' => $row['vat_amount'],
                        'total' => $row['total'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import products.
     */
    private function importProducts($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'name' => 'required|string',
                    'sku' => 'required|string',
                    'price' => 'required|numeric',
                    'cost_price' => 'required|numeric',
                    'stock_quantity' => 'required|integer',
                    'minimum_stock' => 'required|integer',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $existingProduct = Product::where('sku', $row['sku'])->first();

                if ($existingProduct && $updateExisting) {
                    $existingProduct->update([
                        'name' => $row['name'],
                        'price' => $row['price'],
                        'cost_price' => $row['cost_price'],
                        'stock_quantity' => $row['stock_quantity'],
                        'minimum_stock' => $row['minimum_stock'],
                        'description' => $row['description'] ?? '',
                        'barcode' => $row['barcode'] ?? '',
                        'is_active' => $row['is_active'] ?? true,
                    ]);
                    $results['updated']++;
                } elseif (!$existingProduct) {
                    Product::create([
                        'name' => $row['name'],
                        'sku' => $row['sku'],
                        'price' => $row['price'],
                        'cost_price' => $row['cost_price'],
                        'stock_quantity' => $row['stock_quantity'],
                        'minimum_stock' => $row['minimum_stock'],
                        'description' => $row['description'] ?? '',
                        'barcode' => $row['barcode'] ?? '',
                        'is_active' => $row['is_active'] ?? true,
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import clients.
     */
    private function importClients($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'name' => 'required|string',
                    'email' => 'required|email',
                    'phone' => 'required|string',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $existingClient = Client::where('email', $row['email'])->first();

                if ($existingClient && $updateExisting) {
                    $existingClient->update([
                        'name' => $row['name'],
                        'phone' => $row['phone'],
                        'address' => $row['address'] ?? '',
                        'city' => $row['city'] ?? '',
                        'postal_code' => $row['postal_code'] ?? '',
                        'is_active' => $row['is_active'] ?? true,
                    ]);
                    $results['updated']++;
                } elseif (!$existingClient) {
                    Client::create([
                        'name' => $row['name'],
                        'email' => $row['email'],
                        'phone' => $row['phone'],
                        'address' => $row['address'] ?? '',
                        'city' => $row['city'] ?? '',
                        'postal_code' => $row['postal_code'] ?? '',
                        'is_active' => $row['is_active'] ?? true,
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import employees.
     */
    private function importEmployees($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'name' => 'required|string',
                    'email' => 'required|email',
                    'phone' => 'required|string',
                    'position' => 'required|string',
                    'department' => 'required|string',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $existingEmployee = Employee::where('email', $row['email'])->first();

                if ($existingEmployee && $updateExisting) {
                    $existingEmployee->update([
                        'name' => $row['name'],
                        'phone' => $row['phone'],
                        'position' => $row['position'],
                        'department' => $row['department'],
                        'salary' => $row['salary'] ?? 0,
                        'hire_date' => $row['hire_date'] ?? now(),
                        'is_active' => $row['is_active'] ?? true,
                    ]);
                    $results['updated']++;
                } elseif (!$existingEmployee) {
                    Employee::create([
                        'name' => $row['name'],
                        'email' => $row['email'],
                        'phone' => $row['phone'],
                        'position' => $row['position'],
                        'department' => $row['department'],
                        'salary' => $row['salary'] ?? 0,
                        'hire_date' => $row['hire_date'] ?? now(),
                        'is_active' => $row['is_active'] ?? true,
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import payments.
     */
    private function importPayments($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'payment_number' => 'required|string',
                    'client_name' => 'required|string',
                    'payment_date' => 'required|date',
                    'payment_method' => 'required|string',
                    'amount' => 'required|numeric',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $client = Client::where('name', $row['client_name'])->first();
                if (!$client) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => ['client_name' => ['Client not found']]
                    ];
                    continue;
                }

                $existingPayment = Payment::where('payment_number', $row['payment_number'])->first();

                if ($existingPayment && $updateExisting) {
                    $existingPayment->update([
                        'client_id' => $client->id,
                        'payment_date' => $row['payment_date'],
                        'payment_method' => $row['payment_method'],
                        'amount' => $row['amount'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['updated']++;
                } elseif (!$existingPayment) {
                    Payment::create([
                        'payment_number' => $row['payment_number'],
                        'client_id' => $client->id,
                        'payment_date' => $row['payment_date'],
                        'payment_method' => $row['payment_method'],
                        'amount' => $row['amount'],
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import projects.
     */
    private function importProjects($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'name' => 'required|string',
                    'description' => 'required|string',
                    'status' => 'required|string',
                    'priority' => 'required|string',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $existingProject = Project::where('name', $row['name'])->first();

                if ($existingProject && $updateExisting) {
                    $existingProject->update([
                        'description' => $row['description'],
                        'status' => $row['status'],
                        'priority' => $row['priority'],
                        'start_date' => $row['start_date'] ?? null,
                        'end_date' => $row['end_date'] ?? null,
                        'progress' => $row['progress'] ?? 0,
                    ]);
                    $results['updated']++;
                } elseif (!$existingProject) {
                    Project::create([
                        'name' => $row['name'],
                        'description' => $row['description'],
                        'status' => $row['status'],
                        'priority' => $row['priority'],
                        'start_date' => $row['start_date'] ?? null,
                        'end_date' => $row['end_date'] ?? null,
                        'progress' => $row['progress'] ?? 0,
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Import stock movements.
     */
    private function importStockMovements($data, $updateExisting)
    {
        $results = [
            'imported' => 0,
            'updated' => 0,
            'errors' => 0,
            'error_details' => []
        ];

        foreach ($data as $row) {
            try {
                $validator = Validator::make($row, [
                    'product_name' => 'required|string',
                    'type' => 'required|string',
                    'quantity' => 'required|integer',
                    'movement_date' => 'required|date',
                ]);

                if ($validator->fails()) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => $validator->errors()
                    ];
                    continue;
                }

                $product = Product::where('name', $row['product_name'])->first();
                if (!$product) {
                    $results['errors']++;
                    $results['error_details'][] = [
                        'row' => $row,
                        'errors' => ['product_name' => ['Product not found']]
                    ];
                    continue;
                }

                $existingMovement = StockMovement::where('product_id', $product->id)
                    ->where('movement_date', $row['movement_date'])
                    ->where('type', $row['type'])
                    ->first();

                if ($existingMovement && $updateExisting) {
                    $existingMovement->update([
                        'quantity' => $row['quantity'],
                        'unit_cost' => $row['unit_cost'] ?? 0,
                        'reference' => $row['reference'] ?? '',
                        'notes' => $row['notes'] ?? '',
                    ]);
                    $results['updated']++;
                } elseif (!$existingMovement) {
                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => $row['type'],
                        'quantity' => $row['quantity'],
                        'unit_cost' => $row['unit_cost'] ?? 0,
                        'reference' => $row['reference'] ?? '',
                        'movement_date' => $row['movement_date'],
                        'notes' => $row['notes'] ?? '',
                        'previous_stock' => $product->stock_quantity,
                        'new_stock' => $product->stock_quantity + $row['quantity'],
                    ]);
                    $results['imported']++;
                }

            } catch (\Exception $e) {
                $results['errors']++;
                $results['error_details'][] = [
                    'row' => $row,
                    'errors' => ['general' => [$e->getMessage()]]
                ];
            }
        }

        return $results;
    }

    /**
     * Get import templates.
     */
    public function templates()
    {
        $templates = [
            'invoices' => [
                'basic' => 'Template basique pour les factures',
                'detailed' => 'Template détaillé pour les factures avec articles',
                'financial' => 'Template financier pour les factures',
            ],
            'quotes' => [
                'basic' => 'Template basique pour les devis',
                'detailed' => 'Template détaillé pour les devis avec articles',
                'conversion' => 'Template pour la conversion des devis',
            ],
            'orders' => [
                'basic' => 'Template basique pour les commandes',
                'detailed' => 'Template détaillé pour les commandes avec articles',
                'fulfillment' => 'Template pour l\'exécution des commandes',
            ],
            'deliveries' => [
                'basic' => 'Template basique pour les livraisons',
                'detailed' => 'Template détaillé pour les livraisons avec articles',
                'tracking' => 'Template pour le suivi des livraisons',
            ],
            'products' => [
                'basic' => 'Template basique pour les produits',
                'detailed' => 'Template détaillé pour les produits avec catégories',
                'inventory' => 'Template pour l\'inventaire des produits',
            ],
            'clients' => [
                'basic' => 'Template basique pour les clients',
                'detailed' => 'Template détaillé pour les clients avec adresses',
                'marketing' => 'Template pour le marketing des clients',
            ],
            'employees' => [
                'basic' => 'Template basique pour les employés',
                'detailed' => 'Template détaillé pour les employés avec salaires',
                'hr' => 'Template pour les RH des employés',
            ],
            'payments' => [
                'basic' => 'Template basique pour les paiements',
                'detailed' => 'Template détaillé pour les paiements avec factures',
                'accounting' => 'Template pour la comptabilité des paiements',
            ],
            'projects' => [
                'basic' => 'Template basique pour les projets',
                'detailed' => 'Template détaillé pour les projets avec tâches',
                'management' => 'Template pour la gestion des projets',
            ],
            'stock_movements' => [
                'basic' => 'Template basique pour les mouvements de stock',
                'detailed' => 'Template détaillé pour les mouvements de stock',
                'analysis' => 'Template pour l\'analyse des mouvements de stock',
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $templates
        ]);
    }

    /**
     * Download import template.
     */
    public function downloadTemplate($type, $template)
    {
        $filename = "{$type}_{$template}_template.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($type, $template) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers based on type and template
            $csvHeaders = $this->getTemplateHeaders($type, $template);
            fputcsv($file, $csvHeaders);
            
            // Add sample data
            $sampleData = $this->getTemplateSampleData($type, $template);
            fputcsv($file, $sampleData);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get template headers.
     */
    private function getTemplateHeaders($type, $template)
    {
        return match($type) {
            'invoices' => ['invoice_number', 'client_name', 'invoice_date', 'status', 'subtotal', 'vat_amount', 'total', 'notes'],
            'quotes' => ['quote_number', 'client_name', 'quote_date', 'valid_until', 'status', 'subtotal', 'vat_amount', 'total', 'notes'],
            'orders' => ['order_number', 'client_name', 'order_date', 'status', 'subtotal', 'vat_amount', 'total', 'notes'],
            'deliveries' => ['delivery_number', 'client_name', 'delivery_date', 'status', 'subtotal', 'vat_amount', 'total', 'notes'],
            'products' => ['name', 'sku', 'price', 'cost_price', 'stock_quantity', 'minimum_stock', 'description', 'barcode', 'is_active'],
            'clients' => ['name', 'email', 'phone', 'address', 'city', 'postal_code', 'is_active'],
            'employees' => ['name', 'email', 'phone', 'position', 'department', 'salary', 'hire_date', 'is_active'],
            'payments' => ['payment_number', 'client_name', 'payment_date', 'payment_method', 'amount', 'notes'],
            'projects' => ['name', 'description', 'status', 'priority', 'start_date', 'end_date', 'progress'],
            'stock_movements' => ['product_name', 'type', 'quantity', 'unit_cost', 'reference', 'movement_date', 'notes'],
            default => []
        };
    }

    /**
     * Get template sample data.
     */
    private function getTemplateSampleData($type, $template)
    {
        return match($type) {
            'invoices' => ['INV-2024-001', 'Client Example', '2024-01-01', 'draft', '100.00', '20.00', '120.00', 'Sample invoice'],
            'quotes' => ['QUO-2024-001', 'Client Example', '2024-01-01', '2024-01-31', 'draft', '100.00', '20.00', '120.00', 'Sample quote'],
            'orders' => ['ORD-2024-001', 'Client Example', '2024-01-01', 'pending', '100.00', '20.00', '120.00', 'Sample order'],
            'deliveries' => ['DEL-2024-001', 'Client Example', '2024-01-01', 'pending', '100.00', '20.00', '120.00', 'Sample delivery'],
            'products' => ['Product Example', 'SKU-001', '100.00', '50.00', '10', '5', 'Sample product', '1234567890123', '1'],
            'clients' => ['Client Example', 'client@example.com', '+1234567890', '123 Main St', 'City', '12345', '1'],
            'employees' => ['Employee Example', 'employee@example.com', '+1234567890', 'Manager', 'Sales', '50000', '2024-01-01', '1'],
            'payments' => ['PAY-2024-001', 'Client Example', '2024-01-01', 'cash', '120.00', 'Sample payment'],
            'projects' => ['Project Example', 'Sample project description', 'active', 'high', '2024-01-01', '2024-12-31', '0'],
            'stock_movements' => ['Product Example', 'in', '10', '50.00', 'REF-001', '2024-01-01', 'Sample movement'],
            default => []
        };
    }
}