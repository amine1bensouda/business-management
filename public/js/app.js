// Gestion centralisée des suppressions et interactions
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des suppressions
    window.deleteItem = function(route, itemName = 'cet élément') {
        if (confirm(`Êtes-vous sûr de vouloir supprimer ${itemName} ?`)) {
            fetch(route, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Afficher un message de succès
                    showAlert('success', data.message || 'Élément supprimé avec succès');
                    // Recharger la page après un court délai
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('danger', data.message || 'Erreur lors de la suppression');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'Erreur lors de la suppression');
            });
        }
    };

    // Gestion des sélections multiples
    const selectAllCheckboxes = document.querySelectorAll('#selectAll');
    selectAllCheckboxes.forEach(selectAll => {
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        
        selectAll.addEventListener('change', function() {
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });

        itemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateBulkActions();
                updateSelectAll();
            });
        });
    });

    // Gestion des filtres
    const filterElements = document.querySelectorAll('.filter-element');
    filterElements.forEach(element => {
        element.addEventListener('change', applyFilters);
    });

    // Gestion des recherches
    const searchInputs = document.querySelectorAll('.search-input');
    searchInputs.forEach(input => {
        let timeout;
        input.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                applyFilters();
            }, 500);
        });
    });
});

// Fonction pour appliquer les filtres
function applyFilters() {
    const form = document.querySelector('#filterForm') || document.querySelector('form');
    if (form) {
        form.submit();
    } else {
        // Construire l'URL avec les paramètres de filtrage
        const url = new URL(window.location);
        const params = new URLSearchParams(url.search);
        
        // Effacer les anciens paramètres
        ['search', 'status', 'date_from', 'date_to', 'client_id', 'employee_id', 'carrier'].forEach(param => {
            params.delete(param);
        });
        
        // Ajouter les nouveaux paramètres
        const searchInput = document.querySelector('.search-input');
        if (searchInput && searchInput.value) {
            params.set('search', searchInput.value);
        }
        
        const statusFilter = document.querySelector('#statusFilter');
        if (statusFilter && statusFilter.value) {
            params.set('status', statusFilter.value);
        }
        
        const dateFrom = document.querySelector('#dateFrom');
        if (dateFrom && dateFrom.value) {
            params.set('date_from', dateFrom.value);
        }
        
        const dateTo = document.querySelector('#dateTo');
        if (dateTo && dateTo.value) {
            params.set('date_to', dateTo.value);
        }
        
        window.location.href = url.pathname + '?' + params.toString();
    }
}

// Fonction pour effacer les filtres
function clearFilters() {
    const filterElements = document.querySelectorAll('.filter-element, .search-input');
    filterElements.forEach(element => {
        element.value = '';
    });
    applyFilters();
}

// Fonction pour mettre à jour les actions en lot
function updateBulkActions() {
    const checkedItems = document.querySelectorAll('.item-checkbox:checked');
    const bulkActions = document.querySelectorAll('.bulk-action');
    
    bulkActions.forEach(action => {
        if (checkedItems.length > 0) {
            action.style.display = 'inline-block';
        } else {
            action.style.display = 'none';
        }
    });
}

// Fonction pour mettre à jour la case "Tout sélectionner"
function updateSelectAll() {
    const selectAllCheckboxes = document.querySelectorAll('#selectAll');
    selectAllCheckboxes.forEach(selectAll => {
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const checkedItems = document.querySelectorAll('.item-checkbox:checked');
        
        if (checkedItems.length === 0) {
            selectAll.indeterminate = false;
            selectAll.checked = false;
        } else if (checkedItems.length === itemCheckboxes.length) {
            selectAll.indeterminate = false;
            selectAll.checked = true;
        } else {
            selectAll.indeterminate = true;
        }
    });
}

// Fonction pour afficher des alertes
function showAlert(type, message) {
    const alertContainer = document.querySelector('#alertContainer') || createAlertContainer();
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    alertContainer.appendChild(alert);
    
    // Supprimer l'alerte après 5 secondes
    setTimeout(() => {
        if (alert.parentNode) {
            alert.remove();
        }
    }, 5000);
}

// Fonction pour créer un conteneur d'alertes
function createAlertContainer() {
    const container = document.createElement('div');
    container.id = 'alertContainer';
    container.style.position = 'fixed';
    container.style.top = '20px';
    container.style.right = '20px';
    container.style.zIndex = '9999';
    container.style.maxWidth = '400px';
    document.body.appendChild(container);
    return container;
}

// Fonction pour suivre une livraison
function trackDelivery(trackingNumber, carrier = 'UPS') {
    let trackingUrl;
    
    switch(carrier.toLowerCase()) {
        case 'ups':
            trackingUrl = `https://www.ups.com/track?trackingNumber=${trackingNumber}`;
            break;
        case 'fedex':
            trackingUrl = `https://www.fedex.com/fedextrack/?trknbr=${trackingNumber}`;
            break;
        case 'dhl':
            trackingUrl = `https://www.dhl.com/fr-fr/home/tracking.html?trackingNumber=${trackingNumber}`;
            break;
        default:
            trackingUrl = `https://www.google.com/search?q=${trackingNumber}`;
    }
    
    window.open(trackingUrl, '_blank');
}

// Fonction pour exporter des données
function exportData(format, type) {
    const url = new URL(window.location);
    url.pathname = `/export/${type}`;
    url.searchParams.set('format', format);
    
    // Ajouter les filtres actuels
    const searchInput = document.querySelector('.search-input');
    if (searchInput && searchInput.value) {
        url.searchParams.set('search', searchInput.value);
    }
    
    const statusFilter = document.querySelector('#statusFilter');
    if (statusFilter && statusFilter.value) {
        url.searchParams.set('status', statusFilter.value);
    }
    
    window.open(url.toString(), '_blank');
}

// Fonction pour imprimer
function printData() {
    window.print();
}

// Fonction pour rafraîchir les données
function refreshData() {
    location.reload();
}
