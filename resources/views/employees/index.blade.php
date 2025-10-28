@extends('layouts.app')

@section('title', 'Employés - Business Management System')
@section('page-title', 'Gestion des Employés')

@section('actions')
<div class="btn-group" role="group">
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouvel Employé
    </a>
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-download"></i> Exports
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('exports.employees.pdf') }}"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
            <li><a class="dropdown-item" href="{{ route('exports.employees.excel') }}"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
        </ul>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Liste des Employés</h6>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select" id="statusFilter">
                            <option value="">Tous les statuts</option>
                            <option value="active">Actif</option>
                            <option value="inactive">Inactif</option>
                            <option value="terminated">Terminé</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="departmentFilter">
                            <option value="">Tous les départements</option>
                            <option value="IT">IT</option>
                            <option value="Sales">Ventes</option>
                            <option value="Marketing">Marketing</option>
                            <option value="HR">RH</option>
                            <option value="Finance">Finance</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="employmentTypeFilter">
                            <option value="">Tous les types</option>
                            <option value="full_time">Temps plein</option>
                            <option value="part_time">Temps partiel</option>
                            <option value="contract">Contrat</option>
                            <option value="intern">Stagiaire</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="searchInput" placeholder="Rechercher...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="employeesTable">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Poste</th>
                                <th>Département</th>
                                <th>Salaire</th>
                                <th>Type</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="text-white fw-bold">{{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $employee->first_name }} {{ $employee->last_name }}</h6>
                                            <small class="text-muted">{{ $employee->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->position }}</td>
                                <td>{{ $employee->department ?? 'N/A' }}</td>
                                <td>{{ number_format($employee->salary, 2) }} MAD</td>
                                <td>
                                    <span class="badge bg-{{ $employee->employment_type === 'full_time' ? 'primary' : ($employee->employment_type === 'part_time' ? 'warning' : 'info') }}">
                                        {{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($employee->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-{{ $employee->status === 'active' ? 'secondary' : 'success' }}" 
                                                onclick="toggleStatus({{ $employee->id }})" 
                                                title="{{ $employee->status === 'active' ? 'Désactiver' : 'Activer' }}">
                                            <i class="fas fa-{{ $employee->status === 'active' ? 'pause' : 'play' }}"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="deleteEmployee({{ $employee->id }})" 
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Aucun employé trouvé</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        Affichage de {{ $employees->firstItem() }} à {{ $employees->lastItem() }} sur {{ $employees->total() }} employés
                    </div>
                    <div>
                        {{ $employees->links() }}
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Employés</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $employees->total() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-white"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Actifs</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $employees->where('status', 'active')->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-check fa-2x text-white"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Inactifs</div>
                        <div class="h5 mb-0 font-weight-bold">{{ $employees->where('status', 'inactive')->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-times fa-2x text-white"></i>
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
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Coût Total</div>
                        <div class="h5 mb-0 font-weight-bold">{{ number_format($employees->where('status', 'active')->sum('salary'), 2) }} MAD</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-euro-sign fa-2x text-white"></i>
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
document.getElementById('statusFilter').addEventListener('change', filterTable);
document.getElementById('departmentFilter').addEventListener('change', filterTable);
document.getElementById('employmentTypeFilter').addEventListener('change', filterTable);
document.getElementById('searchInput').addEventListener('input', filterTable);

function filterTable() {
    const status = document.getElementById('statusFilter').value;
    const department = document.getElementById('departmentFilter').value;
    const employmentType = document.getElementById('employmentTypeFilter').value;
    const search = document.getElementById('searchInput').value.toLowerCase();
    
    const rows = document.querySelectorAll('#employeesTable tbody tr');
    
    rows.forEach(row => {
        const statusCell = row.cells[6].textContent.toLowerCase();
        const departmentCell = row.cells[3].textContent.toLowerCase();
        const employmentTypeCell = row.cells[5].textContent.toLowerCase();
        const searchText = row.textContent.toLowerCase();
        
        const statusMatch = !status || statusCell.includes(status);
        const departmentMatch = !department || departmentCell.includes(department.toLowerCase());
        const employmentTypeMatch = !employmentType || employmentTypeCell.includes(employmentType.toLowerCase());
        const searchMatch = !search || searchText.includes(search);
        
        row.style.display = (statusMatch && departmentMatch && employmentTypeMatch && searchMatch) ? '' : 'none';
    });
}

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






