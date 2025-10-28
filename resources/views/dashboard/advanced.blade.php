@extends('layouts.app')

@section('title', 'Tableau de Bord Avancé - Système de Gestion d\'Entreprise')
@section('page-title', 'Tableau de Bord Avancé')

@section('actions')
<div class="btn-group" role="group">
    <button class="btn btn-outline-primary" onclick="refreshDashboard()">
        <i class="fas fa-sync-alt"></i> Actualiser
    </button>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-calendar-alt"></i> Période
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" onclick="changePeriod('today')">Aujourd'hui</a></li>
            <li><a class="dropdown-item" href="#" onclick="changePeriod('week')">Cette semaine</a></li>
            <li><a class="dropdown-item" href="#" onclick="changePeriod('month')">Ce mois</a></li>
            <li><a class="dropdown-item" href="#" onclick="changePeriod('year')">Cette année</a></li>
        </ul>
    </div>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-info dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-download"></i> Exports
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('exports.dashboard.pdf') }}"><i class="fas fa-file-pdf me-2"></i>Rapport PDF</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.dashboard.excel') }}"><i class="fas fa-file-excel me-2"></i>Données Excel</a></li>
        </ul>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Statistiques principales -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Chiffre d'Affaires
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="revenue-total">
                            {{ number_format($financial_stats['total_revenue'] ?? 0, 2) }} €
                        </div>
                        <div class="text-xs text-success">
                            <i class="fas fa-arrow-up"></i> +12% ce mois
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Nouveaux Clients
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="new-clients">
                            {{ $stats['new_clients_this_month'] ?? 0 }}
                        </div>
                        <div class="text-xs text-success">
                            <i class="fas fa-arrow-up"></i> +8% ce mois
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Commandes en Cours
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="pending-orders">
                            {{ $stats['pending_orders'] ?? 0 }}
                        </div>
                        <div class="text-xs text-warning">
                            <i class="fas fa-clock"></i> En attente
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Taux de Conversion
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="conversion-rate">
                            {{ $stats['conversion_rate'] ?? 0 }}%
                        </div>
                        <div class="text-xs text-info">
                            <i class="fas fa-chart-line"></i> Devis → Factures
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-percentage fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Graphiques -->
<div class="row">
    <!-- Graphique des ventes -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Évolution des Ventes</h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow">
                        <a class="dropdown-item" href="#" onclick="changeChartPeriod('week')">Cette semaine</a>
                        <a class="dropdown-item" href="#" onclick="changeChartPeriod('month')">Ce mois</a>
                        <a class="dropdown-item" href="#" onclick="changeChartPeriod('year')">Cette année</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique en secteurs -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Répartition des Ventes</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="salesPieChart"></canvas>
                </div>
                <div class="mt-4 text-center small">
                    <span class="mr-2">
                        <i class="fas fa-circle text-primary"></i> Produits
                    </span>
                    <span class="mr-2">
                        <i class="fas fa-circle text-success"></i> Services
                    </span>
                    <span class="mr-2">
                        <i class="fas fa-circle text-info"></i> Autres
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tableaux de données -->
<div class="row">
    <!-- Top clients -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Top 5 Clients</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>CA Total</th>
                                <th>Commandes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($top_clients ?? [] as $client)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            {{ substr($client->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-weight-bold">{{ $client->name }}</div>
                                            <small class="text-muted">{{ $client->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="font-weight-bold text-success">
                                    {{ number_format($client->total_revenue, 2) }} €
                                </td>
                                <td>
                                    <span class="badge badge-primary">{{ $client->orders_count }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Aucune donnée disponible</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits les plus vendus -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Produits Populaires</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Ventes</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($top_products ?? [] as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $product->image_url ?? '/images/product-placeholder.svg' }}" 
                                             alt="{{ $product->name }}" class="rounded me-2" width="32" height="32">
                                        <div>
                                            <div class="font-weight-bold">{{ $product->name }}</div>
                                            <small class="text-muted">{{ $product->sku }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-success">{{ $product->sales_count }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $product->stock < 10 ? 'badge-danger' : 'badge-success' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Aucune donnée disponible</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alertes et notifications -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bell"></i> Alertes et Notifications
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @if(count($low_stock_products ?? []) > 0)
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-exclamation-triangle"></i> Stock Faible</h6>
                            <p class="mb-0">{{ count($low_stock_products) }} produit(s) en rupture de stock</p>
                            <a href="{{ route('products.index') }}?filter=low_stock" class="btn btn-sm btn-warning mt-2">
                                Voir les détails
                            </a>
                        </div>
                    </div>
                    @endif

                    @if(count($overdue_invoices ?? []) > 0)
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-clock"></i> Factures en Retard</h6>
                            <p class="mb-0">{{ count($overdue_invoices) }} facture(s) en retard de paiement</p>
                            <a href="{{ route('invoices.index') }}?filter=overdue" class="btn btn-sm btn-danger mt-2">
                                Voir les détails
                            </a>
                        </div>
                    </div>
                    @endif

                    @if(count($pending_orders ?? []) > 0)
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-shopping-cart"></i> Commandes en Attente</h6>
                            <p class="mb-0">{{ count($pending_orders) }} commande(s) en attente de traitement</p>
                            <a href="{{ route('orders.index') }}?filter=pending" class="btn btn-sm btn-info mt-2">
                                Voir les détails
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique des ventes
const salesCtx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chart_data['labels'] ?? []) !!},
        datasets: [{
            label: 'Ventes',
            data: {!! json_encode($chart_data['sales'] ?? []) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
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

// Graphique en secteurs
const pieCtx = document.getElementById('salesPieChart').getContext('2d');
const pieChart = new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        labels: ['Produits', 'Services', 'Autres'],
        datasets: [{
            data: {!! json_encode($pie_data ?? [60, 30, 10]) !!},
            backgroundColor: [
                'rgb(54, 162, 235)',
                'rgb(75, 192, 192)',
                'rgb(255, 205, 86)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

function refreshDashboard() {
    location.reload();
}

function changePeriod(period) {
    // Logique pour changer la période
    console.log('Changement de période:', period);
}

function changeChartPeriod(period) {
    // Logique pour changer la période du graphique
    console.log('Changement de période du graphique:', period);
}
</script>
@endpush


