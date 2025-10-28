@extends('layouts.app')

@section('title', 'Devis')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">
                    <i class="fas fa-file-invoice mr-2"></i>
                    Gestion des Devis
                </h1>
                <div class="btn-group">
                    <a href="{{ route('quotes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i>
                        Nouveau Devis
                    </a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-upload mr-1"></i>
                        Importer
                    </button>
                    <div class="btn-group" role="group">
                        <a href="{{ route('exports.quotes.excel') }}" class="btn btn-outline-success">
                            <i class="fas fa-file-excel mr-1"></i>
                            Excel
                        </a>
                        <a href="{{ route('exports.quotes.pdf') }}" class="btn btn-outline-danger">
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
                            <i class="fas fa-file-invoice fa-2x"></i>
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
                            <h4 class="card-title">{{ $stats['draft'] }}</h4>
                            <p class="card-text">Brouillons</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-edit fa-2x"></i>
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
                            <h4 class="card-title">{{ $stats['sent'] }}</h4>
                            <p class="card-text">Envoyés</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-paper-plane fa-2x"></i>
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
                            <h4 class="card-title">{{ $stats['accepted'] }}</h4>
                            <p class="card-text">Acceptés</p>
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
                            <h4 class="card-title">{{ $stats['rejected'] }}</h4>
                            <p class="card-text">Rejetés</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times fa-2x"></i>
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
                            <h4 class="card-title">{{ $stats['expired'] }}</h4>
                            <p class="card-text">Expirés</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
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
                    <form method="GET" action="{{ route('quotes.index') }}" class="row g-3">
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
                                <option value="quote_number" {{ request('sort_by') == 'quote_number' ? 'selected' : '' }}>Numéro</option>
                                <option value="total" {{ request('sort_by') == 'total' ? 'selected' : '' }}>Montant</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-1"></i>
                                Filtrer
                            </button>
                            <a href="{{ route('quotes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-1"></i>
                                Effacer
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des devis -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Liste des Devis ({{ $quotes->total() }})
                    </h5>
                </div>
                <div class="card-body">
                    @if($quotes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="selectAllQuotes" onchange="toggleAllQuoteCheckboxes()">
                                        </th>
                                        <th>Numéro</th>
                                        <th>Client</th>
                                        <th>Date</th>
                                        <th>Validité</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($quotes as $quote)
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="quote_ids[]" value="{{ $quote->id }}" class="quote-checkbox">
                                            </td>
                                            <td>
                                                <strong>{{ $quote->quote_number }}</strong>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $quote->client->name }}</strong>
                                                    <br><small class="text-muted">{{ $quote->client->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                {{ $quote->quote_date->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $quote->validity_date < now() ? 'danger' : 'success' }}">
                                                    {{ $quote->validity_date->format('d/m/Y') }}
                                                </span>
                                                @if($quote->validity_date < now())
                                                    <br><small class="text-danger">Expiré</small>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ money($quote->total) }}</strong>
                                                <br><small class="text-muted">HT: {{ money($quote->subtotal) }}</small>
                                            </td>
                                            <td>
                                                @switch($quote->status)
                                                    @case('draft')
                                                        <span class="badge badge-secondary">Brouillon</span>
                                                        @break
                                                    @case('sent')
                                                        <span class="badge badge-info">Envoyé</span>
                                                        @break
                                                    @case('accepted')
                                                        <span class="badge badge-success">Accepté</span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="badge badge-danger">Rejeté</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('quotes.show', $quote) }}" class="btn btn-outline-info" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('quotes.edit', $quote) }}" class="btn btn-outline-primary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('exports.quote.pdf', $quote) }}" class="btn btn-outline-danger" title="Exporter en PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                    @if($quote->status === 'draft')
                                                        <form action="{{ route('quotes.change-status', $quote) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="status" value="sent">
                                                            <button type="submit" class="btn btn-outline-success" title="Envoyer">
                                                                <i class="fas fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    @if($quote->status === 'accepted')
                                                        <a href="{{ route('quotes.convert-to-invoice', $quote) }}" class="btn btn-outline-success" title="Convertir en facture">
                                                            <i class="fas fa-file-invoice-dollar"></i>
                                                        </a>
                                                    @endif
                                                    <form action="{{ route('quotes.destroy', $quote) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce devis ?')">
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
                            {{ $quotes->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Aucun devis trouvé</h4>
                            <p class="text-muted">
                                @if(request()->hasAny(['search', 'status', 'client_id', 'date_from', 'date_to']))
                                    Aucun devis ne correspond à vos critères de recherche.
                                @else
                                    Commencez par créer votre premier devis.
                                @endif
                            </p>
                            <a href="{{ route('quotes.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i>
                                Créer un Devis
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
                            <option value="delete">Supprimer</option>
                            <option value="export">Exporter</option>
                        </select>
                    </div>
                    <div class="mb-3" id="statusField" style="display: none;">
                        <label class="form-label">Nouveau statut</label>
                        <select class="form-select" name="new_status">
                            <option value="draft">Brouillon</option>
                            <option value="sent">Envoyé</option>
                            <option value="accepted">Accepté</option>
                            <option value="rejected">Rejeté</option>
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
                <h5 class="modal-title">Importer des devis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('quotes.import') }}" method="POST" enctype="multipart/form-data">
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
function toggleAllQuoteCheckboxes() {
    const selectAll = document.getElementById('selectAllQuotes');
    const checkboxes = document.querySelectorAll('.quote-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActionButton();
}

function updateBulkActionButton() {
    const checkboxes = document.querySelectorAll('.quote-checkbox:checked');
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
    const selectedQuotes = Array.from(document.querySelectorAll('.quote-checkbox:checked')).map(cb => cb.value);
    
    if (selectedQuotes.length === 0) {
        alert('Veuillez sélectionner au moins un devis.');
        return;
    }
    
    if (action === 'delete') {
        if (!confirm(`Êtes-vous sûr de vouloir supprimer ${selectedQuotes.length} devis ?`)) {
            return;
        }
    }
    
    // Créer un formulaire pour l'action en lot
    const bulkForm = document.createElement('form');
    bulkForm.method = 'POST';
    bulkForm.action = '{{ route("quotes.bulk-action") }}';
    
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
    
    // Ajouter les IDs des devis sélectionnés
    selectedQuotes.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'quote_ids[]';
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
document.querySelectorAll('.quote-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateBulkActionButton);
});
</script>
@endsection



