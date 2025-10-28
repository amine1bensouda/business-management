@extends('layouts.app')

@section('title', 'Livraison ' . $delivery->delivery_number)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-truck mr-2"></i>
                        Livraison {{ $delivery->delivery_number }}
                    </h1>
                    <p class="text-muted mb-0">Client: {{ $delivery->client->name }}</p>
                </div>
                <div class="btn-group">
                    @can('edit_deliveries')
                        <a href="{{ route('deliveries.edit', $delivery) }}" class="btn btn-primary">
                            <i class="fas fa-edit mr-1"></i>
                            Modifier
                        </a>
                    @endcan
                    <a href="{{ route('deliveries.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations de la livraison -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Détails de la livraison</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Numéro:</strong></td>
                                    <td>{{ $delivery->delivery_number }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Date de livraison:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $delivery->delivery_date < now() && $delivery->status != 'delivered' ? 'danger' : 'success' }}">
                                            {{ $delivery->delivery_date->format('d/m/Y') }}
                                        </span>
                                        @if($delivery->delivery_date < now() && $delivery->status != 'delivered')
                                            <small class="text-danger">(En retard)</small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Statut:</strong></td>
                                    <td>
                                        @switch($delivery->status)
                                            @case('pending')
                                                <span class="badge badge-warning">En attente</span>
                                                @break
                                            @case('in_transit')
                                                <span class="badge badge-info">En transit</span>
                                                @break
                                            @case('delivered')
                                                <span class="badge badge-success">Livrée</span>
                                                @break
                                            @case('failed')
                                                <span class="badge badge-danger">Échouée</span>
                                                @break
                                        @endswitch
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Transporteur:</strong></td>
                                    <td>{{ $delivery->carrier ?? 'Non renseigné' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Client:</strong></td>
                                    <td>{{ $delivery->client->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $delivery->client->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Téléphone:</strong></td>
                                    <td>{{ $delivery->client->phone ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Employé:</strong></td>
                                    <td>
                                        @if($delivery->employee)
                                            {{ $delivery->employee->first_name }} {{ $delivery->employee->last_name }}
                                        @else
                                            Non assigné
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($delivery->order)
                        <div class="mt-3">
                            <h6>Commande associée:</h6>
                            <p class="text-muted">
                                <a href="{{ route('orders.show', $delivery->order) }}" class="text-decoration-none">
                                    {{ $delivery->order->order_number }}
                                </a>
                            </p>
                        </div>
                    @endif

                    @if($delivery->tracking_number)
                        <div class="mt-3">
                            <h6>Numéro de suivi:</h6>
                            <p class="text-muted">
                                <code>{{ $delivery->tracking_number }}</code>
                            </p>
                        </div>
                    @endif

                    @if($delivery->shipping_address)
                        <div class="mt-3">
                            <h6>Adresse de livraison:</h6>
                            <p class="text-muted">{{ $delivery->shipping_address }}</p>
                        </div>
                    @endif

                    @if($delivery->notes)
                        <div class="mt-3">
                            <h6>Notes:</h6>
                            <p class="text-muted">{{ $delivery->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Articles de la livraison -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Articles à livrer</h5>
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
                                @foreach($delivery->items as $item)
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
        </div>

        <!-- Actions et informations -->
        <div class="col-md-4">
            <!-- Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    @if($delivery->status === 'pending')
                        <form action="{{ route('deliveries.change-status', $delivery) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="in_transit">
                            <button type="submit" class="btn btn-info btn-sm w-100">
                                <i class="fas fa-shipping-fast mr-1"></i>
                                Marquer comme en transit
                            </button>
                        </form>
                    @endif

                    @if($delivery->status === 'in_transit')
                        <form action="{{ route('deliveries.mark-as-delivered', $delivery) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="fas fa-check mr-1"></i>
                                Marquer comme livrée
                            </button>
                        </form>
                    @endif

                    @if($delivery->status !== 'delivered' && $delivery->status !== 'failed')
                        <form action="{{ route('deliveries.change-status', $delivery) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="failed">
                            <button type="submit" class="btn btn-warning btn-sm w-100">
                                <i class="fas fa-times mr-1"></i>
                                Marquer comme échouée
                            </button>
                        </form>
                    @endif

                    @can('delete_deliveries')
                        <form action="{{ route('deliveries.destroy', $delivery) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette livraison ?')">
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
                            <td>{{ $delivery->created_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Modifiée le:</strong></td>
                            <td>{{ $delivery->updated_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Articles:</strong></td>
                            <td>{{ $delivery->items->count() }}</td>
                        </tr>
                        <tr>
                            <td><strong>Commande:</strong></td>
                            <td>
                                @if($delivery->order)
                                    <a href="{{ route('orders.show', $delivery->order) }}" class="text-decoration-none">
                                        {{ $delivery->order->order_number }}
                                    </a>
                                @else
                                    Aucune
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Suivi -->
            @if($delivery->tracking_number && $delivery->carrier)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Suivi de livraison</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
                            <h6>{{ $delivery->carrier }}</h6>
                            <p class="text-muted">Numéro de suivi</p>
                            <code class="d-block">{{ $delivery->tracking_number }}</code>
                            <small class="text-muted">
                                Utilisez ce numéro pour suivre votre colis sur le site du transporteur.
                            </small>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection







