@extends('layouts.app')

@section('title', 'Modifier la Facture')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier la Facture {{ $invoice->invoice_number }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('invoices.update', $invoice) }}" method="POST" id="invoiceForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Informations de base -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Informations de la facture</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                            <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                                                <option value="">Sélectionner un client</option>
                                                @foreach($clients as $client)
                                                    <option value="{{ $client->id }}" 
                                                            {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>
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
                                                    <label for="invoice_date" class="form-label">Date de facture <span class="text-danger">*</span></label>
                                                    <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" 
                                                           id="invoice_date" name="invoice_date" 
                                                           value="{{ old('invoice_date', $invoice->invoice_date->format('Y-m-d')) }}" required>
                                                    @error('invoice_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="due_date" class="form-label">Date d'échéance <span class="text-danger">*</span></label>
                                                    <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                                           id="due_date" name="due_date" 
                                                           value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" required>
                                                    @error('due_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="status" class="form-label">Statut</label>
                                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                                <option value="draft" {{ old('status', $invoice->status) == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                                <option value="sent" {{ old('status', $invoice->status) == 'sent' ? 'selected' : '' }}>Envoyée</option>
                                                <option value="paid" {{ old('status', $invoice->status) == 'paid' ? 'selected' : '' }}>Payée</option>
                                                <option value="overdue" {{ old('status', $invoice->status) == 'overdue' ? 'selected' : '' }}>En retard</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="notes" class="form-label">Notes</label>
                                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                      id="notes" name="notes" rows="3">{{ old('notes', $invoice->notes) }}</textarea>
                                            @error('notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Articles -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Articles</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="items-container">
                                            @foreach($invoice->items as $index => $item)
                                                <div class="item-row mb-3" data-index="{{ $index }}">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <label class="form-label">Produit</label>
                                                            <select class="form-select product-select" name="items[{{ $index }}][product_id]" required>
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
                                                            <input type="number" class="form-control quantity-input" 
                                                                   name="items[{{ $index }}][quantity]" 
                                                                   value="{{ $item->quantity }}" min="1" required>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Prix unitaire</label>
                                                            <input type="number" class="form-control unit-price-input" 
                                                                   name="items[{{ $index }}][unit_price]" 
                                                                   value="{{ $item->unit_price }}" step="0.01" min="0" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Total</label>
                                                            <input type="text" class="form-control total-price-display" readonly>
                                                            <button type="button" class="btn btn-outline-danger btn-sm mt-1 remove-item" style="display: none;">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-item">
                                            <i class="fas fa-plus mr-1"></i>
                                            Ajouter un article
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Résumé financier -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Résumé financier</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <h4 class="text-primary" id="subtotal-display">{{ money($invoice->subtotal) }}</h4>
                                                <p class="text-muted mb-0">Sous-total HT</p>
                                            </div>
                                            <div class="col-6">
                                                <h4 class="text-info" id="vat-display">{{ money($invoice->vat_amount) }}</h4>
                                                <p class="text-muted mb-0">TVA</p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row text-center">
                                            <div class="col-12">
                                                <h3 class="text-success" id="total-display">{{ money($invoice->total) }}</h3>
                                                <p class="text-muted mb-0">Total TTC</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Paiement</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="paid_amount" class="form-label">Montant payé</label>
                                            <input type="number" class="form-control @error('paid_amount') is-invalid @enderror" 
                                                   id="paid_amount" name="paid_amount" 
                                                   value="{{ old('paid_amount', $invoice->paid_amount) }}" 
                                                   step="0.01" min="0" max="{{ $invoice->total }}">
                                            @error('paid_amount')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="payment_method" class="form-label">Méthode de paiement</label>
                                            <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method">
                                                <option value="">Sélectionner une méthode</option>
                                                <option value="cash" {{ old('payment_method', $invoice->payment_method) == 'cash' ? 'selected' : '' }}>Espèces</option>
                                                <option value="bank_transfer" {{ old('payment_method', $invoice->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Virement bancaire</option>
                                                <option value="check" {{ old('payment_method', $invoice->payment_method) == 'check' ? 'selected' : '' }}>Chèque</option>
                                                <option value="credit_card" {{ old('payment_method', $invoice->payment_method) == 'credit_card' ? 'selected' : '' }}>Carte de crédit</option>
                                            </select>
                                            @error('payment_method')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times mr-1"></i>
                                        Annuler
                                    </a>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save mr-1"></i>
                                            Mettre à jour
                                        </button>
                                    </div>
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
// Gestion des articles
let itemIndex = {{ $invoice->items->count() }};

document.getElementById('add-item').addEventListener('click', function() {
    const container = document.getElementById('items-container');
    const newItem = createItemRow(itemIndex);
    container.appendChild(newItem);
    itemIndex++;
    updateRemoveButtons();
});

function createItemRow(index) {
    const div = document.createElement('div');
    div.className = 'item-row mb-3';
    div.setAttribute('data-index', index);
    
    div.innerHTML = `
        <div class="row">
            <div class="col-md-5">
                <label class="form-label">Produit</label>
                <select class="form-select product-select" name="items[${index}][product_id]" required>
                    <option value="">Sélectionner un produit</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                            {{ $product->name }} - {{ money($product->price) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantité</label>
                <input type="number" class="form-control quantity-input" name="items[${index}][quantity]" min="1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Prix unitaire</label>
                <input type="number" class="form-control unit-price-input" name="items[${index}][unit_price]" step="0.01" min="0" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Total</label>
                <input type="text" class="form-control total-price-display" readonly>
                <button type="button" class="btn btn-outline-danger btn-sm mt-1 remove-item">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    return div;
}

function updateRemoveButtons() {
    const itemRows = document.querySelectorAll('.item-row');
    itemRows.forEach((row, index) => {
        const removeBtn = row.querySelector('.remove-item');
        if (itemRows.length > 1) {
            removeBtn.style.display = 'inline-block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

// Gestion de la suppression d'articles
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-item')) {
        e.target.closest('.item-row').remove();
        updateRemoveButtons();
        calculateTotals();
    }
});

// Gestion des sélections de produits
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select')) {
        const selectedOption = e.target.selectedOptions[0];
        if (selectedOption && selectedOption.dataset.price) {
            const unitPriceInput = e.target.closest('.item-row').querySelector('.unit-price-input');
            unitPriceInput.value = selectedOption.dataset.price;
            calculateItemTotal(e.target.closest('.item-row'));
        }
    }
});

// Gestion des changements de quantité et prix
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('quantity-input') || e.target.classList.contains('unit-price-input')) {
        calculateItemTotal(e.target.closest('.item-row'));
    }
});

function calculateItemTotal(itemRow) {
    const quantity = parseFloat(itemRow.querySelector('.quantity-input').value) || 0;
    const unitPrice = parseFloat(itemRow.querySelector('.unit-price-input').value) || 0;
    const total = quantity * unitPrice;
    
    itemRow.querySelector('.total-price-display').value = total.toFixed(2);
    calculateTotals();
}

function calculateTotals() {
    let subtotal = 0;
    
    document.querySelectorAll('.item-row').forEach(itemRow => {
        const totalInput = itemRow.querySelector('.total-price-display');
        if (totalInput.value) {
            subtotal += parseFloat(totalInput.value);
        }
    });
    
    const vatRate = 20; // Taux de TVA fixe à 20%
    const vatAmount = (subtotal * vatRate) / 100;
    const total = subtotal + vatAmount;
    
    document.getElementById('subtotal-display').textContent = subtotal.toFixed(2) + ' MAD';
    document.getElementById('vat-display').textContent = vatAmount.toFixed(2) + ' MAD';
    document.getElementById('total-display').textContent = total.toFixed(2) + ' MAD';
}

// Initialiser les calculs au chargement
document.addEventListener('DOMContentLoaded', function() {
    updateRemoveButtons();
    calculateTotals();
});
</script>
@endsection




