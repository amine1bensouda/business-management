@extends('layouts.app')

@section('title', 'Mon activité')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i> Mon activité
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Statistiques d'activité -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $user->created_at->diffInDays(now()) }}</h4>
                                            <p class="mb-0">Jours d'activité</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-calendar fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $activities->count() }}</h4>
                                            <p class="mb-0">Actions récentes</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-mouse-pointer fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $user->roles->count() }}</h4>
                                            <p class="mb-0">Rôles assignés</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-user-tag fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ method_exists($user, 'getAllPermissions') ? $user->getAllPermissions()->count() : 0 }}</h4>
                                            <p class="mb-0">Permissions</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-key fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Historique des activités -->
                    <div class="row">
                        <div class="col-12">
                            <h5>Historique des activités</h5>
                            <div class="timeline">
                                @forelse($activities as $activity)
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-primary"></div>
                                        <div class="timeline-content">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <h6 class="mb-1">{{ $activity['action'] }}</h6>
                                                            <p class="text-muted mb-1">{{ $activity['description'] }}</p>
                                                            @if(isset($activity['ip_address']))
                                                                <small class="text-muted">
                                                                    <i class="fas fa-globe"></i> {{ $activity['ip_address'] }}
                                                                </small>
                                                            @endif
                                                        </div>
                                                        <div class="text-right">
                                                            <small class="text-muted">
                                                                {{ $activity['created_at']->format('d/m/Y H:i') }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4">
                                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Aucune activité enregistrée</h5>
                                        <p class="text-muted">Vos actions seront enregistrées ici.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Informations de connexion -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Informations de connexion</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Adresse IP actuelle :</strong></td>
                                            <td>{{ request()->ip() }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Navigateur :</strong></td>
                                            <td>{{ request()->userAgent() }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Dernière connexion :</strong></td>
                                            <td>{{ $user->updated_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Membre depuis :</strong></td>
                                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Rôles et permissions</h5>
                                </div>
                                <div class="card-body">
                                    <h6>Rôles :</h6>
                                    @foreach($user->roles as $role)
                                        <span class="badge badge-primary mr-1 mb-1">{{ $role->name }}</span>
                                    @endforeach

                                    <h6 class="mt-3">Permissions :</h6>
                                    <div class="text-muted">
                                        @if(method_exists($user, 'getAllPermissions'))
                                            @foreach($user->getAllPermissions()->take(10) as $permission)
                                                <small class="d-block">{{ $permission->name }}</small>
                                            @endforeach
                                            @if($user->getAllPermissions()->count() > 10)
                                                <small class="text-muted">... et {{ $user->getAllPermissions()->count() - 10 }} autres</small>
                                            @endif
                                        @else
                                            <small class="text-muted">Permissions non disponibles</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 10px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 3px solid #fff;
    box-shadow: 0 0 0 3px #dee2e6;
}

.timeline-content {
    margin-left: 20px;
}
</style>
@endsection



