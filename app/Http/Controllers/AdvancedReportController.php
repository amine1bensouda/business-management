<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Quote;
use App\Models\Order;
use App\Models\Product;
use App\Models\Client;
use Carbon\Carbon;

class AdvancedReportController extends Controller
{
    /**
     * Rapport de rentabilité par produit
     */
    public function productProfitability(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());
        
        $products = Product::with(['invoiceItems', 'orderItems'])
            ->whereHas('invoiceItems', function($query) use ($startDate, $endDate) {
                $query->whereHas('invoice', function($q) use ($startDate, $endDate) {
                    $q->whereBetween('invoice_date', [$startDate, $endDate]);
                });
            })
            ->get()
            ->map(function($product) use ($startDate, $endDate) {
                $revenue = $product->invoiceItems()
                    ->whereHas('invoice', function($q) use ($startDate, $endDate) {
                        $q->whereBetween('invoice_date', [$startDate, $endDate]);
                    })
                    ->sum(\DB::raw('quantity * unit_price'));
                
                $cost = $product->cost_price * $product->invoiceItems()
                    ->whereHas('invoice', function($q) use ($startDate, $endDate) {
                        $q->whereBetween('invoice_date', [$startDate, $endDate]);
                    })
                    ->sum('quantity');
                
                return [
                    'product' => $product,
                    'revenue' => $revenue,
                    'cost' => $cost,
                    'profit' => $revenue - $cost,
                    'margin' => $revenue > 0 ? (($revenue - $cost) / $revenue) * 100 : 0
                ];
            })
            ->sortByDesc('profit');
        
        return view('reports.product-profitability', compact('products', 'startDate', 'endDate'));
    }
    
    /**
     * Analyse des clients
     */
    public function clientAnalysis(Request $request)
    {
        $clients = Client::with(['invoices', 'orders'])
            ->get()
            ->map(function($client) {
                $totalSpent = $client->invoices()->where('status', 'paid')->sum('total');
                $orderCount = $client->orders()->count();
                $avgOrderValue = $orderCount > 0 ? $totalSpent / $orderCount : 0;
                $lastOrder = $client->orders()->latest()->first();
                
                return [
                    'client' => $client,
                    'total_spent' => $totalSpent,
                    'order_count' => $orderCount,
                    'avg_order_value' => $avgOrderValue,
                    'last_order' => $lastOrder,
                    'days_since_last_order' => $lastOrder ? $lastOrder->created_at->diffInDays(now()) : null
                ];
            })
            ->sortByDesc('total_spent');
        
        return view('reports.client-analysis', compact('clients'));
    }
    
    /**
     * Rapport de performance des ventes
     */
    public function salesPerformance(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());
        
        $salesData = [];
        $current = Carbon::parse($startDate);
        
        while ($current->lte($endDate)) {
            $periodStart = $current->copy();
            $periodEnd = $period === 'month' ? $current->copy()->endOfMonth() : $current->copy()->endOfWeek();
            
            $revenue = Invoice::where('status', 'paid')
                ->whereBetween('invoice_date', [$periodStart, $periodEnd])
                ->sum('total');
            
            $salesData[] = [
                'period' => $periodStart->format($period === 'month' ? 'M Y' : 'd/m'),
                'revenue' => $revenue,
                'orders' => Order::whereBetween('created_at', [$periodStart, $periodEnd])->count(),
                'quotes' => Quote::whereBetween('created_at', [$periodStart, $periodEnd])->count()
            ];
            
            $current->add($period === 'month' ? 1 : 7, 'day');
        }
        
        return view('reports.sales-performance', compact('salesData', 'period', 'startDate', 'endDate'));
    }
}



