@extends('layouts.app')

@section('title', 'Paiements - Business Management System')
@section('page-title', 'Gestion des Paiements')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('payments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau Paiement
    </a>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-download"></i> Exports
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('exports.payments.pdf') }}"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.payments.excel') }}"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
        </ul>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Liste des Paiements</h6>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select" id="clientFilter">
                            <option value="">Tous les clients</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="paymentMethodFilter">
                            <option value="">Toutes les méthodes</option>
                            <option value="cash">Espèces</option>
                            <option value="bank_transfer">Virement</option>
                            <option value="check">Chèque</option>
                            <option value="credit_card">Carte de crédit</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="dateFromFilter" placeholder="Date de début">
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="dateToFilter" placeholder="Date de fin">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="paymentsTable">
                        <thead>
                            <tr>
                                <th>N° Paiement</th>
                                <th>Client</th>
                                <th>Facture</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Méthode</th>
                                <th>Référence</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                            <tr>
                                <td><strong>{{ $payment->payment_number }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="text-white fw-bold">{{ substr($payment->client->name, 0, 2) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $payment->client->name }}</h6>
                                            <small class="text-muted">{{ $payment->client->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($payment->invoice)
                                        <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-decoration-none">
                                            {{ $payment->invoice->invoice_number }}
                                        </a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td><strong class="text-success">{{ number_format($payment->amount, 2) }} MAD</strong></td>
                                <td>
                                    <span class="badge bg-{{ $payment->payment_method === 'cash' ? 'success' : ($payment->payment_method === 'bank_transfer' ? 'primary' : 'info') }}">
                                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                    </span>
                                </td>
                                <td>{{ $payment->reference ?? 'N/A' }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="deletePayment({{ $payment->id }})" 
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Aucun paiement trouvé</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        Affichage de {{ $payments->firstItem() }} à {{ $payments->lastItem() }} sur {{ $payments->total() }} paiements
                    </div>
                    <div>
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mt-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Paiements</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $payments->total() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-credit-card fa-2x text-white"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Montant Total</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($payments->sum('amount'), 2) }} MAD</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-euro-sign fa-2x text-white"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Moyenne</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($payments->avg('amount'), 2) }} MAD</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Ce Mois</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($payments->where('payment_date', '>=', now()->startOfMonth())->sum('amount'), 2) }} MAD</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Methods Breakdown -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Répartition par Méthode de Paiement</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @php
                        $paymentMethods = $payments->groupBy('payment_method');
                    @endphp
                    @foreach($paymentMethods as $method => $methodPayments)
                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <h4 class="text-primary">{{ number_format($methodPayments->sum('amount'), 2) }} MAD</h4>
                            <p class="text-muted">{{ ucfirst(str_replace('_', ' ', $method)) }}</p>
                            <small class="text-muted">{{ $methodPayments->count() }} paiements</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Filter functionality
document.getElementById('clientFilter').addEventListener('change', filterTable);
document.getElementById('paymentMethodFilter').addEventListener('change', filterTable);
document.getElementById('dateFromFilter').addEventListener('change', filterTable);
document.getElementById('dateToFilter').addEventListener('change', filterTable);

function filterTable() {
    const client = document.getElementById('clientFilter').value;
    const paymentMethod = document.getElementById('paymentMethodFilter').value;
    const dateFrom = document.getElementById('dateFromFilter').value;
    const dateTo = document.getElementById('dateToFilter').value;
    
    const rows = document.querySelectorAll('#paymentsTable tbody tr');
    
    rows.forEach(row => {
        const clientCell = row.cells[1].textContent.toLowerCase();
        const paymentMethodCell = row.cells[5].textContent.toLowerCase();
        const dateCell = row.cells[3].textContent;
        
        const clientMatch = !client || clientCell.includes(client);
        const paymentMethodMatch = !paymentMethod || paymentMethodCell.includes(paymentMethod.toLowerCase());
        const dateMatch = (!dateFrom || dateCell >= dateFrom) && (!dateTo || dateCell <= dateTo);
        
        row.style.display = (clientMatch && paymentMethodMatch && dateMatch) ? '' : 'none';
    });
}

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
                location.reload();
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






