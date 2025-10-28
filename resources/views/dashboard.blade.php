@extends('layouts.app')

@section('title', 'Dashboard - Business Management System')
@section('page-title', 'Dashboard')

@section('actions')
<div class="btn-group" role="group">
    <button class="btn btn-outline-primary" onclick="refreshDashboard()">
        <i class="fas fa-sync-alt"></i> Actualiser
    </button>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-download"></i> Exports
        </button>
        <ul class="dropdown-menu">
            <li><h6 class="dropdown-header">Exports PDF</h6></li>
            <li><a class="dropdown-item" href="{{ route('exports.clients.pdf') }}"><i class="fas fa-file-pdf me-2"></i>Clients</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.products.pdf') }}"><i class="fas fa-file-pdf me-2"></i>Produits</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.quotes.pdf') }}"><i class="fas fa-file-pdf me-2"></i>Devis</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.invoices.pdf') }}"><i class="fas fa-file-pdf me-2"></i>Factures</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><h6 class="dropdown-header">Exports Excel</h6></li>
            <li><a class="dropdown-item" href="{{ route('exports.clients.excel') }}"><i class="fas fa-file-excel me-2"></i>Clients</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.products.excel') }}"><i class="fas fa-file-excel me-2"></i>Produits</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.quotes.excel') }}"><i class="fas fa-file-excel me-2"></i>Devis</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.invoices.excel') }}"><i class="fas fa-file-excel me-2"></i>Factures</a></li>
        </ul>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Statistiques générales -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">
                            Total Clients
                        </div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['total_clients'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">
                            Produits
                        </div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['total_products'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">
                            Devis
                        </div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['total_quotes'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-invoice fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">
                            Factures
                        </div>
                        <div class="h5 mb-0 font-weight-bold">{{ $stats['total_invoices'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Statistiques financières -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques Financières</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <h4 class="text-success">{{ money($financial_stats['total_revenue']) }}</h4>
                            <p class="text-muted">Chiffre d'Affaires</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h4 class="text-warning">{{ money($financial_stats['pending_payments']) }}</h4>
                            <p class="text-muted">Paiements en Attente</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h4 class="text-danger">{{ money($financial_stats['overdue_invoices']) }}</h4>
                            <p class="text-muted">Factures en Retard</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphique des ventes (placeholder) -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Évolution des Ventes</h6>
            </div>
            <div class="card-body">
                <canvas id="salesChart" width="400" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Sidebar droite -->
    <div class="col-lg-4">
        <!-- Produits en rupture de stock -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    Stock Faible
                </h6>
            </div>
            <div class="card-body">
                @if($low_stock_products->count() > 0)
                    @foreach($low_stock_products as $product)
                        <div class="d-flex align-items-center mb-2">
                            <div class="flex-grow-1">
                                <h6 class="mb-0">{{ $product->name }}</h6>
                                <small class="text-muted">Stock: {{ $product->stock_quantity }}</small>
                            </div>
                            <span class="badge bg-danger">{{ $product->stock_quantity }}</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Aucun produit en rupture de stock</p>
                @endif
            </div>
        </div>

        <!-- Commandes en cours -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clock"></i>
                    Commandes en Cours
                </h6>
            </div>
            <div class="card-body">
                @if($pending_orders->count() > 0)
                    @foreach($pending_orders as $order)
                        <div class="d-flex align-items-center mb-2">
                            <div class="flex-grow-1">
                                <h6 class="mb-0">{{ $order->order_number }}</h6>
                                <small class="text-muted">{{ $order->client->name }}</small>
                            </div>
                            <span class="badge bg-warning">{{ ucfirst($order->status) }}</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Aucune commande en cours</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Devis et Factures récents -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Devis Récents</h6>
            </div>
            <div class="card-body">
                @if($recent_quotes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>N° Devis</th>
                                    <th>Client</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_quotes as $quote)
                                    <tr>
                                        <td>{{ $quote->quote_number }}</td>
                                        <td>{{ $quote->client->name }}</td>
                                        <td>{{ money($quote->total) }}</td>
                                        <td>
                                            @php
                                                $statusInfo = get_status_label($quote->status, 'quote');
                                            @endphp
                                            <span class="badge bg-{{ $statusInfo['color'] }} text-white">
                                                {{ $statusInfo['label'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucun devis récent</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Factures Récentes</h6>
            </div>
            <div class="card-body">
                @if($recent_invoices->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>N° Facture</th>
                                    <th>Client</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_invoices as $invoice)
                                    <tr>
                                        <td>{{ $invoice->invoice_number }}</td>
                                        <td>{{ $invoice->client->name }}</td>
                                        <td>{{ money($invoice->total) }}</td>
                                        <td>
                                            @php
                                                $statusInfo = get_status_label($invoice->status, 'invoice');
                                            @endphp
                                            <span class="badge bg-{{ $statusInfo['color'] }} text-white">
                                                {{ $statusInfo['label'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune facture récente</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Graphique des ventes (exemple avec données statiques)
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
        datasets: [{
            label: 'Ventes (MAD)',
            data: [12000, 19000, 15000, 25000, 22000, 30000],
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
