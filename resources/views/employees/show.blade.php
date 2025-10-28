@extends('layouts.app')

@section('title', 'Détails Employé - Business Management System')
@section('page-title', 'Détails de l\'Employé')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary">
        <i class="fas fa-edit"></i> Modifier
    </a>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-cog"></i> Actions
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" onclick="toggleStatus({{ $employee->id }})">
                <i class="fas fa-{{ $employee->status === 'active' ? 'pause' : 'play' }} me-2"></i>
                {{ $employee->status === 'active' ? 'Désactiver' : 'Activer' }}
            </a></li>
            <li><a class="dropdown-item" href="{{ route('salaries.create', ['employee_id' => $employee->id]) }}">
                <i class="fas fa-money-bill-wave me-2"></i>Ajouter Salaire
            </a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#" onclick="deleteEmployee({{ $employee->id }})">
                <i class="fas fa-trash me-2"></i>Supprimer
            </a></li>
        </ul>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Employee Information -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informations de l'Employé</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Informations Personnelles</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nom complet:</strong></td>
                                <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $employee->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Téléphone:</strong></td>
                                <td>{{ $employee->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Date de naissance:</strong></td>
                                <td>{{ $employee->birth_date ? $employee->birth_date->format('d/m/Y') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Numéro de sécurité sociale:</strong></td>
                                <td>{{ $employee->social_security_number ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Informations Professionnelles</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Poste:</strong></td>
                                <td>{{ $employee->position }}</td>
                            </tr>
                            <tr>
                                <td><strong>Département:</strong></td>
                                <td>{{ $employee->department ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Type d'emploi:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $employee->employment_type === 'full_time' ? 'primary' : ($employee->employment_type === 'part_time' ? 'warning' : 'info') }}">
                                        {{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Date d'embauche:</strong></td>
                                <td>{{ $employee->hire_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Salaire:</strong></td>
                                <td><strong class="text-success">{{ number_format($employee->salary, 2) }} MAD</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Statut:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($employee->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($employee->address)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary mb-2">Adresse</h6>
                        <p class="text-muted">{{ $employee->address }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Salary History -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Historique des Salaires</h6>
                <a href="{{ route('salaries.create', ['employee_id' => $employee->id]) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Ajouter
                </a>
            </div>
            <div class="card-body">
                @if($employee->salaries->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date de Paiement</th>
                                    <th>Montant</th>
                                    <th>Méthode</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employee->salaries->sortByDesc('payment_date') as $salary)
                                <tr>
                                    <td>{{ $salary->payment_date->format('d/m/Y') }}</td>
                                    <td><strong>{{ number_format($salary->amount, 2) }} MAD</strong></td>
                                    <td>{{ ucfirst($salary->payment_method) }}</td>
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucun salaire enregistré pour cet employé</p>
                        <a href="{{ route('salaries.create', ['employee_id' => $employee->id]) }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Ajouter le premier salaire
                        </a>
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
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary">{{ $employee->salaries->count() }}</h4>
                            <small class="text-muted">Paiements</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ number_format($employee->salaries->sum('amount'), 2) }} MAD</h4>
                        <small class="text-muted">Total Payé</small>
                    </div>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-info">{{ $employee->hire_date->diffInDays(now()) }} j</h4>
                            <small class="text-muted">Ancienneté</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-warning">{{ number_format($employee->salaries->avg('amount'), 2) }} MAD</h4>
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
                    <a href="{{ route('salaries.create', ['employee_id' => $employee->id]) }}" class="btn btn-outline-primary">
                        <i class="fas fa-money-bill-wave me-2"></i>Ajouter Salaire
                    </a>
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-2"></i>Modifier Employé
                    </a>
                    <button class="btn btn-outline-{{ $employee->status === 'active' ? 'secondary' : 'success' }}" 
                            onclick="toggleStatus({{ $employee->id }})">
                        <i class="fas fa-{{ $employee->status === 'active' ? 'pause' : 'play' }} me-2"></i>
                        {{ $employee->status === 'active' ? 'Désactiver' : 'Activer' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleStatus(employeeId) {
    if (confirm('Êtes-vous sûr de vouloir changer le statut de cet employé ?')) {
        fetch(`/employees/${employeeId}/change-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: document.querySelector(`button[onclick="toggleStatus(${employeeId})"]`).classList.contains('btn-outline-secondary') ? 'inactive' : 'active'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors du changement de statut');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du changement de statut');
        });
    }
}

function deleteEmployee(employeeId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet employé ? Cette action est irréversible.')) {
        fetch(`/employees/${employeeId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '/employees';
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

function deleteSalary(salaryId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce salaire ?')) {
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






