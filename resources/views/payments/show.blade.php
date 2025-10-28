@extends('layouts.app')

@section('title', 'Détails Paiement - Business Management System')
@section('page-title', 'Détails du Paiement')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <a href="{{ route('payments.edit', $payment) }}" class="btn btn-primary">
        <i class="fas fa-edit"></i> Modifier
    </a>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-cog"></i> Actions
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('clients.show', $payment->client) }}">
                <i class="fas fa-user me-2"></i>Voir le Client
            </a></li>
            @if($payment->invoice)
            <li><a class="dropdown-item" href="{{ route('invoices.show', $payment->invoice) }}">
                <i class="fas fa-file-invoice me-2"></i>Voir la Facture
            </a></li>
            @endif
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#" onclick="deletePayment({{ $payment->id }})">
                <i class="fas fa-trash me-2"></i>Supprimer
            </a></li>
        </ul>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Payment Information -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informations du Paiement</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Informations de Paiement</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>N° Paiement:</strong></td>
                                <td><strong>{{ $payment->payment_number }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Montant:</strong></td>
                                <td><strong class="text-success fs-4">{{ number_format($payment->amount, 2) }} MAD</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Date de paiement:</strong></td>
                                <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Méthode de paiement:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $payment->payment_method === 'cash' ? 'success' : ($payment->payment_method === 'bank_transfer' ? 'primary' : 'info') }}">
                                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Référence:</strong></td>
                                <td>{{ $payment->reference ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Client et Facture</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Client:</strong></td>
                                <td>
                                    <a href="{{ route('clients.show', $payment->client) }}" class="text-decoration-none">
                                        {{ $payment->client->name }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $payment->client->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Téléphone:</strong></td>
                                <td>{{ $payment->client->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Facture:</strong></td>
                                <td>
                                    @if($payment->invoice)
                                        <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-decoration-none">
                                            {{ $payment->invoice->invoice_number }}
                                        </a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($payment->notes)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary mb-2">Notes</h6>
                        <p class="text-muted">{{ $payment->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Related Information -->
        @if($payment->invoice)
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informations de la Facture</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>N° Facture:</strong><br>
                        <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-decoration-none">
                            {{ $payment->invoice->invoice_number }}
                        </a>
                    </div>
                    <div class="col-md-3">
                        <strong>Date:</strong><br>
                        {{ $payment->invoice->invoice_date->format('d/m/Y') }}
                    </div>
                    <div class="col-md-3">
                        <strong>Total:</strong><br>
                        <strong>{{ number_format($payment->invoice->total, 2) }} MAD</strong>
                    </div>
                    <div class="col-md-3">
                        <strong>Statut:</strong><br>
                        <span class="badge bg-{{ $payment->invoice->status === 'paid' ? 'success' : ($payment->invoice->status === 'sent' ? 'warning' : 'danger') }}">
                            {{ ucfirst($payment->invoice->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Statistics Sidebar -->
    <div class="col-lg-4">
        <!-- Client Stats -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques du Client</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary">{{ $payment->client->payments->count() }}</h4>
                            <small class="text-muted">Paiements</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ number_format($payment->client->payments->sum('amount'), 2) }} MAD</h4>
                        <small class="text-muted">Total Payé</small>
                    </div>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-info">{{ $payment->client->invoices->count() }}</h4>
                            <small class="text-muted">Factures</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-warning">{{ number_format($payment->client->payments->avg('amount'), 2) }} MAD</h4>
                        <small class="text-muted">Moyenne</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Actions Rapides</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('clients.show', $payment->client) }}" class="btn btn-outline-primary">
                        <i class="fas fa-user me-2"></i>Voir le Client
                    </a>
                    @if($payment->invoice)
                    <a href="{{ route('invoices.show', $payment->invoice) }}" class="btn btn-outline-info">
                        <i class="fas fa-file-invoice me-2"></i>Voir la Facture
                    </a>
                    @endif
                    <a href="{{ route('payments.edit', $payment) }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-2"></i>Modifier le Paiement
                    </a>
                    <a href="{{ route('payments.create', ['client_id' => $payment->client->id]) }}" class="btn btn-outline-success">
                        <i class="fas fa-plus me-2"></i>Nouveau Paiement
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function deletePayment(paymentId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce paiement ? Cette action est irréversible.')) {
        fetch(`/payments/${paymentId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '/payments';
            } else {
                alert('Erreur lors de la suppression: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression');
        });
    }
}
</script>
@endsection






