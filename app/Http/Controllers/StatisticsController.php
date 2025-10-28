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

class StatisticsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:view_statistics');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $statistics = [
            'dashboard' => [
                'title' => 'Tableau de Bord',
                'description' => 'Vue d\'ensemble des statistiques principales',
                'endpoint' => 'dashboard'
            ],
            'sales' => [
                'title' => 'Statistiques de Ventes',
                'description' => 'Analyse des performances commerciales',
                'endpoint' => 'sales'
            ],
            'financial' => [
                'title' => 'Statistiques Financières',
                'description' => 'Analyse financière et comptable',
                'endpoint' => 'financial'
            ],
            'inventory' => [
                'title' => 'Statistiques d\'Inventaire',
                'description' => 'Analyse des stocks et mouvements',
                'endpoint' => 'inventory'
            ],
            'clients' => [
                'title' => 'Statistiques Clients',
                'description' => 'Analyse de la base clients',
                'endpoint' => 'clients'
            ],
            'employees' => [
                'title' => 'Statistiques Employés',
                'description' => 'Analyse des performances employés',
                'endpoint' => 'employees'
            ],
            'projects' => [
                'title' => 'Statistiques Projets',
                'description' => 'Analyse des projets et tâches',
                'endpoint' => 'projects'
            ],
            'performance' => [
                'title' => 'Statistiques de Performance',
                'description' => 'Analyse des performances globales',
                'endpoint' => 'performance'
            ],
        ];

        return view('statistics.index', compact('statistics'));
    }

    /**
     * Get dashboard statistics.
     */
    public function dashboard(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = [
            'overview' => [
                'total_invoices' => Invoice::count(),
                'total_quotes' => Quote::count(),
                'total_orders' => Order::count(),
                'total_deliveries' => Delivery::count(),
                'total_clients' => Client::count(),
                'total_products' => Product::count(),
                'total_employees' => Employee::count(),
                'total_projects' => Project::count(),
            ],
            'recent_activity' => [
                'recent_invoices' => Invoice::with(['client'])->orderBy('created_at', 'desc')->limit(5)->get(),
                'recent_quotes' => Quote::with(['client'])->orderBy('created_at', 'desc')->limit(5)->get(),
                'recent_orders' => Order::with(['client'])->orderBy('created_at', 'desc')->limit(5)->get(),
                'recent_deliveries' => Delivery::with(['client'])->orderBy('created_at', 'desc')->limit(5)->get(),
            ],
            'financial_summary' => [
                'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
                'total_payments' => Payment::whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount'),
                'outstanding_receivables' => Invoice::where('status', '!=', 'paid')->sum('total'),
                'average_invoice_value' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->avg('total'),
            ],
            'inventory_summary' => [
                'total_products' => Product::count(),
                'active_products' => Product::where('is_active', true)->count(),
                'low_stock_products' => Product::where('stock_quantity', '<=', DB::raw('minimum_stock'))->count(),
                'out_of_stock_products' => Product::where('stock_quantity', 0)->count(),
                'total_stock_value' => Product::sum(DB::raw('stock_quantity * cost_price')),
            ],
            'client_summary' => [
                'total_clients' => Client::count(),
                'active_clients' => Client::where('is_active', true)->count(),
                'new_clients' => Client::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
                'top_clients' => $this->getTopClients($dateFrom, $dateTo),
            ],
            'employee_summary' => [
                'total_employees' => Employee::count(),
                'active_employees' => Employee::where('is_active', true)->count(),
                'employees_by_department' => $this->getEmployeesByDepartment(),
                'top_performers' => $this->getTopPerformers($dateFrom, $dateTo),
            ],
            'project_summary' => [
                'total_projects' => Project::count(),
                'active_projects' => Project::where('status', 'active')->count(),
                'completed_projects' => Project::where('status', 'completed')->count(),
                'projects_by_status' => $this->getProjectsByStatus(),
                'projects_by_priority' => $this->getProjectsByPriority(),
            ],
            'performance_metrics' => [
                'conversion_rate' => $this->calculateConversionRate($dateFrom, $dateTo),
                'average_order_value' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->avg('total'),
                'customer_retention_rate' => $this->calculateCustomerRetentionRate($dateFrom, $dateTo),
                'inventory_turnover' => $this->calculateInventoryTurnover($dateFrom, $dateTo),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return view('statistics.dashboard', compact('data', 'dateFrom', 'dateTo'));
    }

    /**
     * Get sales statistics.
     */
    public function sales(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = [
            'sales_overview' => [
                'total_sales' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
                'total_quotes' => Quote::whereBetween('quote_date', [$dateFrom, $dateTo])->sum('total'),
                'total_orders' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->sum('total'),
                'total_deliveries' => Delivery::whereBetween('delivery_date', [$dateFrom, $dateTo])->sum('total'),
            ],
            'sales_by_period' => $this->getSalesByPeriod($dateFrom, $dateTo),
            'sales_by_product' => $this->getSalesByProduct($dateFrom, $dateTo),
            'sales_by_client' => $this->getSalesByClient($dateFrom, $dateTo),
            'sales_by_employee' => $this->getSalesByEmployee($dateFrom, $dateTo),
            'top_products' => $this->getTopProducts($dateFrom, $dateTo),
            'top_clients' => $this->getTopClients($dateFrom, $dateTo),
            'conversion_rates' => [
                'quote_to_invoice' => $this->calculateQuoteToInvoiceConversion($dateFrom, $dateTo),
                'order_to_delivery' => $this->calculateOrderToDeliveryConversion($dateFrom, $dateTo),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return view('statistics.sales', compact('data', 'dateFrom', 'dateTo'));
    }

    /**
     * Get financial statistics.
     */
    public function financial(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = [
            'revenue_overview' => [
                'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
                'total_payments' => Payment::whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount'),
                'outstanding_receivables' => Invoice::where('status', '!=', 'paid')->sum('total'),
                'average_invoice_value' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->avg('total'),
            ],
            'revenue_by_month' => $this->getRevenueByMonth($dateFrom, $dateTo),
            'payment_methods' => $this->getPaymentMethods($dateFrom, $dateTo),
            'aged_receivables' => $this->getAgedReceivables(),
            'financial_ratios' => [
                'receivables_turnover' => $this->calculateReceivablesTurnover($dateFrom, $dateTo),
                'average_collection_period' => $this->calculateAverageCollectionPeriod($dateFrom, $dateTo),
                'payment_efficiency' => $this->calculatePaymentEfficiency($dateFrom, $dateTo),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return view('statistics.financial', compact('data', 'dateFrom', 'dateTo'));
    }

    /**
     * Get inventory statistics.
     */
    public function inventory(Request $request)
    {
        $data = [
            'inventory_overview' => [
                'total_products' => Product::count(),
                'active_products' => Product::where('is_active', true)->count(),
                'low_stock_products' => Product::where('stock_quantity', '<=', DB::raw('minimum_stock'))->count(),
                'out_of_stock_products' => Product::where('stock_quantity', 0)->count(),
                'total_stock_value' => Product::sum(DB::raw('stock_quantity * cost_price')),
            ],
            'stock_movements' => $this->getStockMovements(),
            'top_products_by_stock' => $this->getTopProductsByStock(),
            'stock_categories' => $this->getStockByCategory(),
            'inventory_metrics' => [
                'inventory_turnover' => $this->calculateInventoryTurnover(),
                'stock_velocity' => $this->calculateStockVelocity(),
                'carrying_cost' => $this->calculateCarryingCost(),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return view('statistics.inventory', compact('data'));
    }

    /**
     * Get client statistics.
     */
    public function clients(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = [
            'client_overview' => [
                'total_clients' => Client::count(),
                'active_clients' => Client::where('is_active', true)->count(),
                'new_clients' => Client::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
                'repeat_clients' => $this->getRepeatClients($dateFrom, $dateTo),
            ],
            'clients_by_region' => $this->getClientsByRegion(),
            'client_activity' => $this->getClientActivity(),
            'top_clients_by_revenue' => $this->getTopClientsByRevenue($dateFrom, $dateTo),
            'client_metrics' => [
                'customer_retention_rate' => $this->calculateCustomerRetentionRate($dateFrom, $dateTo),
                'average_client_value' => $this->calculateAverageClientValue($dateFrom, $dateTo),
                'client_satisfaction' => $this->calculateClientSatisfaction($dateFrom, $dateTo),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return view('statistics.clients', compact('data', 'dateFrom', 'dateTo'));
    }

    /**
     * Get employee statistics.
     */
    public function employees(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = [
            'employee_overview' => [
                'total_employees' => Employee::count(),
                'active_employees' => Employee::where('is_active', true)->count(),
                'employees_by_department' => $this->getEmployeesByDepartment(),
                'employees_by_position' => $this->getEmployeesByPosition(),
            ],
            'employee_performance' => $this->getEmployeePerformance($dateFrom, $dateTo),
            'employee_sales' => $this->getEmployeeSales($dateFrom, $dateTo),
            'top_performers' => $this->getTopPerformers($dateFrom, $dateTo),
            'employee_metrics' => [
                'average_sales_per_employee' => $this->calculateAverageSalesPerEmployee($dateFrom, $dateTo),
                'employee_productivity' => $this->calculateEmployeeProductivity($dateFrom, $dateTo),
                'employee_retention_rate' => $this->calculateEmployeeRetentionRate($dateFrom, $dateTo),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return view('statistics.employees', compact('data', 'dateFrom', 'dateTo'));
    }

    /**
     * Get project statistics.
     */
    public function projects(Request $request)
    {
        $data = [
            'project_overview' => [
                'total_projects' => Project::count(),
                'active_projects' => Project::where('status', 'active')->count(),
                'completed_projects' => Project::where('status', 'completed')->count(),
                'overdue_projects' => Project::where('end_date', '<', Carbon::now())->where('status', '!=', 'completed')->count(),
            ],
            'projects_by_status' => $this->getProjectsByStatus(),
            'projects_by_priority' => $this->getProjectsByPriority(),
            'project_progress' => $this->getProjectProgress(),
            'project_metrics' => [
                'average_project_duration' => $this->calculateAverageProjectDuration(),
                'project_success_rate' => $this->calculateProjectSuccessRate(),
                'project_efficiency' => $this->calculateProjectEfficiency(),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return view('statistics.projects', compact('data'));
    }

    /**
     * Get performance statistics.
     */
    public function performance(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = [
            'performance_overview' => [
                'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
                'total_orders' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->count(),
                'total_clients' => Client::count(),
                'total_products' => Product::count(),
            ],
            'performance_metrics' => [
                'conversion_rate' => $this->calculateConversionRate($dateFrom, $dateTo),
                'average_order_value' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->avg('total'),
                'customer_retention_rate' => $this->calculateCustomerRetentionRate($dateFrom, $dateTo),
                'inventory_turnover' => $this->calculateInventoryTurnover($dateFrom, $dateTo),
                'receivables_turnover' => $this->calculateReceivablesTurnover($dateFrom, $dateTo),
                'employee_productivity' => $this->calculateEmployeeProductivity($dateFrom, $dateTo),
            ],
            'trend_analysis' => [
                'revenue_trend' => $this->getRevenueTrend($dateFrom, $dateTo),
                'order_trend' => $this->getOrderTrend($dateFrom, $dateTo),
                'client_trend' => $this->getClientTrend($dateFrom, $dateTo),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return view('statistics.performance', compact('data', 'dateFrom', 'dateTo'));
    }

    /**
     * Export statistics to CSV.
     */
    public function export(Request $request)
    {
        $statisticsType = $request->get('statistics_type');
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
        $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());

        $data = $this->generateStatisticsData($statisticsType, $dateFrom, $dateTo);

        $filename = "statistics_{$statisticsType}_" . date('Y-m-d_H-i-s') . '.csv';
        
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
     * Calculate customer retention rate.
     */
    private function calculateCustomerRetentionRate($dateFrom, $dateTo)
    {
        $totalClients = Client::count();
        $repeatClients = $this->getRepeatClients($dateFrom, $dateTo);
        
        return $totalClients > 0 ? ($repeatClients / $totalClients) * 100 : 0;
    }

    /**
     * Calculate inventory turnover.
     */
    private function calculateInventoryTurnover($dateFrom = null, $dateTo = null)
    {
        $costOfGoodsSold = 0;
        $averageInventory = Product::avg(DB::raw('stock_quantity * cost_price'));
        
        if ($dateFrom && $dateTo) {
            $costOfGoodsSold = DB::table('invoice_items')
                ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
                ->join('products', 'invoice_items.product_id', '=', 'products.id')
                ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
                ->sum(DB::raw('invoice_items.quantity * products.cost_price'));
        }
        
        return $averageInventory > 0 ? $costOfGoodsSold / $averageInventory : 0;
    }

    /**
     * Calculate receivables turnover.
     */
    private function calculateReceivablesTurnover($dateFrom, $dateTo)
    {
        $netCreditSales = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total');
        $averageReceivables = Invoice::where('status', '!=', 'paid')->avg('total');
        
        return $averageReceivables > 0 ? $netCreditSales / $averageReceivables : 0;
    }

    /**
     * Calculate average collection period.
     */
    private function calculateAverageCollectionPeriod($dateFrom, $dateTo)
    {
        $receivablesTurnover = $this->calculateReceivablesTurnover($dateFrom, $dateTo);
        
        return $receivablesTurnover > 0 ? 365 / $receivablesTurnover : 0;
    }

    /**
     * Calculate payment efficiency.
     */
    private function calculatePaymentEfficiency($dateFrom, $dateTo)
    {
        $totalInvoices = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total');
        $totalPayments = Payment::whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount');
        
        return $totalInvoices > 0 ? ($totalPayments / $totalInvoices) * 100 : 0;
    }

    /**
     * Calculate stock velocity.
     */
    private function calculateStockVelocity()
    {
        $totalStockValue = Product::sum(DB::raw('stock_quantity * cost_price'));
        $averageDailySales = Invoice::where('created_at', '>=', Carbon::now()->subDays(30))->avg('total');
        
        return $averageDailySales > 0 ? $totalStockValue / $averageDailySales : 0;
    }

    /**
     * Calculate carrying cost.
     */
    private function calculateCarryingCost()
    {
        $totalStockValue = Product::sum(DB::raw('stock_quantity * cost_price'));
        $carryingCostRate = 0.25; // 25% annual carrying cost
        
        return $totalStockValue * $carryingCostRate;
    }

    /**
     * Calculate average client value.
     */
    private function calculateAverageClientValue($dateFrom, $dateTo)
    {
        $totalRevenue = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total');
        $totalClients = Client::count();
        
        return $totalClients > 0 ? $totalRevenue / $totalClients : 0;
    }

    /**
     * Calculate client satisfaction.
     */
    private function calculateClientSatisfaction($dateFrom, $dateTo)
    {
        // This is a simplified calculation - in a real application, you would have actual satisfaction data
        $totalInvoices = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->count();
        $paidInvoices = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->where('status', 'paid')->count();
        
        return $totalInvoices > 0 ? ($paidInvoices / $totalInvoices) * 100 : 0;
    }

    /**
     * Calculate average sales per employee.
     */
    private function calculateAverageSalesPerEmployee($dateFrom, $dateTo)
    {
        $totalSales = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total');
        $totalEmployees = Employee::where('is_active', true)->count();
        
        return $totalEmployees > 0 ? $totalSales / $totalEmployees : 0;
    }

    /**
     * Calculate employee productivity.
     */
    private function calculateEmployeeProductivity($dateFrom, $dateTo)
    {
        $totalInvoices = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->count();
        $totalEmployees = Employee::where('is_active', true)->count();
        
        return $totalEmployees > 0 ? $totalInvoices / $totalEmployees : 0;
    }

    /**
     * Calculate employee retention rate.
     */
    private function calculateEmployeeRetentionRate($dateFrom, $dateTo)
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('is_active', true)->count();
        
        return $totalEmployees > 0 ? ($activeEmployees / $totalEmployees) * 100 : 0;
    }

    /**
     * Calculate average project duration.
     */
    private function calculateAverageProjectDuration()
    {
        $completedProjects = Project::where('status', 'completed')
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->get();
        
        $totalDuration = 0;
        foreach ($completedProjects as $project) {
            $totalDuration += $project->start_date->diffInDays($project->end_date);
        }
        
        return $completedProjects->count() > 0 ? $totalDuration / $completedProjects->count() : 0;
    }

    /**
     * Calculate project success rate.
     */
    private function calculateProjectSuccessRate()
    {
        $totalProjects = Project::count();
        $completedProjects = Project::where('status', 'completed')->count();
        
        return $totalProjects > 0 ? ($completedProjects / $totalProjects) * 100 : 0;
    }

    /**
     * Calculate project efficiency.
     */
    private function calculateProjectEfficiency()
    {
        $totalProjects = Project::count();
        $onTimeProjects = Project::where('status', 'completed')
            ->where('end_date', '<=', DB::raw('planned_end_date'))
            ->count();
        
        return $totalProjects > 0 ? ($onTimeProjects / $totalProjects) * 100 : 0;
    }

    /**
     * Get repeat clients.
     */
    private function getRepeatClients($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
            ->select('clients.id')
            ->groupBy('clients.id')
            ->havingRaw('COUNT(invoices.id) > 1')
            ->count();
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
     * Get employees by position.
     */
    private function getEmployeesByPosition()
    {
        return DB::table('employees')
            ->select('position', DB::raw('COUNT(*) as count'))
            ->groupBy('position')
            ->get();
    }

    /**
     * Get top performers.
     */
    private function getTopPerformers($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->join('employees', 'invoices.employee_id', '=', 'employees.id')
            ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
            ->select('employees.name', DB::raw('COUNT(invoices.id) as total_invoices'), DB::raw('SUM(invoices.total) as total_revenue'))
            ->groupBy('employees.id', 'employees.name')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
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
     * Get sales by period.
     */
    private function getSalesByPeriod($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->whereBetween('invoice_date', [$dateFrom, $dateTo])
            ->select(DB::raw('DATE_FORMAT(invoice_date, "%Y-%m") as period'), DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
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
     * Get top clients by revenue.
     */
    private function getTopClientsByRevenue($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->whereBetween('invoices.invoice_date', [$dateFrom, $dateTo])
            ->select('clients.name', DB::raw('SUM(invoices.total) as total_revenue'))
            ->groupBy('clients.id', 'clients.name')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get employee performance.
     */
    private function getEmployeePerformance($dateFrom, $dateTo)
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
     * Get employee sales.
     */
    private function getEmployeeSales($dateFrom, $dateTo)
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
     * Calculate quote to invoice conversion.
     */
    private function calculateQuoteToInvoiceConversion($dateFrom, $dateTo)
    {
        $quotes = Quote::whereBetween('quote_date', [$dateFrom, $dateTo])->count();
        $invoices = Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->count();
        
        return $quotes > 0 ? ($invoices / $quotes) * 100 : 0;
    }

    /**
     * Calculate order to delivery conversion.
     */
    private function calculateOrderToDeliveryConversion($dateFrom, $dateTo)
    {
        $orders = Order::whereBetween('order_date', [$dateFrom, $dateTo])->count();
        $deliveries = Delivery::whereBetween('delivery_date', [$dateFrom, $dateTo])->count();
        
        return $orders > 0 ? ($deliveries / $orders) * 100 : 0;
    }

    /**
     * Get revenue trend.
     */
    private function getRevenueTrend($dateFrom, $dateTo)
    {
        return DB::table('invoices')
            ->whereBetween('invoice_date', [$dateFrom, $dateTo])
            ->select(DB::raw('DATE_FORMAT(invoice_date, "%Y-%m") as month'), DB::raw('SUM(total) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Get order trend.
     */
    private function getOrderTrend($dateFrom, $dateTo)
    {
        return DB::table('orders')
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->select(DB::raw('DATE_FORMAT(order_date, "%Y-%m") as month'), DB::raw('COUNT(*) as count'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Get client trend.
     */
    private function getClientTrend($dateFrom, $dateTo)
    {
        return DB::table('clients')
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('COUNT(*) as count'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Generate statistics data.
     */
    private function generateStatisticsData($statisticsType, $dateFrom, $dateTo)
    {
        return match($statisticsType) {
            'dashboard' => $this->getDashboardData($dateFrom, $dateTo),
            'sales' => $this->getSalesData($dateFrom, $dateTo),
            'financial' => $this->getFinancialData($dateFrom, $dateTo),
            'inventory' => $this->getInventoryData(),
            'clients' => $this->getClientsData($dateFrom, $dateTo),
            'employees' => $this->getEmployeesData($dateFrom, $dateTo),
            'projects' => $this->getProjectsData(),
            'performance' => $this->getPerformanceData($dateFrom, $dateTo),
            default => []
        };
    }

    /**
     * Get dashboard data.
     */
    private function getDashboardData($dateFrom, $dateTo)
    {
        return [
            'total_invoices' => Invoice::count(),
            'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
            'total_clients' => Client::count(),
            'total_products' => Product::count(),
        ];
    }

    /**
     * Get sales data.
     */
    private function getSalesData($dateFrom, $dateTo)
    {
        return [
            'total_sales' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
            'total_orders' => Order::whereBetween('order_date', [$dateFrom, $dateTo])->count(),
            'conversion_rate' => $this->calculateConversionRate($dateFrom, $dateTo),
        ];
    }

    /**
     * Get financial data.
     */
    private function getFinancialData($dateFrom, $dateTo)
    {
        return [
            'total_revenue' => Invoice::whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('total'),
            'total_payments' => Payment::whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount'),
            'outstanding_receivables' => Invoice::where('status', '!=', 'paid')->sum('total'),
        ];
    }

    /**
     * Get inventory data.
     */
    private function getInventoryData()
    {
        return [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock_products' => Product::where('stock_quantity', '<=', DB::raw('minimum_stock'))->count(),
            'total_stock_value' => Product::sum(DB::raw('stock_quantity * cost_price')),
        ];
    }

    /**
     * Get clients data.
     */
    private function getClientsData($dateFrom, $dateTo)
    {
        return [
            'total_clients' => Client::count(),
            'active_clients' => Client::where('is_active', true)->count(),
            'new_clients' => Client::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
        ];
    }

    /**
     * Get employees data.
     */
    private function getEmployeesData($dateFrom, $dateTo)
    {
        return [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('is_active', true)->count(),
            'average_sales_per_employee' => $this->calculateAverageSalesPerEmployee($dateFrom, $dateTo),
        ];
    }

    /**
     * Get projects data.
     */
    private function getProjectsData()
    {
        return [
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'completed_projects' => Project::where('status', 'completed')->count(),
        ];
    }

    /**
     * Get performance data.
     */
    private function getPerformanceData($dateFrom, $dateTo)
    {
        return [
            'conversion_rate' => $this->calculateConversionRate($dateFrom, $dateTo),
            'customer_retention_rate' => $this->calculateCustomerRetentionRate($dateFrom, $dateTo),
            'inventory_turnover' => $this->calculateInventoryTurnover($dateFrom, $dateTo),
        ];
    }
}