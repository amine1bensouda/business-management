@extends('layouts.app')

@section('title', 'Règles de Prix')
@section('page-title', 'Règles de Prix')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tags mr-2"></i>
                        Gestion des Règles de Prix
                    </h5>
                    @can('create_products')
                        <a href="{{ route('pricing-rules.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus mr-1"></i>
                            Nouvelle Règle
                        </a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <!-- Filtres -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select" id="typeFilter">
                            <option value="">Tous les types</option>
                            <option value="percentage">Pourcentage</option>
                            <option value="fixed_amount">Montant fixe</option>
                            <option value="bulk_discount">Remise volume</option>
                            <option value="category_discount">Remise catégorie</option>
                            <option value="client_discount">Remise client</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="statusFilter">
                            <option value="">Tous les statuts</option>
                            <option value="active">Actives</option>
                            <option value="inactive">Inactives</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="validityFilter">
                            <option value="">Toutes les validités</option>
                            <option value="valid">Valides</option>
                            <option value="expired">Expirées</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-primary" onclick="applyFilters()">
                            <i class="fas fa-filter mr-1"></i>
                            Filtrer
                        </button>
                    </div>
                </div>

                @if($rules->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Type</th>
                                    <th>Valeur</th>
                                    <th>Conditions</th>
                                    <th>Période</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rules as $rule)
                                    <tr>
                                        <td>
                                            <strong>{{ $rule->name }}</strong>
                                            @if($rule->description)
                                                <br><small class="text-muted">{{ Str::limit($rule->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $rule->type === 'percentage' ? 'primary' : ($rule->type === 'fixed_amount' ? 'success' : 'info') }}">
                                                {{ ucfirst(str_replace('_', ' ', $rule->type)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $rule->formatted_value }}</strong>
                                            @if($rule->minimum_amount)
                                                <br><small class="text-muted">Min: {{ number_format($rule->minimum_amount, 2) }} MAD</small>
                                            @endif
                                            @if($rule->minimum_quantity)
                                                <br><small class="text-muted">Qty: {{ $rule->minimum_quantity }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rule->conditions)
                                                @foreach($rule->conditions as $key => $value)
                                                    <small class="d-block">
                                                        <strong>{{ ucfirst($key) }}:</strong> {{ $value }}
                                                    </small>
                                                @endforeach
                                            @else
                                                <span class="text-muted">Aucune</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rule->start_date || $rule->end_date)
                                                <small>
                                                    @if($rule->start_date)
                                                        Début: {{ $rule->start_date->format('d/m/Y') }}<br>
                                                    @endif
                                                    @if($rule->end_date)
                                                        Fin: {{ $rule->end_date->format('d/m/Y') }}
                                                    @endif
                                                </small>
                                            @else
                                                <span class="text-muted">Permanente</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($rule->is_valid)
                                                    <span class="badge badge-success">Valide</span>
                                                @else
                                                    <span class="badge badge-{{ $rule->is_active ? 'warning' : 'secondary' }}">
                                                        {{ $rule->is_active ? 'Invalide' : 'Inactive' }}
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                @can('view_reports')
                                                    <a href="{{ route('pricing-rules.show', $rule) }}" class="btn btn-outline-info" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @endcan
                                                @can('edit_products')
                                                    <a href="{{ route('pricing-rules.edit', $rule) }}" class="btn btn-outline-primary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endcan
                                                @can('edit_products')
                                                    <form action="{{ route('pricing-rules.toggle-status', $rule) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-{{ $rule->is_active ? 'warning' : 'success' }}" 
                                                                title="{{ $rule->is_active ? 'Désactiver' : 'Activer' }}">
                                                            <i class="fas fa-{{ $rule->is_active ? 'pause' : 'play' }}"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                                @can('delete_products')
                                                    <form action="{{ route('pricing-rules.destroy', $rule) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette règle ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $rules->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune règle de prix</h5>
                        <p class="text-muted">Commencez par créer votre première règle de prix.</p>
                        @can('create_products')
                            <a href="{{ route('pricing-rules.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i>
                                Créer une Règle
                            </a>
                        @endcan
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function applyFilters() {
    const type = document.getElementById('typeFilter').value;
    const status = document.getElementById('statusFilter').value;
    const validity = document.getElementById('validityFilter').value;
    
    const params = new URLSearchParams();
    if (type) params.append('type', type);
    if (status) params.append('status', status);
    if (validity) params.append('validity', validity);
    
    window.location.href = '{{ route("pricing-rules.index") }}?' + params.toString();
}
</script>
@endsection






