<?php

namespace App\Services;

use App\Models\User;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\Order;
use App\Notifications\SystemNotification;
use Carbon\Carbon;

class NotificationService
{
    public function checkLowStock()
    {
        $lowStockProducts = Product::where('stock', '<', 10)->get();
        
        if ($lowStockProducts->count() > 0) {
            $adminUsers = User::whereHas('roles', function($query) {
                $query->where('name', 'admin');
            })->get();

            foreach ($adminUsers as $user) {
                $user->notify(new SystemNotification(
                    'warning',
                    'Stock Faible',
                    "{$lowStockProducts->count()} produit(s) en rupture de stock",
                    ['products' => $lowStockProducts->pluck('name')->toArray()]
                ));
            }
        }
    }

    public function checkOverdueInvoices()
    {
        $overdueInvoices = Invoice::overdue()->get();
        
        if ($overdueInvoices->count() > 0) {
            $adminUsers = User::whereHas('roles', function($query) {
                $query->where('name', 'admin');
            })->get();

            foreach ($adminUsers as $user) {
                $user->notify(new SystemNotification(
                    'danger',
                    'Factures en Retard',
                    "{$overdueInvoices->count()} facture(s) en retard de paiement",
                    ['invoices' => $overdueInvoices->pluck('number')->toArray()]
                ));
            }
        }
    }

    public function checkPendingOrders()
    {
        $pendingOrders = Order::where('status', 'pending')
            ->where('created_at', '<', Carbon::now()->subHours(24))
            ->get();
        
        if ($pendingOrders->count() > 0) {
            $adminUsers = User::whereHas('roles', function($query) {
                $query->where('name', 'admin');
            })->get();

            foreach ($adminUsers as $user) {
                $user->notify(new SystemNotification(
                    'info',
                    'Commandes en Attente',
                    "{$pendingOrders->count()} commande(s) en attente depuis plus de 24h",
                    ['orders' => $pendingOrders->pluck('number')->toArray()]
                ));
            }
        }
    }

    public function sendDailyReport()
    {
        $adminUsers = User::whereHas('roles', function($query) {
            $query->where('name', 'admin');
        })->get();

        $todayStats = [
            'new_clients' => \App\Models\Client::whereDate('created_at', Carbon::today())->count(),
            'new_orders' => \App\Models\Order::whereDate('created_at', Carbon::today())->count(),
            'new_invoices' => \App\Models\Invoice::whereDate('created_at', Carbon::today())->count(),
            'revenue_today' => \App\Models\Invoice::where('status', 'paid')
                ->whereDate('created_at', Carbon::today())
                ->sum('total'),
        ];

        foreach ($adminUsers as $user) {
            $user->notify(new SystemNotification(
                'info',
                'Rapport Quotidien',
                "Résumé de la journée : {$todayStats['new_clients']} nouveaux clients, {$todayStats['new_orders']} commandes, " . number_format($todayStats['revenue_today'], 2) . "€ de CA",
                $todayStats
            ));
        }
    }

    public function sendAllNotifications()
    {
        $this->checkLowStock();
        $this->checkOverdueInvoices();
        $this->checkPendingOrders();
        $this->sendDailyReport();
    }
}


