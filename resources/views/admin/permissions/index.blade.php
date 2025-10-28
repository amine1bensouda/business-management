@extends('layouts.app')

@section('title', 'Gestion des Permissions')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-key text-primary"></i> Gestion des Permissions
        </h1>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="toggleFilters()">
                <i class="fas fa-filter"></i> Filtres
            </button>
            <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvelle Permission
            </a>
        </div>
    </div>

    <!-- Filtres (masqués par défaut) -->
    <div class="card shadow mb-4" id="filtersCard" style="display: none;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-search"></i> Filtres de recherche
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.permissions') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="search">Rechercher</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Nom ou description...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="role_filter">Rôle</label>
                            <select class="form-control" id="role_filter" name="role_filter">
                                <option value="">Tous les rôles</option>
                                @foreach(\App\Models\Role::all() as $role)
                                    <option value="{{ $role->id }}" {{ request('role_filter') == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="sort_by">Trier par</label>
                            <select class="form-control" id="sort_by" name="sort_by">
                                <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nom</option>
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date de création</option>
                                <option value="roles_count" {{ request('sort_by') == 'roles_count' ? 'selected' : '' }}>Nombre de rôles</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('admin.permissions') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total des Permissions
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $permissions->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-key fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Permissions Actives
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $permissions->where('roles_count', '>', 0)->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Permissions Inutilisées
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $permissions->where('roles_count', '=', 0)->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total des Rôles
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Role::count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des permissions -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> Liste des Permissions
            </h6>
            <div class="d-flex align-items-center">
                <span class="text-muted mr-3">
                    {{ $permissions->firstItem() ?? 0 }} à {{ $permissions->lastItem() ?? 0 }} sur {{ $permissions->total() }} résultats
                </span>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-primary" onclick="changeView('table')">
                        <i class="fas fa-table"></i>
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="changeView('cards')">
                        <i class="fas fa-th-large"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Vue tableau -->
            <div id="tableView" class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" 
                                   class="text-decoration-none">
                                    Nom <i class="fas fa-sort"></i>
                                </a>
                            </th>
                            <th>Description</th>
                            <th>Rôles</th>
                            <th>Créé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $permission)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-key text-primary mr-2"></i>
                                    <strong>{{ $permission->name }}</strong>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">{{ $permission->description ?? 'Aucune description' }}</span>
                            </td>
                            <td>
                                @if($permission->roles->count() > 0)
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($permission->roles->take(2) as $role)
                                            <span class="badge badge-primary">{{ $role->name }}</span>
                                        @endforeach
                                        @if($permission->roles->count() > 2)
                                            <span class="badge badge-secondary">+{{ $permission->roles->count() - 2 }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="badge badge-warning">Aucun rôle</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ $permission->created_at->format('d/m/Y') }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.permissions.edit', $permission) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($permission->roles->count() == 0)
                                        <form action="{{ route('admin.permissions.destroy', $permission) }}" method="POST" class="d-inline" 
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette permission ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-outline-secondary" title="Impossible de supprimer - Permission assignée" disabled>
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p class="h5">Aucune permission trouvée</p>
                                    <p>Commencez par créer votre première permission.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Vue cartes (masquée par défaut) -->
            <div id="cardsView" style="display: none;">
                <div class="row">
                    @foreach($permissions as $permission)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-key text-primary mr-1"></i>
                                        {{ $permission->name }}
                                    </h6>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.permissions.edit', $permission) }}" 
                                           class="btn btn-outline-primary btn-sm" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($permission->roles->count() == 0)
                                            <form action="{{ route('admin.permissions.destroy', $permission) }}" method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette permission ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-outline-secondary btn-sm" title="Impossible de supprimer" disabled>
                                                <i class="fas fa-lock"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <p class="card-text text-muted small">
                                    {{ $permission->description ?? 'Aucune description' }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($permission->roles->count() > 0)
                                            <span class="badge badge-primary">{{ $permission->roles->count() }} rôle(s)</span>
                                        @else
                                            <span class="badge badge-warning">Aucun rôle</span>
                                        @endif
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        {{ $permission->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Pagination améliorée -->
            <div class="d-flex justify-content-center mt-4">
                {{ $permissions->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>

<script>
function toggleFilters() {
    const filtersCard = document.getElementById('filtersCard');
    filtersCard.style.display = filtersCard.style.display === 'none' ? 'block' : 'none';
}

function changeView(view) {
    const tableView = document.getElementById('tableView');
    const cardsView = document.getElementById('cardsView');
    
    if (view === 'table') {
        tableView.style.display = 'block';
        cardsView.style.display = 'none';
    } else {
        tableView.style.display = 'none';
        cardsView.style.display = 'block';
    }
}
</script>
@endsection

