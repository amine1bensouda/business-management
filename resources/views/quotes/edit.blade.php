@extends('layouts.app')

@section('title', 'Modifier le devis')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i> Modifier le devis #{{ $quote->quote_number }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('quotes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <form action="{{ route('quotes.update', $quote) }}" method="POST">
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
                                            <option value="{{ $client->id }}" {{ old('client_id', $quote->client_id) == $client->id ? 'selected' : '' }}>
                                                {{ $client->name }} ({{ $client->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('client_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="quote_date" class="form-label">Date du devis <span class="text-danger">*</span></label>
                                    <input type="date" name="quote_date" id="quote_date" 
                                           class="form-control @error('quote_date') is-invalid @enderror"
                                           value="{{ old('quote_date', $quote->quote_date ? $quote->quote_date->format('Y-m-d') : '') }}" required>
                                    @error('quote_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="validity_date" class="form-label">Date de validité <span class="text-danger">*</span></label>
                                    <input type="date" name="validity_date" id="validity_date" 
                                           class="form-control @error('validity_date') is-invalid @enderror"
                                           value="{{ old('validity_date', $quote->validity_date ? $quote->validity_date->format('Y-m-d') : '') }}" required>
                                    @error('validity_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Informations complémentaires -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label">Statut</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="draft" {{ old('status', $quote->status) == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                        <option value="sent" {{ old('status', $quote->status) == 'sent' ? 'selected' : '' }}>Envoyé</option>
                                        <option value="accepted" {{ old('status', $quote->status) == 'accepted' ? 'selected' : '' }}>Accepté</option>
                                        <option value="rejected" {{ old('status', $quote->status) == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea name="notes" id="notes" rows="3" 
                                              class="form-control @error('notes') is-invalid @enderror"
                                              placeholder="Notes internes...">{{ old('notes', $quote->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="terms" class="form-label">Conditions</label>
                                    <textarea name="terms" id="terms" rows="3" 
                                              class="form-control @error('terms') is-invalid @enderror"
                                              placeholder="Conditions générales...">{{ old('terms', $quote->terms) }}</textarea>
                                    @error('terms')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Articles du devis -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Articles du devis</h5>
                                <div id="quote-items">
                                    @if($quote->items && $quote->items->count() > 0)
                                        @foreach($quote->items as $index => $item)
                                            <div class="quote-item row mb-3" data-index="{{ $index }}">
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
                                                <span id="subtotal">{{ money($quote->subtotal) }}</span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>TVA (20%):</strong>
                                            </div>
                                            <div class="col-6 text-right">
                                                <span id="vat-amount">{{ money($quote->vat_amount) }}</span>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>Total TTC:</strong>
                                            </div>
                                            <div class="col-6 text-right">
                                                <span id="total" class="h5">{{ money($quote->total) }}</span>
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
                                <a href="{{ route('quotes.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                @if($quote->status == 'draft')
                                    <a href="{{ route('quotes.change-status', $quote) }}" 
                                       class="btn btn-info" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir envoyer ce devis ?')">
                                        <i class="fas fa-paper-plane"></i> Envoyer le devis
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
    let itemIndex = {{ $quote->items ? $quote->items->count() : 0 }};

    // Ajouter un article
    document.getElementById('add-item').addEventListener('click', function() {
        const container = document.getElementById('quote-items');
        const itemHtml = `
            <div class="quote-item row mb-3" data-index="${itemIndex}">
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
            e.target.closest('.quote-item').remove();
            updateTotals();
        }
    });

    // Gestion des changements de produit
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('product-select')) {
            const option = e.target.selectedOptions[0];
            const unitPriceInput = e.target.closest('.quote-item').querySelector('.unit-price-input');
            if (option && option.dataset.price) {
                unitPriceInput.value = option.dataset.price;
                updateItemTotal(e.target.closest('.quote-item'));
            }
        }
    });

    // Gestion des changements de quantité et prix
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input') || e.target.classList.contains('unit-price-input')) {
            updateItemTotal(e.target.closest('.quote-item'));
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
        document.querySelectorAll('.quote-item').forEach(item => {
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



