@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <!-- Informations du profil -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user"></i> Mon Profil
                    </h3>
                </div>
                <div class="card-body text-center">
                    <!-- Avatar -->
                    <div class="mb-3">
                        @if($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" 
                                 alt="Avatar" 
                                 class="rounded-circle" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-3x text-white"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Informations de base -->
                    <h4>{{ $user->name }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    @if($user->phone)
                        <p class="text-muted">
                            <i class="fas fa-phone"></i> {{ $user->phone }}
                        </p>
                    @endif

                    <!-- Rôles -->
                    <div class="mb-3">
                        <h6>Rôles :</h6>
                        @foreach($user->roles as $role)
                            <span class="badge badge-primary mr-1">{{ $role->name }}</span>
                        @endforeach
                    </div>

                    <!-- Permissions -->
                    <div class="mb-3">
                        <h6>Permissions :</h6>
                        <div class="text-left">
                            @if(method_exists($user, 'getAllPermissions'))
                                @foreach($user->getAllPermissions()->take(5) as $permission)
                                    <small class="d-block text-muted">{{ $permission->name }}</small>
                                @endforeach
                                @if($user->getAllPermissions()->count() > 5)
                                    <small class="text-muted">... et {{ $user->getAllPermissions()->count() - 5 }} autres</small>
                                @endif
                            @else
                                <small class="text-muted">Permissions non disponibles</small>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="btn-group-vertical w-100">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary mb-2">
                            <i class="fas fa-edit"></i> Modifier le profil
                        </a>
                        <a href="{{ route('profile.preferences') }}" class="btn btn-outline-primary mb-2">
                            <i class="fas fa-cog"></i> Préférences
                        </a>
                        <a href="{{ route('profile.activity') }}" class="btn btn-outline-info mb-2">
                            <i class="fas fa-history"></i> Activité
                        </a>
                        <a href="{{ route('profile.export') }}" class="btn btn-outline-success mb-2">
                            <i class="fas fa-download"></i> Exporter mes données
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <!-- Statistiques du profil -->
            <div class="row mb-4">
                <div class="col-md-4">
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

                <div class="col-md-4">
                    <div class="card bg-success text-white">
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

                                <div class="col-md-4">
                                    <div class="card bg-info text-white">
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

            <!-- Informations détaillées -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i> Informations détaillées
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informations de base</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Nom complet :</strong></td>
                                    <td>{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email :</strong></td>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Téléphone :</strong></td>
                                    <td>{{ $user->phone ?? 'Non renseigné' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Statut :</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">
                                            {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Informations système</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Membre depuis :</strong></td>
                                    <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Dernière connexion :</strong></td>
                                    <td>{{ $user->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Dernière mise à jour :</strong></td>
                                    <td>{{ $user->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>ID utilisateur :</strong></td>
                                    <td><code>{{ $user->id }}</code></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Préférences -->
            @if($user->preferences)
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-cog"></i> Préférences
                        </h3>
                    </div>
                    <div class="card-body">
                        @php
                            $preferences = json_decode($user->preferences, true);
                        @endphp
                        @if($preferences)
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Langue :</strong> {{ $preferences['language'] ?? 'Non défini' }}</p>
                                    <p><strong>Fuseau horaire :</strong> {{ $preferences['timezone'] ?? 'Non défini' }}</p>
                                    <p><strong>Format de date :</strong> {{ $preferences['date_format'] ?? 'Non défini' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Format d'heure :</strong> {{ $preferences['time_format'] ?? 'Non défini' }}</p>
                                    <p><strong>Devise :</strong> {{ $preferences['currency'] ?? 'Non défini' }}</p>
                                    <p><strong>Notifications :</strong> 
                                        @if(isset($preferences['notifications']))
                                            {{ implode(', ', array_keys(array_filter($preferences['notifications']))) }}
                                        @else
                                            Non configurées
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
