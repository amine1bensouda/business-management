<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Quote;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class AdvancedSearchController extends Controller
{
    /**
     * Recherche globale avancée
     */
    public function globalSearch(Request $request)
    {
        $query = $request->get('q', '');
        $type = $request->get('type', 'all');
        
        if (empty($query)) {
            return response()->json(['results' => []]);
        }
        
        $results = [];
        
        if ($type === 'all' || $type === 'products') {
            $results['products'] = $this->searchProducts($query);
        }
        
        if ($type === 'all' || $type === 'clients') {
            $results['clients'] = $this->searchClients($query);
        }
        
        if ($type === 'all' || $type === 'invoices') {
            $results['invoices'] = $this->searchInvoices($query);
        }
        
        if ($type === 'all' || $type === 'quotes') {
            $results['quotes'] = $this->searchQuotes($query);
        }
        
        if ($type === 'all' || $type === 'orders') {
            $results['orders'] = $this->searchOrders($query);
        }
        
        return response()->json($results);
    }
    
    private function searchProducts($query)
    {
        return Product::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('sku', 'like', "%{$query}%")
            ->orWhere('barcode', 'like', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'price' => money($product->price),
                    'stock' => $product->stock_quantity,
                    'url' => route('products.show', $product)
                ];
            });
    }
    
    private function searchClients($query)
    {
        return Client::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(function($client) {
                return [
                    'id' => $client->id,
                    'name' => $client->name,
                    'email' => $client->email,
                    'phone' => $client->phone,
                    'url' => route('clients.show', $client)
                ];
            });
    }
    
    private function searchInvoices($query)
    {
        return Invoice::where('invoice_number', 'like', "%{$query}%")
            ->orWhereHas('client', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(function($invoice) {
                return [
                    'id' => $invoice->id,
                    'number' => $invoice->invoice_number,
                    'client' => $invoice->client->name,
                    'total' => money($invoice->total),
                    'status' => $invoice->status,
                    'url' => route('invoices.show', $invoice)
                ];
            });
    }
    
    private function searchQuotes($query)
    {
        return Quote::where('quote_number', 'like', "%{$query}%")
            ->orWhereHas('client', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(function($quote) {
                return [
                    'id' => $quote->id,
                    'number' => $quote->quote_number,
                    'client' => $quote->client->name,
                    'total' => money($quote->total),
                    'status' => $quote->status,
                    'url' => route('quotes.show', $quote)
                ];
            });
    }
    
    private function searchOrders($query)
    {
        return Order::where('order_number', 'like', "%{$query}%")
            ->orWhereHas('client', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(function($order) {
                return [
                    'id' => $order->id,
                    'number' => $order->order_number,
                    'client' => $order->client->name,
                    'total' => money($order->total),
                    'status' => $order->status,
                    'url' => route('orders.show', $order)
                ];
            });
    }
}



