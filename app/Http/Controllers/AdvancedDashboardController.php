<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Product;
use App\Models\Quote;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\Employee;
use App\Models\Payment;
use Carbon\Carbon;

class AdvancedDashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $this->getStartDate($period);
        $endDate = Carbon::now();

        // Statistiques principales
        $stats = [
            'total_clients' => Client::count(),
            'total_products' => Product::count(),
            'total_quotes' => Quote::count(),
            'total_invoices' => Invoice::count(),
            'total_orders' => Order::count(),
            'total_deliveries' => Delivery::count(),
            'total_employees' => Employee::count(),
            'new_clients_this_month' => Client::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'conversion_rate' => $this->calculateConversionRate(),
        ];

        // Statistiques financières
        $financial_stats = [
            'total_revenue' => Invoice::where('status', 'paid')->sum('total'),
            'pending_payments' => Invoice::where('status', 'sent')->sum('total'),
            'overdue_invoices' => Invoice::overdue()->sum('total'),
            'monthly_revenue' => Invoice::where('status', 'paid')
                ->where('created_at', '>=', $startDate)
                ->sum('total'),
        ];

        // Données pour les graphiques
        $chart_data = $this->getChartData($period);
        $pie_data = $this->getPieChartData();

        // Top clients
        $top_clients = Client::withCount(['orders', 'invoices'])
            ->withSum('invoices', 'total')
            ->orderBy('invoices_sum_total', 'desc')
            ->take(5)
            ->get()
            ->map(function ($client) {
                return (object) [
                    'name' => $client->name,
                    'email' => $client->email,
                    'total_revenue' => $client->invoices_sum_total ?? 0,
                    'orders_count' => $client->orders_count ?? 0,
                ];
            });

        // Top produits
        $top_products = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($product) {
                return (object) [
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'sales_count' => $product->order_items_count ?? 0,
                    'stock' => $product->stock,
                    'image_url' => $product->image_url,
                ];
            });

        // Produits en rupture de stock
        $low_stock_products = Product::where('stock', '<', 10)->get();

        // Factures en retard
        $overdue_invoices = Invoice::overdue()->get();

        // Commandes en attente
        $pending_orders = Order::where('status', 'pending')->get();

        return view('dashboard.advanced', compact(
            'stats',
            'financial_stats',
            'chart_data',
            'pie_data',
            'top_clients',
            'top_products',
            'low_stock_products',
            'overdue_invoices',
            'pending_orders'
        ));
    }

    private function getStartDate($period)
    {
        switch ($period) {
            case 'today':
                return Carbon::today();
            case 'week':
                return Carbon::now()->startOfWeek();
            case 'month':
                return Carbon::now()->startOfMonth();
            case 'year':
                return Carbon::now()->startOfYear();
            default:
                return Carbon::now()->startOfMonth();
        }
    }

    private function calculateConversionRate()
    {
        $totalQuotes = Quote::count();
        $convertedQuotes = Quote::where('status', 'accepted')->count();
        
        if ($totalQuotes == 0) return 0;
        
        return round(($convertedQuotes / $totalQuotes) * 100, 1);
    }

    private function getChartData($period)
    {
        $startDate = $this->getStartDate($period);
        $endDate = Carbon::now();
        
        $labels = [];
        $sales = [];
        
        if ($period === 'year') {
            // Données mensuelles pour l'année
            for ($i = 0; $i < 12; $i++) {
                $date = $startDate->copy()->addMonths($i);
                $labels[] = $date->format('M Y');
                $sales[] = Invoice::where('status', 'paid')
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->sum('total');
            }
        } else {
            // Données quotidiennes pour le mois
            $current = $startDate->copy();
            while ($current->lte($endDate)) {
                $labels[] = $current->format('d/m');
                $sales[] = Invoice::where('status', 'paid')
                    ->whereDate('created_at', $current)
                    ->sum('total');
                $current->addDay();
            }
        }
        
        return [
            'labels' => $labels,
            'sales' => $sales,
        ];
    }

    private function getPieChartData()
    {
        // Simulation des données - à adapter selon vos besoins
        return [60, 30, 10]; // Produits, Services, Autres
    }

    public function exportPdf()
    {
        // Logique d'export PDF du tableau de bord
        return response()->download('dashboard-report.pdf');
    }

    public function exportExcel()
    {
        // Logique d'export Excel du tableau de bord
        return response()->download('dashboard-data.xlsx');
    }
}


