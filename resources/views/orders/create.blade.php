@extends('layouts.app')

@section('title', 'Nouvelle Commande')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus mr-2"></i>
                        Nouvelle Commande
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                        @csrf
                        
                        @if($quote)
                            <input type="hidden" name="quote_id" value="{{ $quote->id }}">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                Cette commande est créée à partir du devis <strong>{{ $quote->quote_number }}</strong>
                            </div>
                        @endif
                        
                        <div class="row">
                            <!-- Informations de base -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Informations de la commande</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                            <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                                                <option value="">Sélectionner un client</option>
                                                @foreach($clients as $client)
                                                    <option value="{{ $client->id }}" 
                                                            {{ old('client_id', $quote ? $quote->client_id : '') == $client->id ? 'selected' : '' }}>
                                                        {{ $client->name }} ({{ $client->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('client_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="order_date" class="form-label">Date de commande</label>
                                                    <input type="date" class="form-control @error('order_date') is-invalid @enderror" 
                                                           id="order_date" name="order_date" 
                                                           value="{{ old('order_date', date('Y-m-d')) }}">
                                                    @error('order_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="delivery_date" class="form-label">Date de livraison</label>
                                                    <input type="date" class="form-control @error('delivery_date') is-invalid @enderror" 
                                                           id="delivery_date" name="delivery_date" 
                                                           value="{{ old('delivery_date', date('Y-m-d', strtotime('+7 days'))) }}">
                                                    @error('delivery_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="shipping_address" class="form-label">Adresse de livraison</label>
                                            <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                                      id="shipping_address" name="shipping_address" rows="3">{{ old('shipping_address') }}</textarea>
                                            @error('shipping_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="billing_address" class="form-label">Adresse de facturation</label>
                                            <textarea class="form-control @error('billing_address') is-invalid @enderror" 
                                                      id="billing_address" name="billing_address" rows="3">{{ old('billing_address') }}</textarea>
                                            @error('billing_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="notes" class="form-label">Notes</label>
                                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                      id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                                            @error('notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Résumé -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Résumé de la commande</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <h4 class="text-primary" id="subtotal-display">0,00 MAD</h4>
                                                <p class="text-muted mb-0">Sous-total HT</p>
                                            </div>
                                            <div class="col-6">
                                                <h4 class="text-info" id="vat-display">0,00 MAD</h4>
                                                <p class="text-muted mb-0">TVA</p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row text-center">
                                            <div class="col-12">
                                                <h3 class="text-success" id="total-display">0,00 MAD</h3>
                                                <p class="text-muted mb-0">Total TTC</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Articles -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Articles de la commande</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="items-container">
                                            @if($quote)
                                                @foreach($quote->items as $index => $item)
                                                    <div class="item-row row mb-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label">Produit</label>
                                                            <select class="form-select product-select" name="items[{{ $index }}][product_id]" required>
                                                                <option value="">Sélectionner un produit</option>
                                                                @foreach($products as $product)
                                                                    <option value="{{ $product->id }}" 
                                                                            data-price="{{ $product->price }}"
                                                                            {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                                        {{ $product->name }} - {{ number_format($product->price, 2) }} MAD</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Quantité</label>
                                                            <input type="number" class="form-control quantity-input" name="items[{{ $index }}][quantity]" 
                                                                   min="1" value="{{ $item->quantity }}" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Prix unitaire</label>
                                                            <input type="number" class="form-control price-input" name="items[{{ $index }}][unit_price]" 
                                                                   step="0.01" min="0" value="{{ $item->unit_price }}" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Total</label>
                                                            <input type="number" class="form-control total-input" readonly value="{{ $item->total_price }}">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">&nbsp;</label>
                                                            <button type="button" class="btn btn-danger btn-sm w-100 remove-item" style="display: none;">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="item-row row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Produit</label>
                                                        <select class="form-select product-select" name="items[0][product_id]" required>
                                                            <option value="">Sélectionner un produit</option>
                                                            @foreach($products as $product)
                                                                <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                                    {{ $product->name }} - {{ number_format($product->price, 2) }} MAD</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Quantité</label>
                                                        <input type="number" class="form-control quantity-input" name="items[0][quantity]" 
                                                               min="1" value="1" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Prix unitaire</label>
                                                        <input type="number" class="form-control price-input" name="items[0][unit_price]" 
                                                               step="0.01" min="0" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Total</label>
                                                        <input type="number" class="form-control total-input" readonly>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">&nbsp;</label>
                                                        <button type="button" class="btn btn-danger btn-sm w-100 remove-item" style="display: none;">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <button type="button" class="btn btn-success" id="add-item">
                                            <i class="fas fa-plus mr-1"></i>
                                            Ajouter un article
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('orders.index') }}" class="btn btn-secondary me-2">
                                        <i class="fas fa-times mr-1"></i>
                                        Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i>
                                        Créer la Commande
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
let itemIndex = {{ $quote ? $quote->items->count() : 0 }};

// Ajouter un article
document.getElementById('add-item').addEventListener('click', function() {
    itemIndex++;
    const container = document.getElementById('items-container');
    const newItem = document.querySelector('.item-row').cloneNode(true);
    
    // Mettre à jour les noms des champs
    newItem.querySelectorAll('select, input').forEach(field => {
        if (field.name) {
            field.name = field.name.replace(/\[\d+\]/, `[${itemIndex}]`);
        }
    });
    
    // Réinitialiser les valeurs
    newItem.querySelector('.product-select').value = '';
    newItem.querySelector('.quantity-input').value = 1;
    newItem.querySelector('.price-input').value = '';
    newItem.querySelector('.total-input').value = '';
    
    // Afficher le bouton supprimer
    newItem.querySelector('.remove-item').style.display = 'block';
    
    container.appendChild(newItem);
    
    // Ajouter l'événement de suppression
    newItem.querySelector('.remove-item').addEventListener('click', function() {
        newItem.remove();
        calculateTotals();
    });
});

// Gestion des événements
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select')) {
        const price = e.target.selectedOptions[0]?.dataset.price || 0;
        const priceInput = e.target.closest('.item-row').querySelector('.price-input');
        priceInput.value = price;
        calculateItemTotal(e.target.closest('.item-row'));
    }
    
    if (e.target.classList.contains('quantity-input') || e.target.classList.contains('price-input')) {
        calculateItemTotal(e.target.closest('.item-row'));
    }
});

// Calculer le total d'un article
function calculateItemTotal(itemRow) {
    const quantity = parseFloat(itemRow.querySelector('.quantity-input').value) || 0;
    const price = parseFloat(itemRow.querySelector('.price-input').value) || 0;
    const total = quantity * price;
    
    itemRow.querySelector('.total-input').value = total.toFixed(2);
    calculateTotals();
}

// Calculer les totaux
function calculateTotals() {
    let subtotal = 0;
    
    document.querySelectorAll('.total-input').forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });
    
    const vatRate = 20; // Taux de TVA fixe à 20%
    const vatAmount = (subtotal * vatRate) / 100;
    const total = subtotal + vatAmount;
    
    document.getElementById('subtotal-display').textContent = subtotal.toFixed(2) + ' MAD';
    document.getElementById('vat-display').textContent = vatAmount.toFixed(2) + ' MAD';
    document.getElementById('total-display').textContent = total.toFixed(2) + ' MAD';
}

// Initialiser les calculs
document.addEventListener('DOMContentLoaded', function() {
    calculateTotals();
});
</script>
@endsection







