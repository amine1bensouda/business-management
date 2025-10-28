<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Product;
use App\Http\Requests\StoreDeliveryRequest;
use App\Http\Requests\UpdateDeliveryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DeliveryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_deliveries')->only(['index', 'show']);
        $this->middleware('permission:create_deliveries')->only(['create', 'store']);
        $this->middleware('permission:edit_deliveries')->only(['edit', 'update']);
        $this->middleware('permission:delete_deliveries')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Delivery::with(['order', 'client', 'employee', 'items']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('delivery_number', 'like', "%{$search}%")
                  ->orWhere('tracking_number', 'like', "%{$search}%")
                  ->orWhereHas('client', function($clientQuery) use ($search) {
                      $clientQuery->where('name', 'like', "%{$search}%")
                                  ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('order', function($orderQuery) use ($search) {
                      $orderQuery->where('order_number', 'like', "%{$search}%");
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

        // Filtrage par employé
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filtrage par date
        if ($request->filled('date_from')) {
            $query->where('delivery_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('delivery_date', '<=', $request->date_to);
        }

        // Filtrage par transporteur
        if ($request->filled('carrier')) {
            $query->where('carrier', 'like', "%{$request->carrier}%");
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $deliveries = $query->paginate(15)->withQueryString();

        // Statistiques
        $stats = [
            'total' => Delivery::count(),
            'pending' => Delivery::where('status', 'pending')->count(),
            'in_transit' => Delivery::where('status', 'in_transit')->count(),
            'delivered' => Delivery::where('status', 'delivered')->count(),
            'failed' => Delivery::where('status', 'failed')->count(),
            'today' => Delivery::whereDate('delivery_date', today())->count(),
            'overdue' => Delivery::where('delivery_date', '<', now())->where('status', '!=', 'delivered')->count(),
        ];

        // Données pour les filtres
        $clients = Client::orderBy('name')->get();
        $employees = Employee::orderBy('first_name')->get();
        $statuses = ['pending', 'in_transit', 'delivered', 'failed'];
        $carriers = Delivery::select('carrier')->whereNotNull('carrier')->distinct()->pluck('carrier');

        return view('deliveries.index', compact('deliveries', 'stats', 'clients', 'employees', 'statuses', 'carriers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $orders = Order::where('status', 'in_progress')->orWhere('status', 'confirmed')->with('client')->get();
        $clients = Client::orderBy('name')->get();
        $employees = Employee::orderBy('first_name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $order = null;
        
        // Si création depuis une commande
        if ($request->has('order_id')) {
            $order = Order::with(['client', 'items.product'])->find($request->order_id);
        }
        
        return view('deliveries.create', compact('orders', 'clients', 'employees', 'products', 'order'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDeliveryRequest $request)
    {
        DB::beginTransaction();
        
        try {
            // Générer le numéro de livraison
            $deliveryNumber = $this->generateDeliveryNumber();
            
            // Créer la livraison
            $deliveryData = [
                'delivery_number' => $deliveryNumber,
                'client_id' => $request->client_id,
                'employee_id' => $request->employee_id,
                'delivery_date' => $request->delivery_date ?? now(),
                'status' => 'pending',
                'tracking_number' => $request->tracking_number,
                'carrier' => $request->carrier,
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
            ];
            
            // S'assurer qu'un order_id est fourni
            if (!$request->filled('order_id')) {
                // Créer une commande par défaut si aucune n'est fournie
                $order = Order::create([
                    'order_number' => $this->generateOrderNumber(),
                    'client_id' => $request->client_id,
                    'order_date' => now(),
                    'status' => 'confirmed',
                    'subtotal' => 0,
                    'vat_amount' => 0,
                    'total' => 0,
                    'notes' => 'Commande créée automatiquement pour la livraison',
                ]);
                $deliveryData['order_id'] = $order->id;
            } else {
                $deliveryData['order_id'] = $request->order_id;
            }
            
            $delivery = Delivery::create($deliveryData);

            // Ajouter les articles
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    if (!empty($item['product_id']) && !empty($item['quantity'])) {
                        $product = Product::find($item['product_id']);
                        $unitPrice = $item['unit_price'] ?? $product->price;
                        $totalPrice = $unitPrice * $item['quantity'];
                        
                        $delivery->items()->create([
                            'product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                            'unit_price' => $unitPrice,
                            'total_price' => $totalPrice,
                            'description' => $item['description'] ?? $product->name,
                        ]);
                    }
                }
            }

            // Si créé depuis une commande, mettre à jour le statut de la commande
            if ($request->order_id) {
                $order = Order::find($request->order_id);
                if ($order) {
                    $order->update(['status' => 'in_progress']);
                }
            }

            DB::commit();

            return redirect()->route('deliveries.show', $delivery)
                ->with('success', 'Livraison créée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la livraison : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Delivery $delivery)
    {
        $delivery->load(['order', 'client', 'employee', 'items.product']);
        return view('deliveries.show', compact('delivery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Delivery $delivery)
    {
        $orders = Order::where('status', 'in_progress')->orWhere('status', 'confirmed')->with('client')->get();
        $clients = Client::orderBy('name')->get();
        $employees = Employee::orderBy('first_name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $delivery->load(['items.product']);
        
        return view('deliveries.edit', compact('delivery', 'orders', 'clients', 'employees', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDeliveryRequest $request, Delivery $delivery)
    {
        DB::beginTransaction();
        
        try {
            // Mettre à jour les informations de base
            $delivery->update([
                'order_id' => $request->order_id,
                'client_id' => $request->client_id,
                'employee_id' => $request->employee_id,
                'delivery_date' => $request->delivery_date,
                'status' => $request->status,
                'tracking_number' => $request->tracking_number,
                'carrier' => $request->carrier,
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
            ]);

            // Supprimer les anciens articles
            $delivery->items()->delete();

            // Ajouter les nouveaux articles
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    if (!empty($item['product_id']) && !empty($item['quantity'])) {
                        $product = Product::find($item['product_id']);
                        $unitPrice = $item['unit_price'] ?? $product->price;
                        $totalPrice = $unitPrice * $item['quantity'];
                        
                        $delivery->items()->create([
                            'product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                            'unit_price' => $unitPrice,
                            'total_price' => $totalPrice,
                            'description' => $item['description'] ?? $product->name,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('deliveries.show', $delivery)
                ->with('success', 'Livraison modifiée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification de la livraison : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Delivery $delivery)
    {
        // Vérifier si la livraison peut être supprimée
        if ($delivery->status === 'delivered') {
            return redirect()->route('deliveries.index')
                ->with('error', 'Impossible de supprimer cette livraison car elle a été livrée.');
        }

        $delivery->delete();

        return redirect()->route('deliveries.index')
            ->with('success', 'Livraison supprimée avec succès.');
    }

    /**
     * Change delivery status
     */
    public function changeStatus(Request $request, Delivery $delivery)
    {
        $request->validate([
            'status' => 'required|in:pending,in_transit,delivered,failed'
        ]);

        $delivery->update(['status' => $request->status]);

        $statusLabels = [
            'pending' => 'En attente',
            'in_transit' => 'En transit',
            'delivered' => 'Livrée',
            'failed' => 'Échouée'
        ];

        return redirect()->back()
            ->with('success', "Statut de la livraison changé en : {$statusLabels[$request->status]}");
    }

    /**
     * Mark delivery as delivered
     */
    public function markAsDelivered(Delivery $delivery)
    {
        $delivery->update([
            'status' => 'delivered',
            'delivery_date' => now(),
        ]);

        // Mettre à jour le statut de la commande associée
        if ($delivery->order) {
            $delivery->order->update(['status' => 'completed']);
        }

        return redirect()->back()
            ->with('success', 'Livraison marquée comme livrée.');
    }

    /**
     * Generate delivery number
     */
    private function generateDeliveryNumber()
    {
        $year = now()->year;
        $month = now()->format('m');
        
        $lastDelivery = Delivery::whereYear('created_at', $year)
                               ->whereMonth('created_at', $month)
                               ->orderBy('delivery_number', 'desc')
                               ->first();
        
        if ($lastDelivery) {
            $lastNumber = (int) substr($lastDelivery->delivery_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return "LIV-{$year}{$month}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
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
     * Bulk actions on deliveries
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:change_status,mark_delivered,delete,export',
            'delivery_ids' => 'required|array|min:1',
            'delivery_ids.*' => 'exists:deliveries,id',
        ]);

        $deliveryIds = $request->delivery_ids;
        $action = $request->action;

        DB::beginTransaction();
        
        try {
            switch ($action) {
                case 'change_status':
                    $request->validate([
                        'new_status' => 'required|in:pending,in_transit,out_for_delivery,delivered,failed'
                    ]);
                    
                    Delivery::whereIn('id', $deliveryIds)->update([
                        'status' => $request->new_status,
                        'updated_at' => now()
                    ]);
                    
                    $message = "Statut modifié pour " . count($deliveryIds) . " livraisons.";
                    break;
                    
                case 'mark_delivered':
                    Delivery::whereIn('id', $deliveryIds)->update([
                        'status' => 'delivered',
                        'delivery_date' => now(),
                        'updated_at' => now()
                    ]);
                    
                    // Mettre à jour les commandes associées
                    $deliveries = Delivery::whereIn('id', $deliveryIds)->with('order')->get();
                    foreach ($deliveries as $delivery) {
                        if ($delivery->order) {
                            $delivery->order->update(['status' => 'completed']);
                        }
                    }
                    
                    $message = count($deliveryIds) . " livraisons marquées comme livrées.";
                    break;
                    
                case 'delete':
                    Delivery::whereIn('id', $deliveryIds)->delete();
                    $message = count($deliveryIds) . " livraisons supprimées.";
                    break;
                    
                case 'export':
                    // Rediriger vers l'export avec les IDs sélectionnés
                    return redirect()->route('exports.deliveries.excel', ['ids' => implode(',', $deliveryIds)]);
            }

            DB::commit();
            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erreur lors de l\'exécution de l\'action : ' . $e->getMessage());
        }
    }

    /**
     * Import deliveries from Excel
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
