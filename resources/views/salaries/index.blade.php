@extends('layouts.app')

@section('title', 'Salaires - Système de Gestion d\'Entreprise')
@section('page-title', 'Gestion des Salaires')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('salaries.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau Salaire
    </a>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-download"></i> Exports
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('exports.salaries.pdf') }}"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.salaries.excel') }}"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
        </ul>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Liste des Salaires</h6>
            </div>
            <div class="card-body">
                <!-- Filtres -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select" id="employeeFilter">
                            <option value="">Tous les employés</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->first_name }} {{ $employee->last_name }}</option>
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
                    <table class="table table-bordered table-striped" id="salariesTable">
                        <thead>
                            <tr>
                                <th>Employé</th>
                                <th>Date de Paiement</th>
                                <th>Montant</th>
                                <th>Méthode</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salaries as $salary)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="text-white fw-bold">{{ substr($salary->employee->first_name, 0, 1) }}{{ substr($salary->employee->last_name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $salary->employee->first_name }} {{ $salary->employee->last_name }}</h6>
                                            <small class="text-muted">{{ $salary->employee->position }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $salary->payment_date->format('d/m/Y') }}</td>
                                <td><strong class="text-success">{{ number_format($salary->amount, 2) }} MAD</strong></td>
                                <td>
                                    <span class="badge bg-{{ $salary->payment_method === 'cash' ? 'success' : ($salary->payment_method === 'bank_transfer' ? 'primary' : 'info') }}">
                                        {{ ucfirst(str_replace('_', ' ', $salary->payment_method)) }}
                                    </span>
                                </td>
                                <td>{{ $salary->notes ?? 'N/A' }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('salaries.show', $salary) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('salaries.edit', $salary) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="deleteSalary({{ $salary->id }})" 
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Aucun salaire trouvé</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        Affichage de {{ $salaries->firstItem() }} à {{ $salaries->lastItem() }} sur {{ $salaries->total() }} salaires
                    </div>
                    <div>
                        {{ $salaries->links() }}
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
                        <div class="h5 mb-0 font-weight-bold">{{ $salaries->total() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-white"></i>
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
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($salaries->sum('amount'), 2) }} MAD</div>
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
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($salaries->avg('amount'), 2) }} MAD</div>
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
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($salaries->where('payment_date', '>=', now()->startOfMonth())->sum('amount'), 2) }} MAD</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Filter functionality
document.getElementById('employeeFilter').addEventListener('change', filterTable);
document.getElementById('paymentMethodFilter').addEventListener('change', filterTable);
document.getElementById('dateFromFilter').addEventListener('change', filterTable);
document.getElementById('dateToFilter').addEventListener('change', filterTable);

function filterTable() {
    const employee = document.getElementById('employeeFilter').value;
    const paymentMethod = document.getElementById('paymentMethodFilter').value;
    const dateFrom = document.getElementById('dateFromFilter').value;
    const dateTo = document.getElementById('dateToFilter').value;
    
    const rows = document.querySelectorAll('#salariesTable tbody tr');
    
    rows.forEach(row => {
        const employeeCell = row.cells[0].textContent.toLowerCase();
        const paymentMethodCell = row.cells[3].textContent.toLowerCase();
        const dateCell = row.cells[1].textContent;
        
        const employeeMatch = !employee || employeeCell.includes(employee);
        const paymentMethodMatch = !paymentMethod || paymentMethodCell.includes(paymentMethod.toLowerCase());
        const dateMatch = (!dateFrom || dateCell >= dateFrom) && (!dateTo || dateCell <= dateTo);
        
        row.style.display = (employeeMatch && paymentMethodMatch && dateMatch) ? '' : 'none';
    });
}

function deleteSalary(salaryId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce salaire ? Cette action est irréversible.')) {
        fetch(`/salaries/${salaryId}`, {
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




