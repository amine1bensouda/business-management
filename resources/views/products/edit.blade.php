@extends('layouts.app')

@section('title', 'Modifier ' . $product->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier le Produit
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-info me-2">
                            <i class="fas fa-eye mr-1"></i>
                            Voir
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Informations de base -->
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Informations de base</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Nom du produit <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                           id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="sku" class="form-label">SKU <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                                           id="sku" name="sku" value="{{ old('sku', $product->sku) }}" required>
                                                    @error('sku')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="category" class="form-label">Catégorie</label>
                                                    <input type="text" class="form-control @error('category') is-invalid @enderror" 
                                                           id="category" name="category" value="{{ old('category', $product->category) }}" 
                                                           list="categories">
                                                    <datalist id="categories">
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category }}">
                                                        @endforeach
                                                    </datalist>
                                                    @error('category')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="unit" class="form-label">Unité <span class="text-danger">*</span></label>
                                                    <select class="form-select @error('unit') is-invalid @enderror" id="unit" name="unit" required>
                                                        <option value="">Sélectionner une unité</option>
                                                        <option value="pcs" {{ old('unit', $product->unit) == 'pcs' ? 'selected' : '' }}>Pièces</option>
                                                        <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>Kilogrammes</option>
                                                        <option value="g" {{ old('unit', $product->unit) == 'g' ? 'selected' : '' }}>Grammes</option>
                                                        <option value="l" {{ old('unit', $product->unit) == 'l' ? 'selected' : '' }}>Litres</option>
                                                        <option value="ml" {{ old('unit', $product->unit) == 'ml' ? 'selected' : '' }}>Millilitres</option>
                                                        <option value="m" {{ old('unit', $product->unit) == 'm' ? 'selected' : '' }}>Mètres</option>
                                                        <option value="cm" {{ old('unit', $product->unit) == 'cm' ? 'selected' : '' }}>Centimètres</option>
                                                        <option value="m²" {{ old('unit', $product->unit) == 'm²' ? 'selected' : '' }}>Mètres carrés</option>
                                                        <option value="m³" {{ old('unit', $product->unit) == 'm³' ? 'selected' : '' }}>Mètres cubes</option>
                                                    </select>
                                                    @error('unit')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Image -->
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Image du produit</h5>
                                    </div>
                                    <div class="card-body">
                                        @if($product->image)
                                            <div class="mb-3">
                                                <label class="form-label">Image actuelle</label>
                                                <div class="text-center">
                                                    <img src="{{ Storage::url($product->image) }}" 
                                                         alt="{{ $product->name }}" 
                                                         class="img-thumbnail" 
                                                         style="max-width: 200px;">
                                                </div>
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <label for="image" class="form-label">Nouvelle image</label>
                                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                                   id="image" name="image" accept="image/*">
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Formats acceptés: JPEG, PNG, JPG, GIF (max 2MB)</div>
                                        </div>
                                        <div id="image-preview" class="text-center" style="display: none;">
                                            <img id="preview-img" src="" alt="Aperçu" class="img-thumbnail" style="max-width: 200px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Prix et coûts -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Prix et coûts</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="price" class="form-label">Prix de vente <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                                               id="price" name="price" value="{{ old('price', $product->price) }}" 
                                                               step="0.01" min="0" required>
                                                        <span class="input-group-text">MAD</span>
                                                    </div>
                                                    @error('price')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="cost_price" class="form-label">Prix de revient</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control @error('cost_price') is-invalid @enderror" 
                                                               id="cost_price" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" 
                                                               step="0.01" min="0">
                                                        <span class="input-group-text">MAD</span>
                                                    </div>
                                                    @error('cost_price')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="vat_rate" class="form-label">Taux de TVA <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" class="form-control @error('vat_rate') is-invalid @enderror" 
                                                       id="vat_rate" name="vat_rate" value="{{ old('vat_rate', $product->vat_rate) }}" 
                                                       step="0.01" min="0" max="100" required>
                                                <span class="input-group-text">%</span>
                                            </div>
                                            @error('vat_rate')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Stock -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Gestion du stock</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="stock_quantity" class="form-label">Quantité en stock <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" 
                                                           id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" 
                                                           min="0" required>
                                                    @error('stock_quantity')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="min_stock_level" class="form-label">Stock minimum <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control @error('min_stock_level') is-invalid @enderror" 
                                                           id="min_stock_level" name="min_stock_level" value="{{ old('min_stock_level', $product->min_stock_level) }}" 
                                                           min="0" required>
                                                    @error('min_stock_level')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    Produit actif
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary me-2">
                                        <i class="fas fa-times mr-1"></i>
                                        Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i>
                                        Mettre à jour
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Aperçu de l'image
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection



