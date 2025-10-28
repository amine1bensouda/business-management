@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-box mr-2"></i>
                        {{ $product->name }}
                    </h1>
                    <p class="text-muted mb-0">SKU: {{ $product->sku }}</p>
                </div>
                <div class="btn-group">
                    @can('edit_products')
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                            <i class="fas fa-edit mr-1"></i>
                            Modifier
                        </a>
                    @endcan
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="row">
                <!-- Image et description -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Image du produit</h5>
                        </div>
                        <div class="card-body text-center">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid rounded" 
                                     style="max-height: 300px;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <div class="text-center">
                                        <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                        <p class="text-muted">Aucune image</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Détails du produit -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Détails du produit</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nom:</strong></td>
                                    <td>{{ $product->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>SKU:</strong></td>
                                    <td><code>{{ $product->sku }}</code></td>
                                </tr>
                                <tr>
                                    <td><strong>Catégorie:</strong></td>
                                    <td>
                                        @if($product->category)
                                            <span class="badge badge-info">{{ $product->category }}</span>
                                        @else
                                            <span class="text-muted">Non définie</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Unité:</strong></td>
                                    <td>{{ $product->unit }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Statut:</strong></td>
                                    <td>
                                        @if($product->is_active)
                                            <span class="badge badge-success">Actif</span>
                                        @else
                                            <span class="badge badge-secondary">Inactif</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Créé le:</strong></td>
                                    <td>{{ $product->created_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Modifié le:</strong></td>
                                    <td>{{ $product->updated_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($product->description)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Description</h5>
                            </div>
                            <div class="card-body">
                                <p>{{ $product->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Informations financières et stock -->
        <div class="col-md-4">
            <!-- Prix et coûts -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Prix et coûts</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-primary">{{ number_format($product->price, 2) }} MAD</h4>
                            <p class="text-muted mb-0">Prix de vente</p>
                        </div>
                        <div class="col-6">
                            @if($product->cost_price)
                                <h4 class="text-info">{{ number_format($product->cost_price, 2) }} MAD</h4>
                                <p class="text-muted mb-0">Prix de revient</p>
                            @else
                                <h4 class="text-muted">-</h4>
                                <p class="text-muted mb-0">Prix de revient</p>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-12">
                            <h5 class="text-success">{{ number_format($product->price * (1 + $product->vat_rate / 100), 2) }} MAD</h5>
                            <p class="text-muted mb-0">Prix TTC (TVA {{ $product->vat_rate }}%)</p>
                        </div>
                    </div>
                    @if($product->cost_price)
                        <hr>
                        <div class="row text-center">
                            <div class="col-12">
                                <h5 class="text-warning">{{ number_format($product->price - $product->cost_price, 2) }} MAD</h5>
                                <p class="text-muted mb-0">Marge</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Stock -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Gestion du stock</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-{{ $product->stock_quantity <= $product->min_stock_level ? 'warning' : ($product->stock_quantity == 0 ? 'danger' : 'success') }}">
                                {{ $product->stock_quantity }}
                            </h4>
                            <p class="text-muted mb-0">Stock actuel</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-info">{{ $product->min_stock_level }}</h4>
                            <p class="text-muted mb-0">Stock minimum</p>
                        </div>
                    </div>
                    
                    @if($product->stock_quantity <= $product->min_stock_level)
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            <strong>Attention:</strong> Stock faible !
                        </div>
                    @endif

                    @if($product->stock_quantity == 0)
                        <div class="alert alert-danger mt-3">
                            <i class="fas fa-times-circle mr-1"></i>
                            <strong>Rupture de stock !</strong>
                        </div>
                    @endif

                    @can('edit_products')
                        <hr>
                        <button type="button" class="btn btn-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#updateStockModal">
                            <i class="fas fa-edit mr-1"></i>
                            Modifier le stock
                        </button>
                    @endcan
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions rapides</h5>
                </div>
                <div class="card-body">
                    @can('edit_products')
                        <form action="{{ route('products.toggle-status', $product) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-{{ $product->is_active ? 'warning' : 'success' }} btn-sm w-100">
                                <i class="fas fa-{{ $product->is_active ? 'pause' : 'play' }} mr-1"></i>
                                {{ $product->is_active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    @endcan
                    
                    @can('delete_products')
                        <form action="{{ route('products.destroy', $product) }}" method="POST" 
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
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
        </div>
    </div>

    <!-- Historique des utilisations -->
    @if($product->quoteItems->count() > 0 || $product->invoiceItems->count() > 0 || $product->orderItems->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Historique des utilisations</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h4 class="text-primary">{{ $product->quoteItems->count() }}</h4>
                                    <p class="text-muted mb-0">Utilisé dans des devis</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h4 class="text-success">{{ $product->invoiceItems->count() }}</h4>
                                    <p class="text-muted mb-0">Utilisé dans des factures</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h4 class="text-info">{{ $product->orderItems->count() }}</h4>
                                    <p class="text-muted mb-0">Utilisé dans des commandes</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal pour modifier le stock -->
@can('edit_products')
<div class="modal fade" id="updateStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier le stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('products.update-stock', $product) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="action" class="form-label">Action</label>
                        <select class="form-select" id="action" name="action" required>
                            <option value="set">Définir la quantité</option>
                            <option value="add">Ajouter à la quantité actuelle</option>
                            <option value="subtract">Soustraire de la quantité actuelle</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stock_quantity" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                               min="0" required>
                        <div class="form-text">Stock actuel: {{ $product->stock_quantity }} {{ $product->unit }}</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan
@endsection



