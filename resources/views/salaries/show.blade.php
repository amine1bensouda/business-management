@extends('layouts.app')

@section('title', 'Détails Salaire - Business Management System')
@section('page-title', 'Détails du Salaire')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('salaries.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <a href="{{ route('salaries.edit', $salary) }}" class="btn btn-primary">
        <i class="fas fa-edit"></i> Modifier
    </a>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-cog"></i> Actions
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('employees.show', $salary->employee) }}">
                <i class="fas fa-user me-2"></i>Voir l'Employé
            </a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#" onclick="deleteSalary({{ $salary->id }})">
                <i class="fas fa-trash me-2"></i>Supprimer
            </a></li>
        </ul>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Salary Information -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informations du Salaire</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Informations de Paiement</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Montant:</strong></td>
                                <td><strong class="text-success fs-4">{{ number_format($salary->amount, 2) }} MAD</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Date de paiement:</strong></td>
                                <td>{{ $salary->payment_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Méthode de paiement:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $salary->payment_method === 'cash' ? 'success' : ($salary->payment_method === 'bank_transfer' ? 'primary' : 'info') }}">
                                        {{ ucfirst(str_replace('_', ' ', $salary->payment_method)) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Référence:</strong></td>
                                <td>{{ $salary->reference ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Informations de l'Employé</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nom:</strong></td>
                                <td>{{ $salary->employee->first_name }} {{ $salary->employee->last_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Poste:</strong></td>
                                <td>{{ $salary->employee->position }}</td>
                            </tr>
                            <tr>
                                <td><strong>Département:</strong></td>
                                <td>{{ $salary->employee->department ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Salaire mensuel:</strong></td>
                                <td><strong>{{ number_format($salary->employee->salary, 2) }} MAD</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($salary->notes)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary mb-2">Notes</h6>
                        <p class="text-muted">{{ $salary->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics Sidebar -->
    <div class="col-lg-4">
        <!-- Employee Stats -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques de l'Employé</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary">{{ $salary->employee->salaries->count() }}</h4>
                            <small class="text-muted">Paiements</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ number_format($salary->employee->salaries->sum('amount'), 2) }} MAD</h4>
                        <small class="text-muted">Total Payé</small>
                    </div>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-info">{{ $salary->employee->hire_date->diffInDays(now()) }} j</h4>
                            <small class="text-muted">Ancienneté</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-warning">{{ number_format($salary->employee->salaries->avg('amount'), 2) }} MAD</h4>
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
                    <a href="{{ route('employees.show', $salary->employee) }}" class="btn btn-outline-primary">
                        <i class="fas fa-user me-2"></i>Voir l'Employé
                    </a>
                    <a href="{{ route('salaries.edit', $salary) }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-2"></i>Modifier le Salaire
                    </a>
                    <a href="{{ route('salaries.create', ['employee_id' => $salary->employee->id]) }}" class="btn btn-outline-success">
                        <i class="fas fa-plus me-2"></i>Nouveau Salaire
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
                window.location.href = '/salaries';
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






