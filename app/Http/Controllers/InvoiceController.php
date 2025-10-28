<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Client;
use App\Models\Product;
use App\Models\Quote;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_invoices')->only(['index', 'show']);
        $this->middleware('permission:create_invoices')->only(['create', 'store']);
        $this->middleware('permission:edit_invoices')->only(['edit', 'update']);
        $this->middleware('permission:delete_invoices')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['client', 'items']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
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
            $query->where('invoice_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('invoice_date', '<=', $request->date_to);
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

        $invoices = $query->paginate(15)->withQueryString();

        // Statistiques
        $stats = [
            'total' => Invoice::count(),
            'draft' => Invoice::where('status', 'draft')->count(),
            'sent' => Invoice::where('status', 'sent')->count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'overdue' => Invoice::overdue()->count(),
            'total_amount' => Invoice::sum('total'),
            'paid_amount' => Invoice::sum('paid_amount'),
            'pending_amount' => Invoice::where('status', '!=', 'paid')->sum('total'),
        ];

        // Données pour les filtres
        $clients = Client::orderBy('name')->get();
        $statuses = ['draft', 'sent', 'paid', 'overdue'];

        return view('invoices.index', compact('invoices', 'stats', 'clients', 'statuses'));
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
        
        return view('invoices.create', compact('clients', 'products', 'quote'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInvoiceRequest $request)
    {
        DB::beginTransaction();
        
        try {
            // Générer le numéro de facture
            $invoiceNumber = $this->generateInvoiceNumber();
            
            // Créer la facture
            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'client_id' => $request->client_id,
                'quote_id' => $request->quote_id,
                'invoice_date' => $request->invoice_date ?? now(),
                'due_date' => $request->due_date ?? now()->addDays(30),
                'status' => 'draft',
                'notes' => $request->notes,
                'terms' => $request->terms,
                'subtotal' => 0,
                'vat_amount' => 0,
                'total' => 0,
                'paid_amount' => 0,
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
                        
                        $invoice->items()->create([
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
            $invoice->update([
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

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Facture créée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la facture : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'quote', 'items.product', 'payments']);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $invoice->load(['items.product']);
        
        return view('invoices.edit', compact('invoice', 'clients', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        DB::beginTransaction();
        
        try {
            // Mettre à jour les informations de base
            $invoice->update([
                'client_id' => $request->client_id,
                'invoice_date' => $request->invoice_date,
                'due_date' => $request->due_date,
                'status' => $request->status,
                'notes' => $request->notes,
                'terms' => $request->terms,
            ]);

            // Supprimer les anciens articles
            $invoice->items()->delete();

            // Ajouter les nouveaux articles
            $subtotal = 0;
            $vatAmount = 0;
            
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    if (!empty($item['product_id']) && !empty($item['quantity'])) {
                        $product = Product::find($item['product_id']);
                        $unitPrice = $item['unit_price'] ?? $product->price;
                        $totalPrice = $unitPrice * $item['quantity'];
                        
                        $invoice->items()->create([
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
            $invoice->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);

            DB::commit();

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Facture modifiée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification de la facture : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        // Vérifier si la facture peut être supprimée
        if ($invoice->status === 'paid' && $invoice->payments()->exists()) {
            return redirect()->route('invoices.index')
                ->with('error', 'Impossible de supprimer cette facture car elle a été payée.');
        }

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Facture supprimée avec succès.');
    }

    /**
     * Change invoice status
     */
    public function changeStatus(Request $request, Invoice $invoice)
    {
        $request->validate([
            'status' => 'required|in:draft,sent,paid,overdue'
        ]);

        $invoice->update(['status' => $request->status]);

        $statusLabels = [
            'draft' => 'Brouillon',
            'sent' => 'Envoyée',
            'paid' => 'Payée',
            'overdue' => 'En retard'
        ];

        return redirect()->back()
            ->with('success', "Statut de la facture changé en : {$statusLabels[$request->status]}");
    }

    /**
     * Mark invoice as paid
     */
    public function markAsPaid(Invoice $invoice)
    {
        $invoice->update([
            'status' => 'paid',
            'paid_amount' => $invoice->total,
        ]);

        return redirect()->back()
            ->with('success', 'Facture marquée comme payée.');
    }

    /**
     * Generate invoice number
     */
    private function generateInvoiceNumber()
    {
        $year = now()->year;
        $month = now()->format('m');
        
        $lastInvoice = Invoice::whereYear('created_at', $year)
                             ->whereMonth('created_at', $month)
                             ->orderBy('invoice_number', 'desc')
                             ->first();
        
        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return "FAC-{$year}{$month}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Bulk actions on invoices
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:change_status,mark_paid,delete,export',
            'invoice_ids' => 'required|array|min:1',
            'invoice_ids.*' => 'exists:invoices,id',
        ]);

        $invoiceIds = $request->invoice_ids;
        $action = $request->action;

        DB::beginTransaction();
        
        try {
            switch ($action) {
                case 'change_status':
                    $request->validate([
                        'new_status' => 'required|in:draft,sent,paid,overdue'
                    ]);
                    
                    Invoice::whereIn('id', $invoiceIds)->update([
                        'status' => $request->new_status,
                        'updated_at' => now()
                    ]);
                    
                    $message = "Statut modifié pour " . count($invoiceIds) . " factures.";
                    break;
                    
                case 'mark_paid':
                    Invoice::whereIn('id', $invoiceIds)->update([
                        'status' => 'paid',
                        'paid_amount' => DB::raw('total'),
                        'updated_at' => now()
                    ]);
                    
                    $message = count($invoiceIds) . " factures marquées comme payées.";
                    break;
                    
                case 'delete':
                    Invoice::whereIn('id', $invoiceIds)->delete();
                    $message = count($invoiceIds) . " factures supprimées.";
                    break;
                    
                case 'export':
                    // Rediriger vers l'export avec les IDs sélectionnés
                    return redirect()->route('exports.invoices.excel', ['ids' => implode(',', $invoiceIds)]);
            }

            DB::commit();
            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erreur lors de l\'exécution de l\'action : ' . $e->getMessage());
        }
    }

    /**
     * Import invoices from Excel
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
