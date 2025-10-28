@extends('layouts.app')

@section('title', 'Détails du Client - Business Management System')
@section('page-title', 'Détails du Client')

@section('actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group mr-2">
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Modifier
        </a>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
    <div class="btn-group">
        <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        </form>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Informations générales -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user"></i>
                    Informations du Client
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="text-primary">{{ $client->name }}</h5>
                        <p class="text-muted mb-3">
                            <i class="fas fa-tag"></i> 
                            {{ $client->type === 'individual' ? 'Particulier' : 'Entreprise' }}
                        </p>
                    </div>
                    <div class="col-md-6 text-right">
                        <small class="text-muted">
                            Client depuis le {{ $client->created_at->format('d/m/Y') }}
                        </small>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="font-weight-bold">Contact</h6>
                        <p>
                            <i class="fas fa-envelope text-primary"></i> 
                            <a href="mailto:{{ $client->email }}">{{ $client->email }}</a>
                        </p>
                        @if($client->phone)
                            <p>
                                <i class="fas fa-phone text-primary"></i> 
                                <a href="tel:{{ $client->phone }}">{{ $client->phone }}</a>
                            </p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6 class="font-weight-bold">Adresse</h6>
                        @if($client->address)
                            <p>
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                {{ $client->address }}
                            </p>
                        @endif
                        @if($client->city || $client->postal_code)
                            <p>
                                {{ $client->postal_code }} {{ $client->city }}
                            </p>
                        @endif
                        @if($client->country)
                            <p>{{ $client->country }}</p>
                        @endif
                    </div>
                </div>

                @if($client->type === 'company')
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Informations légales</h6>
                            @if($client->siret)
                                <p>
                                    <i class="fas fa-building text-primary"></i>
                                    <strong>SIRET:</strong> {{ $client->siret }}
                                </p>
                            @endif
                            @if($client->vat_number)
                                <p>
                                    <i class="fas fa-file-invoice text-primary"></i>
                                    <strong>N° TVA:</strong> {{ $client->vat_number }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-bar"></i>
                    Statistiques
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border-right">
                            <h4 class="text-primary">{{ $client->quotes->count() }}</h4>
                            <small class="text-muted">Devis</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <h4 class="text-success">{{ $client->invoices->count() }}</h4>
                        <small class="text-muted">Factures</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-info">{{ $client->orders->count() }}</h4>
                        <small class="text-muted">Commandes</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-warning">{{ $client->deliveries->count() }}</h4>
                        <small class="text-muted">Livraisons</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt"></i>
                    Actions Rapides
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('quotes.create', ['client_id' => $client->id]) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-file-invoice"></i> Nouveau Devis
                    </a>
                    <a href="{{ route('invoices.create', ['client_id' => $client->id]) }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-file-invoice-dollar"></i> Nouvelle Facture
                    </a>
                    <a href="{{ route('orders.create', ['client_id' => $client->id]) }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-shopping-cart"></i> Nouvelle Commande
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Historique récent -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history"></i>
                    Activité Récente
                </h6>
            </div>
            <div class="card-body">
                @if($client->quotes->count() > 0 || $client->invoices->count() > 0 || $client->orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Numéro</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($client->quotes->take(5) as $quote)
                                    <tr>
                                        <td><span class="badge badge-info">Devis</span></td>
                                        <td>{{ $quote->quote_number }}</td>
                                        <td>{{ $quote->quote_date->format('d/m/Y') }}</td>
                                        <td>{{ money($quote->total) }}</td>
                                        <td>
                                            <span class="badge badge-{{ $quote->status === 'accepted' ? 'success' : ($quote->status === 'rejected' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($quote->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('quotes.show', $quote) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                
                                @foreach($client->invoices->take(5) as $invoice)
                                    <tr>
                                        <td><span class="badge badge-success">Facture</span></td>
                                        <td>{{ $invoice->invoice_number }}</td>
                                        <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                                        <td>{{ money($invoice->total) }}</td>
                                        <td>
                                            <span class="badge badge-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'overdue' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($invoice->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                
                                @foreach($client->orders->take(5) as $order)
                                    <tr>
                                        <td><span class="badge badge-info">Commande</span></td>
                                        <td>{{ $order->order_number }}</td>
                                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                                        <td>{{ money($order->total) }}</td>
                                        <td>
                                            <span class="badge badge-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucune activité récente pour ce client.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
