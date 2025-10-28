@extends('layouts.app')

@section('title', 'Devis ' . $quote->quote_number)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-file-invoice mr-2"></i>
                        Devis {{ $quote->quote_number }}
                    </h1>
                    <p class="text-muted mb-0">Client: {{ $quote->client->name }}</p>
                </div>
                <div class="btn-group">
                    @can('edit_quotes')
                        <a href="{{ route('quotes.edit', $quote) }}" class="btn btn-primary">
                            <i class="fas fa-edit mr-1"></i>
                            Modifier
                        </a>
                    @endcan
                    @if($quote->status === 'accepted')
                        <a href="{{ route('quotes.convert-to-invoice', $quote) }}" class="btn btn-success">
                            <i class="fas fa-file-invoice-dollar mr-1"></i>
                            Convertir en facture
                        </a>
                    @endif
                    <a href="{{ route('quotes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations du devis -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Détails du devis</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Numéro:</strong></td>
                                    <td>{{ $quote->quote_number }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Date:</strong></td>
                                    <td>{{ $quote->quote_date->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Validité:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $quote->validity_date < now() ? 'danger' : 'success' }}">
                                            {{ $quote->validity_date->format('d/m/Y') }}
                                        </span>
                                        @if($quote->validity_date < now())
                                            <small class="text-danger">(Expiré)</small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Statut:</strong></td>
                                    <td>
                                        @switch($quote->status)
                                            @case('draft')
                                                <span class="badge badge-secondary">Brouillon</span>
                                                @break
                                            @case('sent')
                                                <span class="badge badge-info">Envoyé</span>
                                                @break
                                            @case('accepted')
                                                <span class="badge badge-success">Accepté</span>
                                                @break
                                            @case('rejected')
                                                <span class="badge badge-danger">Rejeté</span>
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
                                    <td>{{ $quote->client->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $quote->client->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Téléphone:</strong></td>
                                    <td>{{ $quote->client->phone ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Adresse:</strong></td>
                                    <td>{{ $quote->client->address ?? 'Non renseignée' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($quote->notes)
                        <div class="mt-3">
                            <h6>Notes:</h6>
                            <p class="text-muted">{{ $quote->notes }}</p>
                        </div>
                    @endif

                    @if($quote->terms)
                        <div class="mt-3">
                            <h6>Conditions:</h6>
                            <p class="text-muted">{{ $quote->terms }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Articles du devis -->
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
                                @foreach($quote->items as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->product->name ?? 'Produit supprimé' }}</strong>
                                            @if($item->product)
                                                <br><small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $item->description }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ money($item->unit_price) }}</td>
                                        <td><strong>{{ money($item->total_price) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
                            <h4 class="text-primary">{{ money($quote->subtotal) }}</h4>
                            <p class="text-muted mb-0">Sous-total HT</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-info">{{ money($quote->vat_amount) }}</h4>
                            <p class="text-muted mb-0">TVA (20%)</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-12">
                            <h3 class="text-success">{{ money($quote->total) }}</h3>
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
                    @if($quote->status === 'draft')
                        <form action="{{ route('quotes.change-status', $quote) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="sent">
                            <button type="submit" class="btn btn-info btn-sm w-100">
                                <i class="fas fa-paper-plane mr-1"></i>
                                Marquer comme envoyé
                            </button>
                        </form>
                    @endif

                    @if($quote->status === 'sent')
                        <form action="{{ route('quotes.change-status', $quote) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="accepted">
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="fas fa-check mr-1"></i>
                                Marquer comme accepté
                            </button>
                        </form>
                        <form action="{{ route('quotes.change-status', $quote) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                <i class="fas fa-times mr-1"></i>
                                Marquer comme rejeté
                            </button>
                        </form>
                    @endif

                    @can('delete_quotes')
                        <form action="{{ route('quotes.destroy', $quote) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce devis ?')">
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
                            <td><strong>Créé le:</strong></td>
                            <td>{{ $quote->created_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Modifié le:</strong></td>
                            <td>{{ $quote->updated_at->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Articles:</strong></td>
                            <td>{{ $quote->items->count() }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



