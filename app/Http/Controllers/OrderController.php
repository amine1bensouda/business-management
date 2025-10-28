<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use App\Models\Quote;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_orders')->only(['index', 'show']);
        $this->middleware('permission:create_orders')->only(['create', 'store']);
        $this->middleware('permission:edit_orders')->only(['edit', 'update']);
        $this->middleware('permission:delete_orders')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::with(['client', 'items']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('client', function($clientQuery) use ($search) {
                      $clientQuery->where('name', 'like', "%{$search}%")
                                  ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrage par client
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        // Filtrage par date
        if ($request->filled('date_from')) {
            $query->where('order_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('order_date', '<=', $request->date_to);
        }

        // Filtrage par montant
        if ($request->filled('amount_from')) {
            $query->where('total', '>=', $request->amount_from);
        }
        if ($request->filled('amount_to')) {
            $query->where('total', '<=', $request->amount_to);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $orders = $query->paginate(15)->withQueryString();

        // Statistiques
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'in_progress' => Order::where('status', 'in_progress')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'total_amount' => Order::sum('total'),
            'pending_amount' => Order::where('status', 'pending')->sum('total'),
            'in_progress_amount' => Order::where('status', 'in_progress')->sum('total'),
        ];

        // Données pour les filtres
        $clients = Client::orderBy('name')->get();
        $statuses = ['pending', 'in_progress', 'completed', 'cancelled'];

        return view('orders.index', compact('orders', 'stats', 'clients', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $quote = null;
        
        // Si création depuis un devis
        if ($request->has('quote_id')) {
            $quote = Quote::with(['client', 'items.product'])->find($request->quote_id);
        }
        
        return view('orders.create', compact('clients', 'products', 'quote'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        DB::beginTransaction();
        
        try {
            // Générer le numéro de commande
            $orderNumber = $this->generateOrderNumber();
            
            // Créer la commande
            $order = Order::create([
                'order_number' => $orderNumber,
                'client_id' => $request->client_id,
                'quote_id' => $request->quote_id,
                'order_date' => $request->order_date ?? now(),
                'delivery_date' => $request->delivery_date ?? now()->addDays(7),
                'status' => 'pending',
                'notes' => $request->notes,
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->billing_address,
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
            ]);

            // Ajouter les articles
            $subtotal = 0;
            $vatAmount = 0;
            
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    if (!empty($item['product_id']) && !empty($item['quantity'])) {
                        $product = Product::find($item['product_id']);
                        $unitPrice = $item['unit_price'] ?? $product->price;
                        $totalPrice = $unitPrice * $item['quantity'];
                        
                        $order->items()->create([
                            'product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                            'unit_price' => $unitPrice,
                            'total_price' => $totalPrice,
                            'description' => $item['description'] ?? $product->name,
                        ]);
                        
                        $subtotal += $totalPrice;
                    }
                }
            }

            // Calculer la TVA et le total
            $vatRate = $request->vat_rate ?? 20;
            $vatAmount = ($subtotal * $vatRate) / 100;
            $total = $subtotal + $vatAmount;

            // Mettre à jour les totaux
            $order->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);

            // Si créé depuis un devis, marquer le devis comme converti
            if ($request->quote_id) {
                $quote = Quote::find($request->quote_id);
                if ($quote) {
                    $quote->update(['status' => 'converted']);
                }
            }

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Commande créée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la commande : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['client', 'quote', 'items.product', 'deliveries', 'invoices']);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $order->load(['items.product']);
        
        return view('orders.edit', compact('order', 'clients', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        DB::beginTransaction();
        
        try {
            // Mettre à jour les informations de base
            $order->update([
                'client_id' => $request->client_id,
                'order_date' => $request->order_date,
                'delivery_date' => $request->delivery_date,
                'status' => $request->status,
                'notes' => $request->notes,
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->billing_address,
            ]);

            // Supprimer les anciens articles
            $order->items()->delete();

            // Ajouter les nouveaux articles
            $subtotal = 0;
            $vatAmount = 0;
            
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    if (!empty($item['product_id']) && !empty($item['quantity'])) {
                        $product = Product::find($item['product_id']);
                        $unitPrice = $item['unit_price'] ?? $product->price;
                        $totalPrice = $unitPrice * $item['quantity'];
                        
                        $order->items()->create([
                            'product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                            'unit_price' => $unitPrice,
                            'total_price' => $totalPrice,
                            'description' => $item['description'] ?? $product->name,
                        ]);
                        
                        $subtotal += $totalPrice;
                    }
                }
            }

            // Calculer la TVA et le total
            $vatRate = $request->vat_rate ?? 20;
            $vatAmount = ($subtotal * $vatRate) / 100;
            $total = $subtotal + $vatAmount;

            // Mettre à jour les totaux
            $order->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Commande modifiée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification de la commande : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // Vérifier si la commande peut être supprimée
        if ($order->status === 'completed' && $order->deliveries()->exists()) {
            return redirect()->route('orders.index')
                ->with('error', 'Impossible de supprimer cette commande car elle a été livrée.');
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Commande supprimée avec succès.');
    }

    /**
     * Change order status
     */
    public function changeStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        $statusLabels = [
            'pending' => 'En attente',
            'in_progress' => 'En cours',
            'completed' => 'Terminée',
            'cancelled' => 'Annulée'
        ];

        return redirect()->back()
            ->with('success', "Statut de la commande changé en : {$statusLabels[$request->status]}");
    }

    /**
     * Mark order as completed
     */
    public function markAsCompleted(Order $order)
    {
        $order->update(['status' => 'completed']);

        return redirect()->back()
            ->with('success', 'Commande marquée comme terminée.');
    }

    /**
     * Generate order number
     */
    private function generateOrderNumber()
    {
        $year = now()->year;
        $month = now()->format('m');
        
        $lastOrder = Order::whereYear('created_at', $year)
                         ->whereMonth('created_at', $month)
                         ->orderBy('order_number', 'desc')
                         ->first();
        
        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return "CMD-{$year}{$month}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Bulk actions on orders
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:change_status,mark_completed,delete,export',
            'order_ids' => 'required|array|min:1',
            'order_ids.*' => 'exists:orders,id',
        ]);

        $orderIds = $request->order_ids;
        $action = $request->action;

        DB::beginTransaction();
        
        try {
            switch ($action) {
                case 'change_status':
                    $request->validate([
                        'new_status' => 'required|in:pending,in_progress,completed,cancelled'
                    ]);
                    
                    Order::whereIn('id', $orderIds)->update([
                        'status' => $request->new_status,
                        'updated_at' => now()
                    ]);
                    
                    $message = "Statut modifié pour " . count($orderIds) . " commandes.";
                    break;
                    
                case 'mark_completed':
                    Order::whereIn('id', $orderIds)->update([
                        'status' => 'completed',
                        'updated_at' => now()
                    ]);
                    
                    $message = count($orderIds) . " commandes marquées comme terminées.";
                    break;
                    
                case 'delete':
                    Order::whereIn('id', $orderIds)->delete();
                    $message = count($orderIds) . " commandes supprimées.";
                    break;
                    
                case 'export':
                    // Rediriger vers l'export avec les IDs sélectionnés
                    return redirect()->route('exports.orders.excel', ['ids' => implode(',', $orderIds)]);
            }

            DB::commit();
            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erreur lors de l\'exécution de l\'action : ' . $e->getMessage());
        }
    }

    /**
     * Import orders from Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240', // 10MB max
        ]);

        try {
            // Logique d'import à implémenter selon vos besoins
            // Pour l'instant, on simule un import réussi
            
            return redirect()->back()->with('success', 'Import en cours... Cette fonctionnalité sera bientôt disponible.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
        }
    }
}
