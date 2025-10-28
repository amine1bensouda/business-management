@extends('layouts.app')

@section('title', 'Tableau de bord - Statistiques')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line"></i> Tableau de bord - Statistiques générales
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Statistiques générales -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $stats['clients']['total'] }}</h4>
                                            <p class="mb-0">Clients</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-users fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <small>{{ $stats['clients']['new_this_month'] }} nouveaux ce mois</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $stats['products']['total'] }}</h4>
                                            <p class="mb-0">Produits</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-box fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <small>{{ $stats['products']['low_stock'] }} stock faible</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $stats['quotes']['total'] }}</h4>
                                            <p class="mb-0">Devis</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-file-invoice fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <small>{{ $stats['quotes']['accepted'] }} acceptés</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $stats['invoices']['total'] }}</h4>
                                            <p class="mb-0">Factures</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-file-invoice-dollar fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <small>{{ $stats['invoices']['paid'] }} payées</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Graphiques -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Évolution des ventes (12 derniers mois)</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="salesChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Statut des commandes</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="ordersChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tableaux récapitulatifs -->
                    <div class="row mt-4">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Derniers devis</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Numéro</th>
                                                    <th>Client</th>
                                                    <th>Montant</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach(\App\Models\Quote::with('client')->latest()->take(5)->get() as $quote)
                                                <tr>
                                                    <td>{{ $quote->quote_number }}</td>
                                                    <td>{{ $quote->client->name }}</td>
                                                    <td>{{ money($quote->total) }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $quote->status == 'accepted' ? 'success' : ($quote->status == 'sent' ? 'info' : 'secondary') }}">
                                                            {{ ucfirst($quote->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Produits en stock faible</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Produit</th>
                                                    <th>Stock</th>
                                                    <th>Minimum</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach(\App\Models\Product::where('stock_quantity', '<=', DB::raw('min_stock'))->take(5)->get() as $product)
                                                <tr>
                                                    <td>{{ $product->name }}</td>
                                                    <td>{{ $product->stock_quantity }}</td>
                                                    <td>{{ $product->min_stock }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $product->stock_quantity == 0 ? 'danger' : 'warning' }}">
                                                            {{ $product->stock_quantity == 0 ? 'Rupture' : 'Stock faible' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique des ventes
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
            datasets: [{
                label: 'Devis',
                data: [{{ $stats['quotes']['total_value'] }}, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }, {
                label: 'Factures',
                data: [{{ $stats['invoices']['total_value'] }}, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                borderColor: 'rgb(255, 99, 132)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Graphique des commandes
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');
    new Chart(ordersCtx, {
        type: 'doughnut',
        data: {
            labels: ['En attente', 'En cours', 'Expédiées', 'Terminées', 'Annulées'],
            datasets: [{
                data: [
                    {{ $stats['orders']['pending'] }},
                    {{ $stats['orders']['in_progress'] }},
                    {{ $stats['orders']['shipped'] }},
                    {{ $stats['orders']['completed'] }},
                    {{ $stats['orders']['cancelled'] }}
                ],
                backgroundColor: [
                    '#ffc107',
                    '#17a2b8',
                    '#6f42c1',
                    '#28a745',
                    '#dc3545'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>
@endsection
