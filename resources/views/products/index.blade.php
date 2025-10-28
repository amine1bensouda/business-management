@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="container-fluid">
    <!-- Messages d'erreur d'import -->
    @if(session('import_errors'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-warning">
                    <h6 class="alert-heading">
                        <i class="fas fa-exclamation-triangle"></i>
                        Erreurs d'import détectées
                    </h6>
                    <ul class="mb-0">
                        @foreach(session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">
                    <i class="fas fa-boxes mr-2"></i>
                    Gestion des Produits
                </h1>
                <div class="btn-group">
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i>
                        Nouveau Produit
                    </a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-upload mr-1"></i>
                        Importer
                    </button>
                    <a href="{{ route('products.export', request()->query()) }}" class="btn btn-outline-success">
                        <i class="fas fa-download mr-1"></i>
                        Exporter
                    </a>
                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#bulkActionModal" id="bulkActionBtn" disabled>
                        <i class="fas fa-tasks mr-1"></i>
                        Actions en lot
                    </button>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#bulkDeleteModal" id="bulkDeleteBtn" disabled>
                        <i class="fas fa-trash mr-1"></i>
                        Supprimer sélection
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['total'] }}</h4>
                            <p class="card-text">Total Produits</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-boxes fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['active'] }}</h4>
                            <p class="card-text">Actifs</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['low_stock'] }}</h4>
                            <p class="card-text">Stock Faible</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['out_of_stock'] }}</h4>
                            <p class="card-text">Rupture de Stock</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et Recherche -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('products.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Recherche</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Nom, SKU, description...">
                        </div>
                        <div class="col-md-2">
                            <label for="category" class="form-label">Catégorie</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Toutes les catégories</option>
                                @foreach($products->pluck('category')->unique()->filter() as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Tous les statuts</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="stock" class="form-label">Stock</label>
                            <select class="form-select" id="stock" name="stock">
                                <option value="">Tous les stocks</option>
                                <option value="low" {{ request('stock') == 'low' ? 'selected' : '' }}>Stock faible</option>
                                <option value="out" {{ request('stock') == 'out' ? 'selected' : '' }}>Rupture</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="sort_by" class="form-label">Trier par</label>
                            <select class="form-select" id="sort_by" name="sort_by">
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date de création</option>
                                <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nom</option>
                                <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Prix</option>
                                <option value="stock_quantity" {{ request('sort_by') == 'stock_quantity' ? 'selected' : '' }}>Stock</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label for="sort_order" class="form-label">Ordre</label>
                            <select class="form-select" id="sort_order" name="sort_order">
                                <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Desc</option>
                                <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Asc</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-1"></i>
                                Filtrer
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-1"></i>
                                Effacer
                            </a>
                            <button type="button" class="btn btn-outline-info" onclick="toggleAdvancedSearch()">
                                <i class="fas fa-search-plus mr-1"></i>
                                Recherche avancée
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des produits -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            Liste des Produits ({{ $products->total() }})
                        </h5>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                            <label class="form-check-label" for="selectAll">
                                Sélectionner tout
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($products->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="selectAllHeader" onchange="toggleAllCheckboxes()">
                                        </th>
                                        <th>Image</th>
                                        <th>Nom</th>
                                        <th>SKU</th>
                                        <th>Prix</th>
                                        <th>Stock</th>
                                        <th>Catégorie</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="product-checkbox">
                                            </td>
                                            <td>
                                                @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                                         alt="{{ $product->name }}" 
                                                         class="img-thumbnail" 
                                                         style="width: 50px; height: 50px; object-fit: cover;"
                                                         onerror="this.src='{{ asset('images/product-placeholder.svg') }}';">
                                                @else
                                                    <img src="{{ asset('images/product-placeholder.svg') }}" 
                                                         alt="Image placeholder" 
                                                         class="img-thumbnail"
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $product->name }}</strong>
                                                    @if($product->description)
                                                        <br><small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <code>{{ $product->sku }}</code>
                                                @if($product->barcode)
                                                    <br><small class="text-muted">Code-barres: {{ $product->barcode }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ money($product->price) }}</strong>
                                                @if($product->cost_price)
                                                    <br><small class="text-muted">Coût: {{ money($product->cost_price) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $product->stock_quantity <= $product->min_stock_level ? 'warning' : ($product->stock_quantity == 0 ? 'danger' : 'success') }}">
                                                    {{ $product->stock_quantity }} {{ $product->unit }}
                                                </span>
                                                @if($product->stock_quantity <= $product->min_stock_level)
                                                    <br><small class="text-warning">Stock faible</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($product->category)
                                                    <span class="badge badge-info">{{ $product->category }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($product->is_active)
                                                    <span class="badge badge-success">Actif</span>
                                                @else
                                                    <span class="badge badge-secondary">Inactif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('products.toggle-status', $product) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-{{ $product->is_active ? 'warning' : 'success' }}" 
                                                                title="{{ $product->is_active ? 'Désactiver' : 'Activer' }}">
                                                            <i class="fas fa-{{ $product->is_active ? 'pause' : 'play' }}"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    @if(!$product->barcode)
                                                        <a href="{{ route('products.generate-barcode', $product) }}" class="btn btn-outline-info" title="Générer code-barres">
                                                            <i class="fas fa-barcode"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Aucun produit trouvé</h4>
                            <p class="text-muted">
                                @if(request()->hasAny(['search', 'category', 'status', 'stock']))
                                    Aucun produit ne correspond à vos critères de recherche.
                                @else
                                    Commencez par ajouter votre premier produit.
                                @endif
                            </p>
                            <a href="{{ route('products.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i>
                                Ajouter un Produit
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include bulk actions modal -->
@include('products.bulk-actions')

<!-- Modal de suppression en lot -->
<div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-labelledby="bulkDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkDeleteModalLabel">Supprimer les produits sélectionnés</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="bulkDeleteForm" method="POST" action="{{ route('products.bulk-action') }}">
                @csrf
                <input type="hidden" name="action" value="delete">
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Attention !</strong> Cette action est irréversible.
                    </div>
                    <p>Êtes-vous sûr de vouloir supprimer <span id="deleteCount">0</span> produit(s) sélectionné(s) ?</p>
                    <p class="text-muted">Cette action ne peut pas être annulée.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleAllCheckboxes() {
    const selectAllHeader = document.getElementById('selectAllHeader');
    const checkboxes = document.querySelectorAll('.product-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllHeader.checked;
    });
    
    updateBulkActionButton();
}

function updateBulkActionButton() {
    const selectedCheckboxes = document.querySelectorAll('.product-checkbox:checked');
    const bulkActionBtn = document.getElementById('bulkActionBtn');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    const deleteCount = document.getElementById('deleteCount');
    
    if (selectedCheckboxes.length > 0) {
        bulkActionBtn.disabled = false;
        bulkActionBtn.textContent = `Actions en lot (${selectedCheckboxes.length})`;
        bulkDeleteBtn.disabled = false;
        bulkDeleteBtn.textContent = `Supprimer sélection (${selectedCheckboxes.length})`;
        if (deleteCount) {
            deleteCount.textContent = selectedCheckboxes.length;
        }
    } else {
        bulkActionBtn.disabled = true;
        bulkActionBtn.textContent = 'Actions en lot';
        bulkDeleteBtn.disabled = true;
        bulkDeleteBtn.textContent = 'Supprimer sélection';
        if (deleteCount) {
            deleteCount.textContent = '0';
        }
    }
}

// Écouter les changements de sélection
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-checkbox')) {
        updateBulkActionButton();
    }
});

function toggleAdvancedSearch() {
    // Implémentation de la recherche avancée
    console.log('Recherche avancée à implémenter');
}

// Gérer la soumission du formulaire de suppression en lot
document.getElementById('bulkDeleteForm').addEventListener('submit', function(e) {
    const selectedCheckboxes = document.querySelectorAll('input[name="product_ids[]"]:checked');
    if (selectedCheckboxes.length === 0) {
        e.preventDefault();
        alert('Veuillez sélectionner au moins un produit.');
        return;
    }
    
    // Ajouter les IDs sélectionnés au formulaire
    selectedCheckboxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'product_ids[]';
        input.value = checkbox.value;
        this.appendChild(input);
    });
});
</script>
@endsection

