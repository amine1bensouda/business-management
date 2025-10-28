@extends('layouts.app')

@section('title', 'Modifier la commande')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i> Modifier la commande #{{ $order->order_number }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <form action="{{ route('orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="row">
                            <!-- Informations générales -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                    <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                                        <option value="">Sélectionner un client</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}" {{ old('client_id', $order->client_id) == $client->id ? 'selected' : '' }}>
                                                {{ $client->name }} ({{ $client->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('client_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="order_date" class="form-label">Date de commande <span class="text-danger">*</span></label>
                                    <input type="date" name="order_date" id="order_date" 
                                           class="form-control @error('order_date') is-invalid @enderror"
                                           value="{{ old('order_date', $order->order_date ? $order->order_date->format('Y-m-d') : '') }}" required>
                                    @error('order_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="delivery_date" class="form-label">Date de livraison prévue</label>
                                    <input type="date" name="delivery_date" id="delivery_date" 
                                           class="form-control @error('delivery_date') is-invalid @enderror"
                                           value="{{ old('delivery_date', $order->delivery_date ? $order->delivery_date->format('Y-m-d') : '') }}">
                                    @error('delivery_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Informations complémentaires -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label">Statut</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                                        <option value="in_progress" {{ old('status', $order->status) == 'in_progress' ? 'selected' : '' }}>En cours</option>
                                        <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>Terminée</option>
                                        <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="shipping_address" class="form-label">Adresse de livraison</label>
                                    <textarea name="shipping_address" id="shipping_address" rows="3" 
                                              class="form-control @error('shipping_address') is-invalid @enderror"
                                              placeholder="Adresse complète de livraison...">{{ old('shipping_address', $order->shipping_address) }}</textarea>
                                    @error('shipping_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea name="notes" id="notes" rows="3" 
                                              class="form-control @error('notes') is-invalid @enderror"
                                              placeholder="Notes internes...">{{ old('notes', $order->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Articles de la commande -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Articles de la commande</h5>
                                <div id="order-items">
                                    @if($order->items && $order->items->count() > 0)
                                        @foreach($order->items as $index => $item)
                                            <div class="order-item row mb-3" data-index="{{ $index }}">
                                                <div class="col-md-4">
                                                    <label class="form-label">Produit</label>
                                                    <select name="items[{{ $index }}][product_id]" class="form-control product-select">
                                                        <option value="">Sélectionner un produit</option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}" 
                                                                    data-price="{{ $product->price }}"
                                                                    {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                                {{ $product->name }} - {{ money($product->price) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Quantité</label>
                                                    <input type="number" name="items[{{ $index }}][quantity]" 
                                                           class="form-control quantity-input" 
                                                           value="{{ $item->quantity }}" min="1" step="1">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Prix unitaire</label>
                                                    <input type="number" name="items[{{ $index }}][unit_price]" 
                                                           class="form-control unit-price-input" 
                                                           value="{{ $item->unit_price }}" step="0.01" min="0">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Total</label>
                                                    <input type="number" class="form-control total-price" 
                                                           value="{{ $item->total_price }}" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">&nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-block remove-item">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <button type="button" class="btn btn-success" id="add-item">
                                    <i class="fas fa-plus"></i> Ajouter un article
                                </button>
                            </div>
                        </div>

                        <!-- Résumé -->
                        <div class="row mt-4">
                            <div class="col-md-6 offset-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Résumé</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>Sous-total HT:</strong>
                                            </div>
                                            <div class="col-6 text-right">
                                                <span id="subtotal">{{ money($order->subtotal) }}</span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>TVA (20%):</strong>
                                            </div>
                                            <div class="col-6 text-right">
                                                <span id="vat-amount">{{ money($order->vat_amount) }}</span>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>Total TTC:</strong>
                                            </div>
                                            <div class="col-6 text-right">
                                                <span id="total" class="h5">{{ money($order->total) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer les modifications
                                </button>
                                <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                @if($order->status == 'pending')
                                    <a href="{{ route('orders.change-status', $order) }}" 
                                       class="btn btn-info" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir traiter cette commande ?')">
                                        <i class="fas fa-play"></i> Traiter la commande
                                    </a>
                                @elseif($order->status == 'in_progress')
                                    <a href="{{ route('orders.mark-as-completed', $order) }}" 
                                       class="btn btn-success" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir marquer cette commande comme terminée ?')">
                                        <i class="fas fa-check"></i> Marquer comme terminée
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const products = @json($products);
    let itemIndex = {{ $order->items ? $order->items->count() : 0 }};

    // Ajouter un article
    document.getElementById('add-item').addEventListener('click', function() {
        const container = document.getElementById('order-items');
        const itemHtml = `
            <div class="order-item row mb-3" data-index="${itemIndex}">
                <div class="col-md-4">
                    <label class="form-label">Produit</label>
                    <select name="items[${itemIndex}][product_id]" class="form-control product-select">
                        <option value="">Sélectionner un produit</option>
                        ${products.map(product => 
                            `<option value="${product.id}" data-price="${product.price}">
                                ${product.name} - ${product.price.toFixed(2)} MAD
                            </option>`
                        ).join('')}
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Quantité</label>
                    <input type="number" name="items[${itemIndex}][quantity]" 
                           class="form-control quantity-input" value="1" min="1" step="1">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prix unitaire</label>
                    <input type="number" name="items[${itemIndex}][unit_price]" 
                           class="form-control unit-price-input" step="0.01" min="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Total</label>
                    <input type="number" class="form-control total-price" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-block remove-item">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', itemHtml);
        itemIndex++;
        updateTotals();
    });

    // Supprimer un article
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            e.target.closest('.order-item').remove();
            updateTotals();
        }
    });

    // Gestion des changements de produit
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('product-select')) {
            const option = e.target.selectedOptions[0];
            const unitPriceInput = e.target.closest('.order-item').querySelector('.unit-price-input');
            if (option && option.dataset.price) {
                unitPriceInput.value = option.dataset.price;
                updateItemTotal(e.target.closest('.order-item'));
            }
        }
    });

    // Gestion des changements de quantité et prix
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input') || e.target.classList.contains('unit-price-input')) {
            updateItemTotal(e.target.closest('.order-item'));
        }
    });

    function updateItemTotal(item) {
        const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
        const unitPrice = parseFloat(item.querySelector('.unit-price-input').value) || 0;
        const total = quantity * unitPrice;
        item.querySelector('.total-price').value = total.toFixed(2);
        updateTotals();
    }

    function updateTotals() {
        let subtotal = 0;
        document.querySelectorAll('.order-item').forEach(item => {
            const total = parseFloat(item.querySelector('.total-price').value) || 0;
            subtotal += total;
        });

        const vatRate = 0.20; // 20%
        const vatAmount = subtotal * vatRate;
        const total = subtotal + vatAmount;

        document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' MAD';
        document.getElementById('vat-amount').textContent = vatAmount.toFixed(2) + ' MAD';
        document.getElementById('total').textContent = total.toFixed(2) + ' MAD';
    }

    // Initialiser les totaux
    updateTotals();
});
</script>
@endsection
