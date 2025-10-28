<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Client;
use App\Models\Product;
use App\Http\Requests\StoreQuoteRequest;
use App\Http\Requests\UpdateQuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission.soft:view_quotes')->only(['index', 'show']);
        $this->middleware('permission.soft:create_quotes')->only(['create', 'store']);
        $this->middleware('permission.soft:edit_quotes')->only(['edit', 'update']);
        $this->middleware('permission.soft:delete_quotes')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Quote::with(['client', 'items']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('quote_number', 'like', "%{$search}%")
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
            $query->where('quote_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('quote_date', '<=', $request->date_to);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $quotes = $query->paginate(15)->withQueryString();

        // Statistiques
        $stats = [
            'total' => Quote::count(),
            'draft' => Quote::where('status', 'draft')->count(),
            'sent' => Quote::where('status', 'sent')->count(),
            'accepted' => Quote::where('status', 'accepted')->count(),
            'rejected' => Quote::where('status', 'rejected')->count(),
            'expired' => Quote::expired()->count(),
        ];

        // Données pour les filtres
        $clients = Client::orderBy('name')->get();
        $statuses = ['draft', 'sent', 'accepted', 'rejected'];

        return view('quotes.index', compact('quotes', 'stats', 'clients', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        
        return view('quotes.create', compact('clients', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreQuoteRequest $request)
    {
        DB::beginTransaction();
        
        try {
            // Générer le numéro de devis
            $quoteNumber = $this->generateQuoteNumber();
            
            // Créer le devis avec des valeurs par défaut
            $quote = Quote::create([
                'quote_number' => $quoteNumber,
                'client_id' => $request->client_id,
                'quote_date' => $request->quote_date ?? now(),
                'validity_date' => $request->validity_date ?? now()->addDays(30),
                'status' => 'draft',
                'notes' => $request->notes,
                'terms' => $request->terms,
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
                        
                        $quote->items()->create([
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
            $quote->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);

            DB::commit();

            return redirect()->route('quotes.show', $quote)
                ->with('success', 'Devis créé avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création du devis : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Quote $quote)
    {
        $quote->load(['client', 'items.product']);
        return view('quotes.show', compact('quote'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quote $quote)
    {
        $clients = Client::orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $quote->load(['items.product']);
        
        return view('quotes.edit', compact('quote', 'clients', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateQuoteRequest $request, Quote $quote)
    {
        DB::beginTransaction();
        
        try {
            // Mettre à jour les informations de base
            $quote->update([
                'client_id' => $request->client_id,
                'quote_date' => $request->quote_date,
                'validity_date' => $request->validity_date,
                'status' => $request->status,
                'notes' => $request->notes,
                'terms' => $request->terms,
            ]);

            // Supprimer les anciens articles
            $quote->items()->delete();

            // Ajouter les nouveaux articles
            $subtotal = 0;
            $vatAmount = 0;
            
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    if (!empty($item['product_id']) && !empty($item['quantity'])) {
                        $product = Product::find($item['product_id']);
                        $unitPrice = $item['unit_price'] ?? $product->price;
                        $totalPrice = $unitPrice * $item['quantity'];
                        
                        $quote->items()->create([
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
            $quote->update([
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'total' => $total,
            ]);

            DB::commit();

            return redirect()->route('quotes.show', $quote)
                ->with('success', 'Devis modifié avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification du devis : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quote $quote)
    {
        // Vérifier si le devis peut être supprimé
        if ($quote->status === 'accepted' && $quote->invoices()->exists()) {
            return redirect()->route('quotes.index')
                ->with('error', 'Impossible de supprimer ce devis car il a été accepté et converti en facture.');
        }

        $quote->delete();

        return redirect()->route('quotes.index')
            ->with('success', 'Devis supprimé avec succès.');
    }

    /**
     * Change quote status
     */
    public function changeStatus(Request $request, Quote $quote)
    {
        $request->validate([
            'status' => 'required|in:draft,sent,accepted,rejected'
        ]);

        $quote->update(['status' => $request->status]);

        $statusLabels = [
            'draft' => 'Brouillon',
            'sent' => 'Envoyé',
            'accepted' => 'Accepté',
            'rejected' => 'Rejeté'
        ];

        return redirect()->back()
            ->with('success', "Statut du devis changé en : {$statusLabels[$request->status]}");
    }

    /**
     * Convert quote to invoice
     */
    public function convertToInvoice(Quote $quote)
    {
        if ($quote->status !== 'accepted') {
            return redirect()->back()
                ->with('error', 'Seuls les devis acceptés peuvent être convertis en facture.');
        }

        // Rediriger vers la création de facture avec les données du devis
        return redirect()->route('invoices.create', ['quote_id' => $quote->id]);
    }

    /**
     * Generate quote number
     */
    private function generateQuoteNumber()
    {
        $year = now()->year;
        $month = now()->format('m');
        
        $lastQuote = Quote::whereYear('created_at', $year)
                         ->whereMonth('created_at', $month)
                         ->orderBy('quote_number', 'desc')
                         ->first();
        
        if ($lastQuote) {
            $lastNumber = (int) substr($lastQuote->quote_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return "DEV-{$year}{$month}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Bulk actions on quotes
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:change_status,delete,export',
            'quote_ids' => 'required|array|min:1',
            'quote_ids.*' => 'exists:quotes,id',
        ]);

        $quoteIds = $request->quote_ids;
        $action = $request->action;

        DB::beginTransaction();
        
        try {
            switch ($action) {
                case 'change_status':
                    $request->validate([
                        'new_status' => 'required|in:draft,sent,accepted,rejected'
                    ]);
                    
                    Quote::whereIn('id', $quoteIds)->update([
                        'status' => $request->new_status,
                        'updated_at' => now()
                    ]);
                    
                    $message = "Statut modifié pour " . count($quoteIds) . " devis.";
                    break;
                    
                case 'delete':
                    Quote::whereIn('id', $quoteIds)->delete();
                    $message = count($quoteIds) . " devis supprimés.";
                    break;
                    
                case 'export':
                    // Rediriger vers l'export avec les IDs sélectionnés
                    return redirect()->route('exports.quotes.excel', ['ids' => implode(',', $quoteIds)]);
            }

            DB::commit();
            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erreur lors de l\'exécution de l\'action : ' . $e->getMessage());
        }
    }

    /**
     * Import quotes from Excel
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
