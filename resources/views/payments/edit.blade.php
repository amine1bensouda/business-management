@extends('layouts.app')

@section('title', 'Modifier Paiement - Système de Gestion d\'Entreprise')
@section('page-title', 'Modifier le Paiement')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <a href="{{ route('payments.show', $payment) }}" class="btn btn-outline-primary">
        <i class="fas fa-eye"></i> Voir
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Modifier le Paiement</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('payments.update', $payment) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Sélection Client et Facture -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Client et Facture</h6>
                            
                            <div class="mb-3">
                                <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                <select class="form-select @error('client_id') is-invalid @enderror" 
                                        id="client_id" name="client_id" required>
                                    <option value="">Sélectionner un client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" 
                                                {{ old('client_id', $payment->client_id) == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }} - {{ $client->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="invoice_id" class="form-label">Facture (Optionnel)</label>
                                <select class="form-select @error('invoice_id') is-invalid @enderror" 
                                        id="invoice_id" name="invoice_id">
                                    <option value="">Aucune facture</option>
                                    <!-- Options will be populated via JavaScript -->
                                </select>
                                @error('invoice_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Sélectionnez une facture pour lier ce paiement</div>
                            </div>

                            <div class="mb-3">
                                <label for="amount" class="form-label">Montant ( MAD) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount', $payment->amount) }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Informations de Paiement</h6>
                            
                            <div class="mb-3">
                                <label for="payment_date" class="form-label">Date de Paiement <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror" 
                                       id="payment_date" name="payment_date" value="{{ old('payment_date', $payment->payment_date->format('Y-m-d')) }}" required>
                                @error('payment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Méthode de Paiement <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method" required>
                                    <option value="">Sélectionner une méthode</option>
                                    <option value="cash" {{ old('payment_method', $payment->payment_method) == 'cash' ? 'selected' : '' }}>Espèces</option>
                                    <option value="bank_transfer" {{ old('payment_method', $payment->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Virement bancaire</option>
                                    <option value="check" {{ old('payment_method', $payment->payment_method) == 'check' ? 'selected' : '' }}>Chèque</option>
                                    <option value="credit_card" {{ old('payment_method', $payment->payment_method) == 'credit_card' ? 'selected' : '' }}>Carte de crédit</option>
                                    <option value="other" {{ old('payment_method', $payment->payment_method) == 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="reference" class="form-label">Référence</label>
                                <input type="text" class="form-control @error('reference_number') is-invalid @enderror" 
                                       id="reference_number" name="reference_number" value="{{ old('reference_number', $payment->reference_number) }}" 
                                       placeholder="Numéro de transaction, chèque, etc.">
                                @error('reference_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3" 
                                          placeholder="Notes supplémentaires...">{{ old('notes', $payment->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Information Display -->
                    <div class="row mt-4" id="invoiceInfo" style="display: none;">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="text-primary mb-3">Informations de la Facture Sélectionnée</h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>N° Facture:</strong> <span id="invoiceNumber">-</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Date:</strong> <span id="invoiceDate">-</span>
                                        </div>
                                        <div class="col-md-3">
                                            <strong>Total:</strong> <span id="invoiceTotal">-</span> MAD</div>
                                        <div class="col-md-3">
                                            <strong>Statut:</strong> <span id="invoiceStatus">-</span>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <strong>Montant déjà payé:</strong> <span id="paidAmount">0.00</span> MAD</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('payments.index') }}" class="btn btn-secondary me-2">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Mettre à jour le Paiement
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Client selection change
document.getElementById('client_id').addEventListener('change', function() {
    const clientId = this.value;
    const invoiceSelect = document.getElementById('invoice_id');
    const invoiceInfo = document.getElementById('invoiceInfo');
    
    if (clientId) {
        // Fetch invoices for this client
        fetch(`/api/clients/${clientId}/invoices`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    invoiceSelect.innerHTML = '<option value="">Aucune facture</option>';
                    data.data.forEach(invoice => {
                        const option = document.createElement('option');
                        option.value = invoice.id;
                        option.textContent = `${invoice.invoice_number} - ${invoice.total} MAD(${invoice.status})`;
                        option.dataset.total = invoice.total;
                        option.dataset.status = invoice.status;
                        option.dataset.date = invoice.invoice_date;
                        invoiceSelect.appendChild(option);
                    });
                }
            })
            .catch(error => {
                console.error('Erreur lors du chargement des factures:', error);
            });
    } else {
        invoiceSelect.innerHTML = '<option value="">Aucune facture</option>';
        invoiceInfo.style.display = 'none';
    }
});

// Invoice selection change
document.getElementById('invoice_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const invoiceInfo = document.getElementById('invoiceInfo');
    
    if (this.value) {
        // Show invoice info
        invoiceInfo.style.display = 'block';
        
        // Update invoice details
        document.getElementById('invoiceNumber').textContent = selectedOption.textContent.split(' - ')[0];
        document.getElementById('invoiceDate').textContent = selectedOption.dataset.date;
        document.getElementById('invoiceTotal').textContent = selectedOption.dataset.total;
        document.getElementById('invoiceStatus').textContent = selectedOption.dataset.status;
        
        // Fetch paid amount for this invoice
        fetch(`/api/invoices/${this.value}/payments`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const paidAmount = data.data.reduce((sum, payment) => sum + parseFloat(payment.amount), 0);
                    document.getElementById('paidAmount').textContent = paidAmount.toFixed(2);
                }
            })
            .catch(error => {
                console.error('Erreur lors du chargement des paiements:', error);
            });
    } else {
        invoiceInfo.style.display = 'none';
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const requiredFields = ['client_id', 'amount', 'payment_date', 'payment_method'];
    let isValid = true;
    
    requiredFields.forEach(field => {
        const input = document.getElementById(field);
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Veuillez remplir tous les champs obligatoires.');
    }
});

// Initialize if client is pre-selected
document.addEventListener('DOMContentLoaded', function() {
    const clientSelect = document.getElementById('client_id');
    if (clientSelect.value) {
        clientSelect.dispatchEvent(new Event('change'));
        
        // Set the current invoice if exists
        const currentInvoiceId = '{{ $payment->invoice_id }}';
        if (currentInvoiceId) {
            setTimeout(() => {
                const invoiceSelect = document.getElementById('invoice_id');
                invoiceSelect.value = currentInvoiceId;
                invoiceSelect.dispatchEvent(new Event('change'));
            }, 1000);
        }
    }
});
</script>
@endsection



