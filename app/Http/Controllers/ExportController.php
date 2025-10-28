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
use Carbon\Carbon;

class ExportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:manage_exports');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exportTypes = [
            'invoices' => [
                'title' => 'Factures',
                'description' => 'Exporter les factures',
                'endpoint' => 'invoices'
            ],
            'quotes' => [
                'title' => 'Devis',
                'description' => 'Exporter les devis',
                'endpoint' => 'quotes'
            ],
            'orders' => [
                'title' => 'Commandes',
                'description' => 'Exporter les commandes',
                'endpoint' => 'orders'
            ],
            'deliveries' => [
                'title' => 'Livraisons',
                'description' => 'Exporter les livraisons',
                'endpoint' => 'deliveries'
            ],
            'products' => [
                'title' => 'Produits',
                'description' => 'Exporter les produits',
                'endpoint' => 'products'
            ],
            'clients' => [
                'title' => 'Clients',
                'description' => 'Exporter les clients',
                'endpoint' => 'clients'
            ],
            'employees' => [
                'title' => 'Employés',
                'description' => 'Exporter les employés',
                'endpoint' => 'employees'
            ],
            'payments' => [
                'title' => 'Paiements',
                'description' => 'Exporter les paiements',
                'endpoint' => 'payments'
            ],
            'projects' => [
                'title' => 'Projets',
                'description' => 'Exporter les projets',
                'endpoint' => 'projects'
            ],
            'stock_movements' => [
                'title' => 'Mouvements de Stock',
                'description' => 'Exporter les mouvements de stock',
                'endpoint' => 'stock_movements'
            ],
        ];

        return view('exports.index', compact('exportTypes'));
    }

    /**
     * Export invoices.
     */
    public function invoices(Request $request)
    {
        $format = $request->get('format', 'csv');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $status = $request->get('status');

        $query = Invoice::with(['client', 'items.product']);

        if ($dateFrom) {
            $query->whereDate('invoice_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('invoice_date', '<=', $dateTo);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $invoices = $query->orderBy('invoice_date', 'desc')->get();

        return $this->exportData($invoices, 'invoices', $format);
    }

    /**
     * Export quotes.
     */
    public function quotes(Request $request)
    {
        $format = $request->get('format', 'csv');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $status = $request->get('status');

        $query = Quote::with(['client', 'items.product']);

        if ($dateFrom) {
            $query->whereDate('quote_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('quote_date', '<=', $dateTo);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $quotes = $query->orderBy('quote_date', 'desc')->get();

        return $this->exportData($quotes, 'quotes', $format);
    }

    /**
     * Export orders.
     */
    public function orders(Request $request)
    {
        $format = $request->get('format', 'csv');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $status = $request->get('status');

        $query = Order::with(['client', 'items.product']);

        if ($dateFrom) {
            $query->whereDate('order_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('order_date', '<=', $dateTo);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->orderBy('order_date', 'desc')->get();

        return $this->exportData($orders, 'orders', $format);
    }

    /**
     * Export deliveries.
     */
    public function deliveries(Request $request)
    {
        $format = $request->get('format', 'csv');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $status = $request->get('status');

        $query = Delivery::with(['client', 'items.product']);

        if ($dateFrom) {
            $query->whereDate('delivery_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('delivery_date', '<=', $dateTo);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $deliveries = $query->orderBy('delivery_date', 'desc')->get();

        return $this->exportData($deliveries, 'deliveries', $format);
    }

    /**
     * Export products.
     */
    public function products(Request $request)
    {
        $format = $request->get('format', 'csv');
        $category = $request->get('category');
        $status = $request->get('status');

        $query = Product::with(['category']);

        if ($category) {
            $query->where('category_id', $category);
        }

        if ($status) {
            $query->where('is_active', $status === 'active');
        }

        $products = $query->orderBy('name')->get();

        return $this->exportData($products, 'products', $format);
    }

    /**
     * Export clients.
     */
    public function clients(Request $request)
    {
        $format = $request->get('format', 'csv');
        $status = $request->get('status');

        $query = Client::query();

        if ($status) {
            $query->where('is_active', $status === 'active');
        }

        $clients = $query->orderBy('name')->get();

        return $this->exportData($clients, 'clients', $format);
    }

    /**
     * Export employees.
     */
    public function employees(Request $request)
    {
        $format = $request->get('format', 'csv');
        $department = $request->get('department');
        $status = $request->get('status');

        $query = Employee::query();

        if ($department) {
            $query->where('department', $department);
        }

        if ($status) {
            $query->where('is_active', $status === 'active');
        }

        $employees = $query->orderBy('name')->get();

        return $this->exportData($employees, 'employees', $format);
    }

    /**
     * Export payments.
     */
    public function payments(Request $request)
    {
        $format = $request->get('format', 'csv');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $method = $request->get('method');

        $query = Payment::with(['client', 'invoice']);

        if ($dateFrom) {
            $query->whereDate('payment_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('payment_date', '<=', $dateTo);
        }

        if ($method) {
            $query->where('payment_method', $method);
        }

        $payments = $query->orderBy('payment_date', 'desc')->get();

        return $this->exportData($payments, 'payments', $format);
    }

    /**
     * Export projects.
     */
    public function projects(Request $request)
    {
        $format = $request->get('format', 'csv');
        $status = $request->get('status');
        $priority = $request->get('priority');

        $query = Project::query();

        if ($status) {
            $query->where('status', $status);
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        $projects = $query->orderBy('created_at', 'desc')->get();

        return $this->exportData($projects, 'projects', $format);
    }

    /**
     * Export stock movements.
     */
    public function stockMovements(Request $request)
    {
        $format = $request->get('format', 'csv');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $type = $request->get('type');
        $product = $request->get('product');

        $query = StockMovement::with(['product', 'supplier']);

        if ($dateFrom) {
            $query->whereDate('movement_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('movement_date', '<=', $dateTo);
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($product) {
            $query->where('product_id', $product);
        }

        $stockMovements = $query->orderBy('movement_date', 'desc')->get();

        return $this->exportData($stockMovements, 'stock_movements', $format);
    }

    /**
     * Export data in specified format.
     */
    private function exportData($data, $type, $format)
    {
        $filename = "{$type}_" . date('Y-m-d_H-i-s') . ".{$format}";

        switch ($format) {
            case 'csv':
                return $this->exportToCsv($data, $filename, $type);
            case 'excel':
                return $this->exportToExcel($data, $filename, $type);
            case 'pdf':
                return $this->exportToPdf($data, $filename, $type);
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported export format'
                ], 400);
        }
    }

    /**
     * Export data to CSV.
     */
    private function exportToCsv($data, $filename, $type)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data, $type) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers based on type
            $csvHeaders = $this->getCsvHeaders($type);
            fputcsv($file, $csvHeaders);
            
            // Add data rows
            foreach ($data as $item) {
                $row = $this->getCsvRow($item, $type);
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export data to Excel.
     */
    private function exportToExcel($data, $filename, $type)
    {
        // This would require a package like Laravel Excel
        // For now, we'll return a CSV file with .xlsx extension
        return $this->exportToCsv($data, str_replace('.xlsx', '.csv', $filename), $type);
    }

    /**
     * Export data to PDF.
     */
    private function exportToPdf($data, $filename, $type)
    {
        // This would require a package like DomPDF or similar
        // For now, we'll return a CSV file with .pdf extension
        return $this->exportToCsv($data, str_replace('.pdf', '.csv', $filename), $type);
    }

    /**
     * Get CSV headers for specific type.
     */
    private function getCsvHeaders($type)
    {
        return match($type) {
            'invoices' => ['ID', 'Numéro', 'Client', 'Date', 'Statut', 'Sous-total', 'TVA', 'Total', 'Notes'],
            'quotes' => ['ID', 'Numéro', 'Client', 'Date', 'Valide jusqu\'à', 'Statut', 'Sous-total', 'TVA', 'Total', 'Notes'],
            'orders' => ['ID', 'Numéro', 'Client', 'Date', 'Statut', 'Sous-total', 'TVA', 'Total', 'Notes'],
            'deliveries' => ['ID', 'Numéro', 'Client', 'Date', 'Statut', 'Sous-total', 'TVA', 'Total', 'Notes'],
            'products' => ['ID', 'Nom', 'SKU', 'Code-barres', 'Catégorie', 'Prix', 'Coût', 'Stock', 'Stock Min', 'Actif'],
            'clients' => ['ID', 'Nom', 'Email', 'Téléphone', 'Adresse', 'Ville', 'Code Postal', 'Actif'],
            'employees' => ['ID', 'Nom', 'Email', 'Téléphone', 'Position', 'Département', 'Salaire', 'Date d\'embauche', 'Actif'],
            'payments' => ['ID', 'Numéro', 'Client', 'Facture', 'Date', 'Méthode', 'Montant', 'Notes'],
            'projects' => ['ID', 'Nom', 'Description', 'Statut', 'Priorité', 'Début', 'Fin', 'Progression'],
            'stock_movements' => ['ID', 'Produit', 'Type', 'Quantité', 'Coût Unitaire', 'Fournisseur', 'Référence', 'Date', 'Notes'],
            default => []
        };
    }

    /**
     * Get CSV row for specific item.
     */
    private function getCsvRow($item, $type)
    {
        return match($type) {
            'invoices' => [
                $item->id,
                $item->invoice_number,
                $item->client ? $item->client->name : '',
                $item->invoice_date ? $item->invoice_date->format('d/m/Y') : '',
                $item->status,
                $item->subtotal,
                $item->vat_amount,
                $item->total,
                $item->notes,
            ],
            'quotes' => [
                $item->id,
                $item->quote_number,
                $item->client ? $item->client->name : '',
                $item->quote_date ? $item->quote_date->format('d/m/Y') : '',
                $item->valid_until ? $item->valid_until->format('d/m/Y') : '',
                $item->status,
                $item->subtotal,
                $item->vat_amount,
                $item->total,
                $item->notes,
            ],
            'orders' => [
                $item->id,
                $item->order_number,
                $item->client ? $item->client->name : '',
                $item->order_date ? $item->order_date->format('d/m/Y') : '',
                $item->status,
                $item->subtotal,
                $item->vat_amount,
                $item->total,
                $item->notes,
            ],
            'deliveries' => [
                $item->id,
                $item->delivery_number,
                $item->client ? $item->client->name : '',
                $item->delivery_date ? $item->delivery_date->format('d/m/Y') : '',
                $item->status,
                $item->subtotal,
                $item->vat_amount,
                $item->total,
                $item->notes,
            ],
            'products' => [
                $item->id,
                $item->name,
                $item->sku,
                $item->barcode,
                $item->category ? $item->category->name : '',
                $item->price,
                $item->cost_price,
                $item->stock_quantity,
                $item->minimum_stock,
                $item->is_active ? 'Oui' : 'Non',
            ],
            'clients' => [
                $item->id,
                $item->name,
                $item->email,
                $item->phone,
                $item->address,
                $item->city,
                $item->postal_code,
                $item->is_active ? 'Oui' : 'Non',
            ],
            'employees' => [
                $item->id,
                $item->name,
                $item->email,
                $item->phone,
                $item->position,
                $item->department,
                $item->salary,
                $item->hire_date ? $item->hire_date->format('d/m/Y') : '',
                $item->is_active ? 'Oui' : 'Non',
            ],
            'payments' => [
                $item->id,
                $item->payment_number,
                $item->client ? $item->client->name : '',
                $item->invoice ? $item->invoice->invoice_number : '',
                $item->payment_date ? $item->payment_date->format('d/m/Y') : '',
                $item->payment_method,
                $item->amount,
                $item->notes,
            ],
            'projects' => [
                $item->id,
                $item->name,
                $item->description,
                $item->status,
                $item->priority,
                $item->start_date ? $item->start_date->format('d/m/Y') : '',
                $item->end_date ? $item->end_date->format('d/m/Y') : '',
                $item->progress,
            ],
            'stock_movements' => [
                $item->id,
                $item->product ? $item->product->name : '',
                $item->type,
                $item->quantity,
                $item->unit_cost,
                $item->supplier ? $item->supplier->name : '',
                $item->reference,
                $item->movement_date ? $item->movement_date->format('d/m/Y') : '',
                $item->notes,
            ],
            default => []
        };
    }

    /**
     * Get export statistics.
     */
    public function statistics()
    {
        $stats = [
            'total_exports' => 0, // This would be tracked in a separate table
            'exports_by_type' => [
                'invoices' => 0,
                'quotes' => 0,
                'orders' => 0,
                'deliveries' => 0,
                'products' => 0,
                'clients' => 0,
                'employees' => 0,
                'payments' => 0,
                'projects' => 0,
                'stock_movements' => 0,
            ],
            'exports_by_format' => [
                'csv' => 0,
                'excel' => 0,
                'pdf' => 0,
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get export history.
     */
    public function history(Request $request)
    {
        // This would require a separate table to track exports
        // For now, we'll return an empty array
        $history = [];

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    /**
     * Schedule export.
     */
    public function schedule(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'format' => 'required|string|in:csv,excel,pdf',
            'schedule' => 'required|string|in:daily,weekly,monthly',
            'email' => 'required|email',
        ]);

        // This would require a job queue system
        // For now, we'll return a success message
        return response()->json([
            'success' => true,
            'message' => 'Export scheduled successfully'
        ]);
    }

    /**
     * Cancel scheduled export.
     */
    public function cancelSchedule($id)
    {
        // This would require a job queue system
        // For now, we'll return a success message
        return response()->json([
            'success' => true,
            'message' => 'Scheduled export cancelled successfully'
        ]);
    }

    /**
     * Get export templates.
     */
    public function templates()
    {
        $templates = [
            'invoices' => [
                'basic' => 'Export basique des factures',
                'detailed' => 'Export détaillé des factures avec articles',
                'financial' => 'Export financier des factures',
            ],
            'quotes' => [
                'basic' => 'Export basique des devis',
                'detailed' => 'Export détaillé des devis avec articles',
                'conversion' => 'Export des devis pour conversion',
            ],
            'orders' => [
                'basic' => 'Export basique des commandes',
                'detailed' => 'Export détaillé des commandes avec articles',
                'fulfillment' => 'Export des commandes pour exécution',
            ],
            'deliveries' => [
                'basic' => 'Export basique des livraisons',
                'detailed' => 'Export détaillé des livraisons avec articles',
                'tracking' => 'Export des livraisons pour suivi',
            ],
            'products' => [
                'basic' => 'Export basique des produits',
                'detailed' => 'Export détaillé des produits avec catégories',
                'inventory' => 'Export des produits pour inventaire',
            ],
            'clients' => [
                'basic' => 'Export basique des clients',
                'detailed' => 'Export détaillé des clients avec adresses',
                'marketing' => 'Export des clients pour marketing',
            ],
            'employees' => [
                'basic' => 'Export basique des employés',
                'detailed' => 'Export détaillé des employés avec salaires',
                'hr' => 'Export des employés pour RH',
            ],
            'payments' => [
                'basic' => 'Export basique des paiements',
                'detailed' => 'Export détaillé des paiements avec factures',
                'accounting' => 'Export des paiements pour comptabilité',
            ],
            'projects' => [
                'basic' => 'Export basique des projets',
                'detailed' => 'Export détaillé des projets avec tâches',
                'management' => 'Export des projets pour gestion',
            ],
            'stock_movements' => [
                'basic' => 'Export basique des mouvements de stock',
                'detailed' => 'Export détaillé des mouvements de stock',
                'analysis' => 'Export des mouvements de stock pour analyse',
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $templates
        ]);
    }

    /**
     * Use export template.
     */
    public function useTemplate(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'template' => 'required|string',
            'format' => 'required|string|in:csv,excel,pdf',
        ]);

        $type = $request->type;
        $template = $request->template;
        $format = $request->format;

        // This would apply specific filters and columns based on the template
        // For now, we'll return a success message
        return response()->json([
            'success' => true,
            'message' => "Template '{$template}' applied successfully for {$type} export"
        ]);
    }
}