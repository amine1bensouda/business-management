@extends('layouts.app')

@section('title', 'Statistiques des Produits')
@section('page-title', 'Statistiques des Produits')

@section('content')
<div class="row">
    <!-- Statistiques générales -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Produits</div>
                        <div class="h5 mb-0 font-weight-bold" id="total-products">{{ $stats['total'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-white"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Produits Actifs</div>
                        <div class="h5 mb-0 font-weight-bold" id="active-products">{{ $stats['active'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-white"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Stock Faible</div>
                        <div class="h5 mb-0 font-weight-bold" id="low-stock-products">{{ $stats['low_stock'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card danger h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Rupture de Stock</div>
                        <div class="h5 mb-0 font-weight-bold" id="out-of-stock-products">{{ $stats['out_of_stock'] ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-times-circle fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique des catégories -->
    <div class="col-xl-6 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Répartition par Catégories</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique des stocks -->
    <div class="col-xl-6 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">État des Stocks</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Tableau des produits les plus vendus -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Produits avec Stock Faible</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="lowStockTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Stock Actuel</th>
                                <th>Stock Minimum</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="lowStockTableBody">
                            <!-- Données chargées via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations financières -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Valeur du Stock</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-xs font-weight-bold text-uppercase mb-1">Valeur Totale</div>
                    <div class="h5 mb-0 font-weight-bold text-primary" id="total-value">
                        {{ number_format($stats['total_value'] ?? 0, 2) }} MAD
                    </div>
                </div>
                <div class="mb-3">
                    <div class="text-xs font-weight-bold text-uppercase mb-1">Coût Total</div>
                    <div class="h5 mb-0 font-weight-bold text-info" id="total-cost">
                        {{ number_format($stats['total_cost'] ?? 0, 2) }} MAD
                    </div>
                </div>
                <div class="mb-3">
                    <div class="text-xs font-weight-bold text-uppercase mb-1">Marge Potentielle</div>
                    <div class="h5 mb-0 font-weight-bold text-success" id="potential-margin">
                        {{ number_format(($stats['total_value'] ?? 0) - ($stats['total_cost'] ?? 0), 2) }} MAD
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Charger les statistiques via AJAX
function loadStatistics() {
    fetch('{{ route("products.statistics") }}')
        .then(response => response.json())
        .then(data => {
            updateStatistics(data);
            loadLowStockProducts();
        })
        .catch(error => console.error('Erreur:', error));
}

function updateStatistics(stats) {
    document.getElementById('total-products').textContent = stats.total || 0;
    document.getElementById('active-products').textContent = stats.active || 0;
    document.getElementById('low-stock-products').textContent = stats.low_stock || 0;
    document.getElementById('out-of-stock-products').textContent = stats.out_of_stock || 0;
    document.getElementById('total-value').textContent = (stats.total_value || 0).toFixed(2) + ' MAD';
    document.getElementById('total-cost').textContent = (stats.total_cost || 0).toFixed(2) + ' MAD';
    document.getElementById('potential-margin').textContent = ((stats.total_value || 0) - (stats.total_cost || 0)).toFixed(2) + ' MAD';
}

function loadLowStockProducts() {
    fetch('{{ route("products.index") }}?stock=low&per_page=10')
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const tableBody = doc.querySelector('tbody');
            if (tableBody) {
                document.getElementById('lowStockTableBody').innerHTML = tableBody.innerHTML;
            }
        })
        .catch(error => console.error('Erreur:', error));
}

// Graphique des catégories
function createCategoryChart() {
    const ctx = document.getElementById('categoryChart').getContext('2d');
    
    fetch('{{ route("products.index") }}?per_page=1000')
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const categories = {};
            
            // Extraire les catégories des données
            const categoryElements = doc.querySelectorAll('.badge-info');
            categoryElements.forEach(element => {
                const category = element.textContent.trim();
                categories[category] = (categories[category] || 0) + 1;
            });
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(categories),
                    datasets: [{
                        data: Object.values(categories),
                        backgroundColor: [
                            '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
                            '#858796', '#5a5c69', '#6f42c1', '#fd7e14', '#20c997'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
}

// Graphique des stocks
function createStockChart() {
    const ctx = document.getElementById('stockChart').getContext('2d');
    
    const stats = {
        inStock: {{ $stats['active'] ?? 0 }} - {{ $stats['low_stock'] ?? 0 }} - {{ $stats['out_of_stock'] ?? 0 }},
        lowStock: {{ $stats['low_stock'] ?? 0 }},
        outOfStock: {{ $stats['out_of_stock'] ?? 0 }}
    };
    
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['En Stock', 'Stock Faible', 'Rupture'],
            datasets: [{
                data: [stats.inStock, stats.lowStock, stats.outOfStock],
                backgroundColor: ['#1cc88a', '#f6c23e', '#e74a3b']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

// Initialiser les graphiques
document.addEventListener('DOMContentLoaded', function() {
    loadStatistics();
    createCategoryChart();
    createStockChart();
    
    // Actualiser toutes les 5 minutes
    setInterval(loadStatistics, 300000);
});
</script>
@endsection


