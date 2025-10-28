@extends('layouts.app')

@section('title', 'Commande ' . $order->order_number)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Commande {{ $order->order_number }}
                    </h1>
                    <p class="text-muted mb-0">Client: {{ $order->client->name }}</p>
                </div>
                <div class="btn-group">
                    @can('edit_orders')
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-primary">
                            <i class="fas fa-edit mr-1"></i>
                            Modifier
                        </a>
                    @endcan
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations de la commande -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Détails de la commande</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Numéro:</strong></td>
                                    <td>{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Date commande:</strong></td>
                                    <td>{{ $order->order_date->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Date livraison:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $order->delivery_date < now() && $order->status != 'completed' ? 'danger' : 'success' }}">
                                            {{ $order->delivery_date->format('d/m/Y') }}
                                        </span>
                                        @if($order->delivery_date < now() && $order->status != 'completed')
                                            <small class="text-danger">(En retard)</small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Statut:</strong></td>
                                    <td>
                                        @switch($order->status)
                                            @case('pending')
                                                <span class="badge badge-warning">En attente</span>
                                                @break
                                            @case('in_progress')
                                                <span class="badge badge-info">En cours</span>
                                                @break
                                            @case('completed')
                                                <span class="badge badge-success">Terminée</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge badge-danger">Annulée</span>
                                                @break
                                        @endswitch
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Client:</strong></td>
                                    <td>{{ $order->client->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $order->client->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Téléphone:</strong></td>
                                    <td>{{ $order->client->phone ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Adresse:</strong></td>
                                    <td>{{ $order->client->address ?? 'Non renseignée' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($order->quote)
                        <div class="mt-3">
                            <h6>Devis d'origine:</h6>
                            <p class="text-muted">
                                <a href="{{ route('quotes.show', $order->quote) }}" class="text-decoration-none">
                                    {{ $order->quote->quote_number }}
                                </a>
                            </p>
                        </div>
                    @endif

                    @if($order->shipping_address)
                        <div class="mt-3">
                            <h6>Adresse de livraison:</h6>
                            <p class="text-muted">{{ $order->shipping_address }}</p>
                        </div>
                    @endif

                    @if($order->billing_address)
                        <div class="mt-3">
                            <h6>Adresse de facturation:</h6>
                            <p class="text-muted">{{ $order->billing_address }}</p>
                        </div>
                    @endif

                    @if($order->notes)
                        <div class="mt-3">
                            <h6>Notes:</h6>
                            <p class="text-muted">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Articles de la commande -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Articles</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Description</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->product->name ?? 'Produit supprimé' }}</strong>
                                            @if($item->product)
                                                <br><small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $item->description }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->unit_price, 2) }} MAD</td>
                                        <td><strong>{{ number_format($item->total_price, 2) }} MAD</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Livraisons -->
            @if($order->deliveries->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Livraisons</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Numéro</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Transporteur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->deliveries as $delivery)
                                        <tr>
                                            <td>{{ $delivery->delivery_number }}</td>
                                            <td>{{ $delivery->delivery_date->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge badge-{{ $delivery->status === 'delivered' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($delivery->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $delivery->carrier ?? 'Non renseigné' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Factures -->
            @if($order->invoices->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Factures</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Numéro</th>
                                        <th>Date</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->invoices as $invoice)
                                        <tr>
                                            <td>
                                                <a href="{{ route('invoices.show', $invoice) }}" class="text-decoration-none">
                                                    {{ $invoice->invoice_number }}
                                                </a>
                                            </td>
                                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                                            <td>{{ number_format($invoice->total, 2) }} MAD</td>
                                            <td>
                                                <span class="badge badge-{{ $invoice->status === 'paid' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($invoice->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Résumé financier -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Résumé financier</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <h4 class="text-primary">{{ number_format($order->subtotal, 2) }} MAD</h4>
                            <p class="text-muted mb-0">Sous-total HT</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-info">{{ number_format($order->vat_amount, 2) }} MAD</h4>
                            <p class="text-muted mb-0">TVA (20%)</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-12">
                            <h3 class="text-success">{{ number_format($order->total, 2) }} MAD</h3>
                            <p class="text-muted mb-0">Total TTC</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    @if($order->status === 'pending')
                        <form action="{{ route('orders.change-status', $order) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="in_progress">
                            <button type="submit" class="btn btn-info btn-sm w-100">
                                <i class="fas fa-cogs mr-1"></i>
                                Marquer comme en cours
                            </button>
                        </form>
                    @endif

                    @if($order->status === 'in_progress')
                        <form action="{{ route('orders.mark-as-completed', $order) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="fas fa-check mr-1"></i>
                                Marquer comme terminée
                            </button>
                        </form>
                    @endif

                    @if($order->status !== 'cancelled' && $order->status !== 'completed')
                        <form action="{{ route('orders.change-status', $order) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="btn btn-warning btn-sm w-100">
                                <i class="fas fa-times mr-1"></i>
                                Annuler la commande
                            </button>
                        </form>
                    @endif

                    @can('delete_orders')
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                <i class="fas fa-trash mr-1"></i>
                                Supprimer
                            </button>
                        </form>
                    @endcan
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informations</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td><strong>Créée le:</strong></td>
                            <td>{{ $order->created_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Modifiée le:</strong></td>
                            <td>{{ $order->updated_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Articles:</strong></td>
                            <td>{{ $order->items->count() }}</td>
                        </tr>
                        <tr>
                            <td><strong>Livraisons:</strong></td>
                            <td>{{ $order->deliveries->count() }}</td>
                        </tr>
                        <tr>
                            <td><strong>Factures:</strong></td>
                            <td>{{ $order->invoices->count() }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




