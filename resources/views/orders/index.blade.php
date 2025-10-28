@extends('layouts.app')

@section('title', 'Commandes')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">
                    <i class="fas fa-shopping-cart mr-2"></i>
                    Gestion des Commandes
                </h1>
                <div class="btn-group">
                    <a href="{{ route('orders.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i>
                        Nouvelle Commande
                    </a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-upload mr-1"></i>
                        Importer
                    </button>
                    <div class="btn-group" role="group">
                        <a href="{{ route('exports.orders.excel') }}" class="btn btn-outline-success">
                            <i class="fas fa-file-excel mr-1"></i>
                            Excel
                        </a>
                        <a href="{{ route('exports.orders.pdf') }}" class="btn btn-outline-danger">
                            <i class="fas fa-file-pdf mr-1"></i>
                            PDF
                        </a>
                    </div>
                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#bulkActionModal" id="bulkActionBtn" disabled>
                        <i class="fas fa-tasks mr-1"></i>
                        Actions en lot
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['total'] }}</h4>
                            <p class="card-text">Total</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-shopping-cart fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['pending'] }}</h4>
                            <p class="card-text">En attente</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['in_progress'] }}</h4>
                            <p class="card-text">En cours</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-cogs fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['completed'] }}</h4>
                            <p class="card-text">Terminées</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $stats['cancelled'] }}</h4>
                            <p class="card-text">Annulées</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ money($stats['total_amount'], 0) }}</h4>
                            <p class="card-text">Montant total</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-euro-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et Recherche -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('orders.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Recherche</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Numéro, client...">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Tous les statuts</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="client_id" class="form-label">Client</label>
                            <select class="form-select" id="client_id" name="client_id">
                                <option value="">Tous les clients</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label">Date début</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label">Date fin</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" 
                                   value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-1">
                            <label for="sort_by" class="form-label">Trier par</label>
                            <select class="form-select" id="sort_by" name="sort_by">
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date</option>
                                <option value="order_number" {{ request('sort_by') == 'order_number' ? 'selected' : '' }}>Numéro</option>
                                <option value="total" {{ request('sort_by') == 'total' ? 'selected' : '' }}>Montant</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-1"></i>
                                Filtrer
                            </button>
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-1"></i>
                                Effacer
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des commandes -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Liste des Commandes ({{ $orders->total() }})
                    </h5>
                </div>
                <div class="card-body">
                    @if($orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="selectAllOrders" onchange="toggleAllOrderCheckboxes()">
                                        </th>
                                        <th>Numéro</th>
                                        <th>Client</th>
                                        <th>Date commande</th>
                                        <th>Date livraison</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" class="order-checkbox">
                                            </td>
                                            <td>
                                                <strong>{{ $order->order_number }}</strong>
                                                @if($order->quote)
                                                    <br><small class="text-muted">Devis: {{ $order->quote->quote_number }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $order->client->name }}</strong>
                                                    <br><small class="text-muted">{{ $order->client->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                {{ $order->order_date->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $order->delivery_date < now() && $order->status != 'completed' ? 'danger' : 'success' }}">
                                                    {{ $order->delivery_date->format('d/m/Y') }}
                                                </span>
                                                @if($order->delivery_date < now() && $order->status != 'completed')
                                                    <br><small class="text-danger">En retard</small>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ money($order->total) }}</strong>
                                            </td>
                                            <td>
                                                @switch($order->status)
                                                    @case('pending')
                                                        <span class="badge badge-warning">En attente</span>
                                                        @break
                                                    @case('in_progress')
                                                        <span class="badge badge-info">En cours</span>
                                                        @break
                                                    @case('completed')
                                                        <span class="badge badge-success">Terminée</span>
                                                        @break
                                                    @case('cancelled')
                                                        <span class="badge badge-danger">Annulée</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-info" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-primary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('exports.order.pdf', $order) }}" class="btn btn-outline-danger" title="Exporter en PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                    @if($order->status === 'pending')
                                                        <form action="{{ route('orders.change-status', $order) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="status" value="in_progress">
                                                            <button type="submit" class="btn btn-outline-warning" title="Commencer le traitement">
                                                                <i class="fas fa-play"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    @if($order->status !== 'completed' && $order->status !== 'cancelled')
                                                        <form action="{{ route('orders.mark-as-completed', $order) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-success" title="Marquer comme terminée">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $orders->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Aucune commande trouvée</h4>
                            <p class="text-muted">
                                @if(request()->hasAny(['search', 'status', 'client_id', 'date_from', 'date_to']))
                                    Aucune commande ne correspond à vos critères de recherche.
                                @else
                                    Commencez par créer votre première commande.
                                @endif
                            </p>
                            <a href="{{ route('orders.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i>
                                Créer une Commande
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Actions en lot -->
<div class="modal fade" id="bulkActionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Actions en lot</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="bulkActionForm">
                    <div class="mb-3">
                        <label class="form-label">Action à effectuer</label>
                        <select class="form-select" name="action" required>
                            <option value="">Sélectionner une action</option>
                            <option value="change_status">Changer le statut</option>
                            <option value="mark_completed">Marquer comme terminées</option>
                            <option value="delete">Supprimer</option>
                            <option value="export">Exporter</option>
                        </select>
                    </div>
                    <div class="mb-3" id="statusField" style="display: none;">
                        <label class="form-label">Nouveau statut</label>
                        <select class="form-select" name="new_status">
                            <option value="pending">En attente</option>
                            <option value="in_progress">En cours</option>
                            <option value="completed">Terminée</option>
                            <option value="cancelled">Annulée</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="executeBulkAction()">Exécuter</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Importer des commandes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('orders.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Fichier Excel</label>
                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls" required>
                        <div class="form-text">Format accepté : Excel (.xlsx, .xls)</div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="skip_errors" id="skipErrors">
                            <label class="form-check-label" for="skipErrors">
                                Ignorer les erreurs et continuer l'import
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="document.querySelector('#importModal form').submit()">Importer</button>
            </div>
        </div>
    </div>
</div>

<script>
// Gestion des checkboxes pour les actions en lot
function toggleAllOrderCheckboxes() {
    const selectAll = document.getElementById('selectAllOrders');
    const checkboxes = document.querySelectorAll('.order-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActionButton();
}

function updateBulkActionButton() {
    const checkboxes = document.querySelectorAll('.order-checkbox:checked');
    const bulkBtn = document.getElementById('bulkActionBtn');
    
    if (checkboxes.length > 0) {
        bulkBtn.disabled = false;
        bulkBtn.textContent = `Actions en lot (${checkboxes.length})`;
    } else {
        bulkBtn.disabled = true;
        bulkBtn.textContent = 'Actions en lot';
    }
}

// Gestion de l'action sélectionnée
document.querySelector('select[name="action"]').addEventListener('change', function() {
    const statusField = document.getElementById('statusField');
    if (this.value === 'change_status') {
        statusField.style.display = 'block';
    } else {
        statusField.style.display = 'none';
    }
});

// Exécution de l'action en lot
function executeBulkAction() {
    const form = document.getElementById('bulkActionForm');
    const action = form.action.value;
    const selectedOrders = Array.from(document.querySelectorAll('.order-checkbox:checked')).map(cb => cb.value);
    
    if (selectedOrders.length === 0) {
        alert('Veuillez sélectionner au moins une commande.');
        return;
    }
    
    if (action === 'delete') {
        if (!confirm(`Êtes-vous sûr de vouloir supprimer ${selectedOrders.length} commandes ?`)) {
            return;
        }
    }
    
    // Créer un formulaire pour l'action en lot
    const bulkForm = document.createElement('form');
    bulkForm.method = 'POST';
    bulkForm.action = '{{ route("orders.bulk-action") }}';
    
    // Ajouter le token CSRF
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    bulkForm.appendChild(csrfToken);
    
    // Ajouter l'action
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = action;
    bulkForm.appendChild(actionInput);
    
    // Ajouter les IDs des commandes sélectionnées
    selectedOrders.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'order_ids[]';
        input.value = id;
        bulkForm.appendChild(input);
    });
    
    // Ajouter le nouveau statut si nécessaire
    if (action === 'change_status') {
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'new_status';
        statusInput.value = form.new_status.value;
        bulkForm.appendChild(statusInput);
    }
    
    document.body.appendChild(bulkForm);
    bulkForm.submit();
}

// Écouter les changements sur les checkboxes individuelles
document.querySelectorAll('.order-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateBulkActionButton);
});
</script>
@endsection



