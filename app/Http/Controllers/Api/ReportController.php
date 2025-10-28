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
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission.soft:view_reports');
    }

    /**
     * Display a listing of available reports.
     */
    public function index(): JsonResponse
    {
        $reports = [
            'sales' => [
                'title' => 'Sales Reports',
                'description' => 'Sales analysis and commercial performance',
                'reports' => [
                    'sales_summary' => 'Sales Summary',
                    'sales_by_period' => 'Sales by Period',
                    'sales_by_product' => 'Sales by Product',
                    'sales_by_client' => 'Sales by Client',
                    'sales_by_employee' => 'Sales by Employee',
                ]
            ],
            'financial' => [
                'title' => 'Financial Reports',
                'description' => 'Financial and accounting analysis',
                'reports' => [
                    'revenue_summary' => 'Revenue Summary',
                    'expense_summary' => 'Expense Summary',
                    'profit_loss' => 'Profit & Loss',
                    'cash_flow' => 'Cash Flow',
                    'aged_receivables' => 'Aged Receivables',
                ]
            ],
            'inventory' => [
                'title' => 'Inventory Reports',
                'description' => 'Stock and movement analysis',
                'reports' => [
                    'stock_summary' => 'Stock Summary',
                    'stock_movements' => 'Stock Movements',
                    'low_stock' => 'Low Stock',
                    'stock_valuation' => 'Stock Valuation',
                    'stock_turnover' => 'Stock Turnover',
                ]
            ],
            'clients' => [
                'title' => 'Client Reports',
                'description' => 'Client base analysis',
                'reports' => [
                    'client_summary' => 'Client Summary',
                    'client_activity' => 'Client Activity',
                    'client_profitability' => 'Client Profitability',
                    'client_geography' => 'Client Geography',
                ]
            ],
            'employees' => [
                'title' => 'Employee Reports',
                'description' => 'Employee performance analysis',
                'reports' => [
                    'employee_summary' => 'Employee Summary',
                    'employee_performance' => 'Employee Performance',
                    'employee_sales' => 'Employee Sales',
                    'employee_attendance' => 'Employee Attendance',
                ]
            ],
            'projects' => [
                'title' => 'Project Reports',
                'description' => 'Project and task analysis',
                'reports' => [
                    'project_summary' => 'Project Summary',
                    'project_progress' => 'Project Progress',
                    'project_profitability' => 'Project Profitability',
                    'project_timeline' => 'Project Timeline',
                ]
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $reports
        ]);
    }

    /**
     * Generate sales summary report.
     */
    public function salesSummary(Request $request): JsonResponse
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = [
            'total_invoices' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->count(),
            'total_quotes' => Quote::whereBetween('quote_date', [$dateFrom, $dateTo])->count(),
            'total_orders' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->count(),
            'total_deliveries' => Delivery::whereBetween('delivery_date', [$dateFrom, $dateTo])->count(),
            'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
            'total_quotes_value' => Quote::whereBetween('quote_date', [$dateFrom, $dateTo])->sum('total'),
            'total_orders_value' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->sum('total'),
            'average_invoice_value' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->avg('total'),
            'conversion_rate' => $this->calculateConversionRate($dateFrom, $dateTo),
            'top_products' => $this->getTopProducts($dateFrom, $dateTo),
            'top_clients' => $this->getTopClients($dateFrom, $dateTo),
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate sales by period report.
     */
    public function salesByPeriod(Request $request): JsonResponse
    {
        $period = $request->get('period', 'month'); // day, week, month, quarter, year
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = $this->getSalesByPeriod($dateFrom, $dateTo, $period);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate sales by product report.
     */
    public function salesByProduct(Request $request): JsonResponse
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = $this->getSalesByProduct($dateFrom, $dateTo);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate sales by client report.
     */
    public function salesByClient(Request $request): JsonResponse
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = $this->getSalesByClient($dateFrom, $dateTo);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate sales by employee report.
     */
    public function salesByEmployee(Request $request): JsonResponse
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = $this->getSalesByEmployee($dateFrom, $dateTo);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate revenue summary report.
     */
    public function revenueSummary(Request $request): JsonResponse
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = [
            'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
            'total_payments' => Payment::whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount'),
            'outstanding_receivables' => Invoice::where('status', '!=', 'paid')->sum('total'),
            'revenue_by_month' => $this->getRevenueByMonth($dateFrom, $dateTo),
            'payment_methods' => $this->getPaymentMethods($dateFrom, $dateTo),
            'aged_receivables' => $this->getAgedReceivables(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate stock summary report.
     */
    public function stockSummary(Request $request): JsonResponse
    {
        $data = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock_products' => Product::where('stock_quantity', '<=', DB::raw('minimum_stock'))->count(),
            'out_of_stock_products' => Product::where('stock_quantity', 0)->count(),
            'total_stock_value' => Product::sum(DB::raw('stock_quantity * cost_price')),
            'stock_movements' => $this->getStockMovements(),
            'top_products_by_stock' => $this->getTopProductsByStock(),
            'stock_categories' => $this->getStockByCategory(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate client summary report.
     */
    public function clientSummary(Request $request): JsonResponse
    {
        $data = [
            'total_clients' => Client::count(),
            'active_clients' => Client::where('is_active', true)->count(),
            'new_clients' => Client::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
            'top_clients_by_revenue' => $this->getTopClientsByRevenue(),
            'clients_by_region' => $this->getClientsByRegion(),
            'client_activity' => $this->getClientActivity(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate employee summary report.
     */
    public function employeeSummary(Request $request): JsonResponse
    {
        $data = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('is_active', true)->count(),
            'employees_by_department' => $this->getEmployeesByDepartment(),
            'employee_performance' => $this->getEmployeePerformance(),
            'employee_sales' => $this->getEmployeeSales(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate project summary report.
     */
    public function projectSummary(Request $request): JsonResponse
    {
        $data = [
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'completed_projects' => Project::where('status', 'completed')->count(),
            'projects_by_status' => $this->getProjectsByStatus(),
            'projects_by_priority' => $this->getProjectsByPriority(),
            'project_progress' => $this->getProjectProgress(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Export report to CSV.
     */
    public function export(Request $request): JsonResponse
    {
        $reportType = $request->get('report_type');
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = $this->generateReportData($reportType, $dateFrom, $dateTo);

        $filename = "report_{$reportType}_" . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, array_keys($data[0] ?? []));
            
            // Add data rows
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Calculate conversion rate.
     */
    private function calculateConversionRate($dateFrom, $dateTo)
    {
        $quotes = Quote::whereBetween('quote_date', [$dateFrom, $dateTo])->count();
        $invoices = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->count();
        
        return $quotes > 0 ? ($invoices / $quotes) * 100 : 0;
    }

    /**
     * Get top products.
     */
    private function getTopProducts($dateFrom, $dateTo)
    {
        return DB::table('invoice_items')
            ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
            ->join('products', 'invoice_items.product_id', '=', 'products.id')
            ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
            ->select('products.name', DB::raw('SUM(invoice_items.quantity) as total_quantity'), DB::raw('SUM(invoice_items.total) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get top clients.
     */
    private function getTopClients($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
            ->select('clients.name', DB::raw('COUNT(invoices.id) as total_invoices'), DB::raw('SUM(invoices.total) as total_revenue'))
            ->groupBy('clients.id', 'clients.name')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get sales by period.
     */
    private function getSalesByPeriod($dateFrom, $dateTo, $period)
    {
        $format = match($period) {
            'day' => '%Y-%m-%d',
            'week' => '%Y-%u',
            'month' => '%Y-%m',
            'quarter' => '%Y-%q',
            'year' => '%Y',
            default => '%Y-%m'
        };

        return DB::table('invoices')
            ->whereBetween('invoice_date', [$dateFrom, $dateTo])
            ->select(DB::raw("DATE_FORMAT(invoice_date, '{$format}') as period"), DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }

    /**
     * Get sales by product.
     */
    private function getSalesByProduct($dateFrom, $dateTo)
    {
        return DB::table('invoice_items')
            ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
            ->join('products', 'invoice_items.product_id', '=', 'products.id')
            ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
            ->select('products.name', DB::raw('SUM(invoice_items.quantity) as total_quantity'), DB::raw('SUM(invoice_items.total) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_revenue', 'desc')
            ->get();
    }

    /**
     * Get sales by client.
     */
    private function getSalesByClient($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
            ->select('clients.name', DB::raw('COUNT(invoices.id) as total_invoices'), DB::raw('SUM(invoices.total) as total_revenue'))
            ->groupBy('clients.id', 'clients.name')
            ->orderBy('total_revenue', 'desc')
            ->get();
    }

    /**
     * Get sales by employee.
     */
    private function getSalesByEmployee($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->join('employees', 'invoices.employee_id', '=', 'employees.id')
            ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
            ->select('employees.name', DB::raw('COUNT(invoices.id) as total_invoices'), DB::raw('SUM(invoices.total) as total_revenue'))
            ->groupBy('employees.id', 'employees.name')
            ->orderBy('total_revenue', 'desc')
            ->get();
    }

    /**
     * Get revenue by month.
     */
    private function getRevenueByMonth($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->whereBetween('invoice_date', [$dateFrom, $dateTo])
            ->select(DB::raw('DATE_FORMAT(invoice_date, "%Y-%m") as month'), DB::raw('SUM(total) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Get payment methods.
     */
    private function getPaymentMethods($dateFrom, $dateTo)
    {
        return DB::table('payments')
            ->whereBetween('payment_date', [$dateFrom, $dateTo])
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->get();
    }

    /**
     * Get aged receivables.
     */
    private function getAgedReceivables()
    {
        return DB::table('invoices')
            ->where('status', '!=', 'paid')
            ->select(
                DB::raw('CASE 
                    WHEN DATEDIFF(NOW(), invoice_date) <= 30 THEN "0-30 days"
                    WHEN DATEDIFF(NOW(), invoice_date) <= 60 THEN "31-60 days"
                    WHEN DATEDIFF(NOW(), invoice_date) <= 90 THEN "61-90 days"
                    ELSE "90+ days"
                END as age_group'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('age_group')
            ->get();
    }

    /**
     * Get stock movements.
     */
    private function getStockMovements()
    {
        return StockMovement::with(['product'])
            ->orderBy('movement_date', 'desc')
            ->limit(20)
            ->get();
    }

    /**
     * Get top products by stock.
     */
    private function getTopProductsByStock()
    {
        return Product::orderBy('stock_quantity', 'desc')
            ->limit(10)
            ->get(['name', 'stock_quantity', 'minimum_stock']);
    }

    /**
     * Get stock by category.
     */
    private function getStockByCategory()
    {
        return DB::table('products')
            ->join('product_categories', 'products.category_id', '=', 'product_categories.id')
            ->select('product_categories.name', DB::raw('COUNT(products.id) as count'), DB::raw('SUM(products.stock_quantity) as total_stock'))
            ->groupBy('product_categories.id', 'product_categories.name')
            ->get();
    }

    /**
     * Get top clients by revenue.
     */
    private function getTopClientsByRevenue()
    {
        return DB::table('invoices')
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->select('clients.name', DB::raw('SUM(invoices.total) as total_revenue'))
            ->groupBy('clients.id', 'clients.name')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get clients by region.
     */
    private function getClientsByRegion()
    {
        return DB::table('clients')
            ->select('city', DB::raw('COUNT(*) as count'))
            ->groupBy('city')
            ->orderBy('count', 'desc')
            ->get();
    }

    /**
     * Get client activity.
     */
    private function getClientActivity()
    {
        return DB::table('invoices')
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->select('clients.name', DB::raw('COUNT(invoices.id) as total_invoices'), DB::raw('MAX(invoices.invoice_date) as last_invoice'))
            ->groupBy('clients.id', 'clients.name')
            ->orderBy('last_invoice', 'desc')
            ->limit(20)
            ->get();
    }

    /**
     * Get employees by department.
     */
    private function getEmployeesByDepartment()
    {
        return DB::table('employees')
            ->select('department', DB::raw('COUNT(*) as count'))
            ->groupBy('department')
            ->get();
    }

    /**
     * Get employee performance.
     */
    private function getEmployeePerformance()
    {
        return DB::table('invoices')
            ->join('employees', 'invoices.employee_id', '=', 'employees.id')
            ->select('employees.name', DB::raw('COUNT(invoices.id) as total_invoices'), DB::raw('SUM(invoices.total) as total_revenue'))
            ->groupBy('employees.id', 'employees.name')
            ->orderBy('total_revenue', 'desc')
            ->get();
    }

    /**
     * Get employee sales.
     */
    private function getEmployeeSales()
    {
        return DB::table('invoices')
            ->join('employees', 'invoices.employee_id', '=', 'employees.id')
            ->where('invoices.invoice_date', '>=', Carbon::now()->startOfMonth())
            ->select('employees.name', DB::raw('COUNT(invoices.id) as total_invoices'), DB::raw('SUM(invoices.total) as total_revenue'))
            ->groupBy('employees.id', 'employees.name')
            ->orderBy('total_revenue', 'desc')
            ->get();
    }

    /**
     * Get projects by status.
     */
    private function getProjectsByStatus()
    {
        return DB::table('projects')
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();
    }

    /**
     * Get projects by priority.
     */
    private function getProjectsByPriority()
    {
        return DB::table('projects')
            ->select('priority', DB::raw('COUNT(*) as count'))
            ->groupBy('priority')
            ->get();
    }

    /**
     * Get project progress.
     */
    private function getProjectProgress()
    {
        return DB::table('projects')
            ->select('name', 'progress', 'status', 'priority')
            ->orderBy('progress', 'desc')
            ->get();
    }

    /**
     * Generate report data.
     */
    private function generateReportData($reportType, $dateFrom, $dateTo)
    {
        return match($reportType) {
            'sales_summary' => $this->getSalesSummaryData($dateFrom, $dateTo),
            'sales_by_period' => $this->getSalesByPeriod($dateFrom, $dateTo, 'month'),
            'sales_by_product' => $this->getSalesByProduct($dateFrom, $dateTo),
            'sales_by_client' => $this->getSalesByClient($dateFrom, $dateTo),
            'sales_by_employee' => $this->getSalesByEmployee($dateFrom, $dateTo),
            'revenue_summary' => $this->getRevenueSummaryData($dateFrom, $dateTo),
            'stock_summary' => $this->getStockSummaryData(),
            'client_summary' => $this->getClientSummaryData(),
            'employee_summary' => $this->getEmployeeSummaryData(),
            'project_summary' => $this->getProjectSummaryData(),
            default => []
        };
    }

    /**
     * Get sales summary data.
     */
    private function getSalesSummaryData($dateFrom, $dateTo)
    {
        return [
            'total_invoices' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->count(),
            'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
            'average_invoice_value' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->avg('total'),
        ];
    }

    /**
     * Get revenue summary data.
     */
    private function getRevenueSummaryData($dateFrom, $dateTo)
    {
        return [
            'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
            'total_payments' => Payment::whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount'),
            'outstanding_receivables' => Invoice::where('status', '!=', 'paid')->sum('total'),
        ];
    }

    /**
     * Get stock summary data.
     */
    private function getStockSummaryData()
    {
        return [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock_products' => Product::where('stock_quantity', '<=', DB::raw('minimum_stock'))->count(),
            'total_stock_value' => Product::sum(DB::raw('stock_quantity * cost_price')),
        ];
    }

    /**
     * Get client summary data.
     */
    private function getClientSummaryData()
    {
        return [
            'total_clients' => Client::count(),
            'active_clients' => Client::where('is_active', true)->count(),
            'new_clients' => Client::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
        ];
    }

    /**
     * Get employee summary data.
     */
    private function getEmployeeSummaryData()
    {
        return [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('is_active', true)->count(),
        ];
    }

    /**
     * Get project summary data.
     */
    private function getProjectSummaryData()
    {
        return [
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'completed_projects' => Project::where('status', 'completed')->count(),
        ];
    }
}