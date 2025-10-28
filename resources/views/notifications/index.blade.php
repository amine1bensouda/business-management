@extends('layouts.app')

@section('title', 'Notifications - Système de Gestion d\'Entreprise')
@section('page-title', 'Notifications')

@section('actions')
<div class="btn-group" role="group">
    <button class="btn btn-outline-primary" onclick="markAllAsRead()">
        <i class="fas fa-check-double"></i> Tout marquer comme lu
    </button>
    <button class="btn btn-outline-danger" onclick="deleteAllRead()">
        <i class="fas fa-trash"></i> Supprimer les lues
    </button>
    <button class="btn btn-outline-secondary" onclick="refreshNotifications()">
        <i class="fas fa-sync-alt"></i> Actualiser
    </button>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bell"></i> Notifications
                    </h6>
                    <div class="d-flex align-items-center">
                        <span class="badge badge-primary mr-2" id="unread-count">
                            {{ $notifications->where('read_at', null)->count() }} non lues
                        </span>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary" onclick="filterNotifications('all')">
                                Toutes
                            </button>
                            <button type="button" class="btn btn-outline-warning" onclick="filterNotifications('unread')">
                                Non lues
                            </button>
                            <button type="button" class="btn btn-outline-success" onclick="filterNotifications('read')">
                                Lues
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @forelse($notifications as $notification)
                <div class="notification-item border-bottom py-3 {{ $notification->read_at ? 'read' : 'unread' }}" 
                     data-notification-id="{{ $notification->id }}">
                    <div class="d-flex align-items-start">
                        <div class="notification-icon mr-3">
                            @if($notification->data['type'] ?? '' === 'success')
                                <i class="fas fa-check-circle text-success fa-lg"></i>
                            @elseif($notification->data['type'] ?? '' === 'warning')
                                <i class="fas fa-exclamation-triangle text-warning fa-lg"></i>
                            @elseif($notification->data['type'] ?? '' === 'danger')
                                <i class="fas fa-times-circle text-danger fa-lg"></i>
                            @elseif($notification->data['type'] ?? '' === 'info')
                                <i class="fas fa-info-circle text-info fa-lg"></i>
                            @else
                                <i class="fas fa-bell text-primary fa-lg"></i>
                            @endif
                        </div>
                        
                        <div class="notification-content flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 {{ $notification->read_at ? 'text-muted' : 'font-weight-bold' }}">
                                        {{ $notification->data['title'] ?? 'Notification' }}
                                    </h6>
                                    <p class="mb-2 {{ $notification->read_at ? 'text-muted' : '' }}">
                                        {{ $notification->data['message'] ?? $notification->data['body'] ?? '' }}
                                    </p>
                                    
                                    @if(isset($notification->data['data']) && is_array($notification->data['data']))
                                        <div class="notification-data">
                                            @foreach($notification->data['data'] as $key => $value)
                                                @if(is_array($value))
                                                    <small class="text-muted">
                                                        <strong>{{ ucfirst($key) }}:</strong> 
                                                        {{ implode(', ', $value) }}
                                                    </small><br>
                                                @else
                                                    <small class="text-muted">
                                                        <strong>{{ ucfirst($key) }}:</strong> {{ $value }}
                                                    </small><br>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="notification-actions ml-3">
                                    <div class="d-flex flex-column align-items-end">
                                        <small class="text-muted mb-2">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </small>
                                        
                                        <div class="btn-group btn-group-sm">
                                            @if(!$notification->read_at)
                                                <button class="btn btn-outline-primary btn-sm" 
                                                        onclick="markAsRead({{ $notification->id }})"
                                                        title="Marquer comme lu">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            @endif
                                            
                                            <button class="btn btn-outline-danger btn-sm" 
                                                    onclick="deleteNotification({{ $notification->id }})"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune notification</h5>
                    <p class="text-muted">Vous n'avez pas encore de notifications.</p>
                </div>
                @endforelse

                <!-- Pagination -->
                @if($notifications->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $notifications->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
            notification.classList.remove('unread');
            notification.classList.add('read');
            notification.querySelector('.font-weight-bold').classList.remove('font-weight-bold');
            notification.querySelector('.font-weight-bold').classList.add('text-muted');
            updateUnreadCount();
        }
    })
    .catch(error => console.error('Erreur:', error));
}

function markAllAsRead() {
    fetch('/notifications/mark-all-read', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Erreur:', error));
}

function deleteNotification(notificationId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')) {
        fetch(`/notifications/${notificationId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector(`[data-notification-id="${notificationId}"]`).remove();
                updateUnreadCount();
            }
        })
        .catch(error => console.error('Erreur:', error));
    }
}

function deleteAllRead() {
    if (confirm('Êtes-vous sûr de vouloir supprimer toutes les notifications lues ?')) {
        fetch('/notifications/delete-read', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Erreur:', error));
    }
}

function filterNotifications(filter) {
    const notifications = document.querySelectorAll('.notification-item');
    
    notifications.forEach(notification => {
        const isRead = notification.classList.contains('read');
        
        if (filter === 'all') {
            notification.style.display = 'block';
        } else if (filter === 'read' && isRead) {
            notification.style.display = 'block';
        } else if (filter === 'unread' && !isRead) {
            notification.style.display = 'block';
        } else {
            notification.style.display = 'none';
        }
    });
}

function updateUnreadCount() {
    const unreadCount = document.querySelectorAll('.notification-item.unread').length;
    document.getElementById('unread-count').textContent = `${unreadCount} non lues`;
}

function refreshNotifications() {
    location.reload();
}
</script>
@endpush

@push('styles')
<style>
.notification-item.unread {
    background-color: #f8f9fa;
    border-left: 4px solid #007bff;
}

.notification-item.read {
    opacity: 0.7;
}

.notification-icon {
    min-width: 40px;
    text-align: center;
}

.notification-content {
    min-width: 0;
}

.notification-actions {
    min-width: 120px;
}
</style>
@endpush


