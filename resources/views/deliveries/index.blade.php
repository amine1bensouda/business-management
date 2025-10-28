@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-truck"></i>
                        Gestion des Livraisons
                    </h3>
                    <div>
                        <a href="{{ route('deliveries.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Nouvelle Livraison
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Filtres -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-select" id="statusFilter">
                                <option value="">Tous les statuts</option>
                                <option value="pending">En attente</option>
                                <option value="in_transit">En transit</option>
                                <option value="delivered">Livré</option>
                                <option value="failed">Échec</option>
                                <option value="returned">Retourné</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control" id="dateFrom" placeholder="Date de début">
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control" id="dateTo" placeholder="Date de fin">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                <i class="fas fa-times"></i>
                                Effacer
                            </button>
                        </div>
                    </div>

                    <!-- Tableau des livraisons -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="deliveriesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                    </th>
                                    <th>Numéro</th>
                                    <th>Client</th>
                                    <th>Commande</th>
                                    <th>Date livraison</th>
                                    <th>Statut</th>
                                    <th>Transporteur</th>
                                    <th>Suivi</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deliveries as $delivery)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input delivery-checkbox" value="{{ $delivery->id }}">
                                    </td>
                                    <td>
                                        <strong>{{ $delivery->delivery_number }}</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $delivery->client->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $delivery->client->email }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $delivery->order_id) }}" class="text-primary">
                                            {{ $delivery->order->order_number ?? 'N/A' }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary text-white">
                                            {{ $delivery->delivery_date->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $statusInfo = get_status_label($delivery->status, 'delivery');
                                        @endphp
                                        <span class="badge bg-{{ $statusInfo['color'] }} text-white">
                                            {{ $statusInfo['label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-dark">{{ $delivery->carrier ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if($delivery->tracking_number)
                                            <a href="#" class="text-decoration-none" onclick="trackDelivery('{{ $delivery->tracking_number }}')">
                                                <span class="text-primary">{{ $delivery->tracking_number }}</span>
                                            </a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('deliveries.show', $delivery->id) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('deliveries.edit', $delivery->id) }}" 
                                               class="btn btn-sm btn-outline-warning" 
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteDelivery({{ $delivery->id }})"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-truck fa-3x mb-3"></i>
                                            <p>Aucune livraison trouvée</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($deliveries->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $deliveries->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer cette livraison ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Supprimer</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sélection multiple
    const selectAllCheckbox = document.getElementById('selectAll');
    const deliveryCheckboxes = document.querySelectorAll('.delivery-checkbox');
    
    selectAllCheckbox.addEventListener('change', function() {
        deliveryCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Filtres
    const statusFilter = document.getElementById('statusFilter');
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    
    [statusFilter, dateFrom, dateTo].forEach(element => {
        element.addEventListener('change', applyFilters);
    });
});

function clearFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('dateFrom').value = '';
    document.getElementById('dateTo').value = '';
    applyFilters();
}

function applyFilters() {
    const status = document.getElementById('statusFilter').value;
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    // Construire l'URL avec les paramètres de filtrage
    const url = new URL(window.location);
    url.searchParams.delete('status');
    url.searchParams.delete('date_from');
    url.searchParams.delete('date_to');
    
    if (status) url.searchParams.set('status', status);
    if (dateFrom) url.searchParams.set('date_from', dateFrom);
    if (dateTo) url.searchParams.set('date_to', dateTo);
    
    window.location.href = url.toString();
}

function deleteDelivery(deliveryId) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
    
    document.getElementById('confirmDelete').onclick = function() {
        fetch(`/deliveries/${deliveryId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la suppression');
        });
        
        modal.hide();
    };
}

function trackDelivery(trackingNumber) {
    // Ouvrir le suivi dans un nouvel onglet
    window.open(`https://www.ups.com/track?trackingNumber=${trackingNumber}`, '_blank');
}
</script>
@endsection