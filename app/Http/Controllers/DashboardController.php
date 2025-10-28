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

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_clients' => Client::count(),
            'total_products' => Product::count(),
            'total_quotes' => Quote::count(),
            'total_invoices' => Invoice::count(),
            'total_orders' => Order::count(),
            'total_deliveries' => Delivery::count(),
            'total_employees' => Employee::count(),
        ];

        // Statistiques financières
        $financial_stats = [
            'total_revenue' => Invoice::where('status', 'paid')->sum('total'),
            'pending_payments' => Invoice::where('status', 'sent')->sum('total'),
            'overdue_invoices' => Invoice::overdue()->sum('total'),
        ];

        // Produits en rupture de stock
        $low_stock_products = Product::lowStock()->get();

        // Devis récents
        $recent_quotes = Quote::with('client')->latest()->take(5)->get();

        // Factures récentes
        $recent_invoices = Invoice::with('client')->latest()->take(5)->get();

        // Commandes en cours
        $pending_orders = Order::with('client')->where('status', 'pending')->get();

        return view('dashboard', compact(
            'stats', 
            'financial_stats', 
            'low_stock_products',
            'recent_quotes',
            'recent_invoices',
            'pending_orders'
        ));
    }
}
