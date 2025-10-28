@extends('layouts.app')

@section('title', 'Paramètres de sécurité')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <!-- Menu des paramètres -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cog"></i> Paramètres
                    </h3>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('settings.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-info-circle"></i> Général
                    </a>
                    <a href="{{ route('settings.company') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-building"></i> Entreprise
                    </a>
                    <a href="{{ route('settings.notifications') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-bell"></i> Notifications
                    </a>
                    <a href="{{ route('settings.security') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-shield-alt"></i> Sécurité
                    </a>
                    <a href="{{ route('settings.backup') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-database"></i> Sauvegarde
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt"></i> Paramètres de sécurité
                    </h3>
                </div>

                <form action="{{ route('settings.update-security') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <!-- Politique des mots de passe -->
                        <div class="row">
                            <div class="col-12">
                                <h5>Politique des mots de passe</h5>
                                <p class="text-muted">Configurez les exigences pour les mots de passe des utilisateurs.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_min_length" class="form-label">Longueur minimale <span class="text-danger">*</span></label>
                                    <input type="number" name="password_min_length" id="password_min_length" 
                                           class="form-control @error('password_min_length') is-invalid @enderror"
                                           value="{{ old('password_min_length', $securitySettings['password_min_length']) }}" 
                                           min="6" max="32" required>
                                    @error('password_min_length')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Nombre minimum de caractères requis (6-32)
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Exigences spéciales</label>
                                    <div class="form-check">
                                        <input type="checkbox" name="password_require_special" id="password_require_special" 
                                               class="form-check-input"
                                               {{ old('password_require_special', $securitySettings['password_require_special']) ? 'checked' : '' }}>
                                        <label for="password_require_special" class="form-check-label">
                                            Exiger des caractères spéciaux (!@#$%^&*)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gestion des sessions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Gestion des sessions</h5>
                                <p class="text-muted">Configurez la durée et la sécurité des sessions utilisateur.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="session_timeout" class="form-label">Durée de session (minutes) <span class="text-danger">*</span></label>
                                    <input type="number" name="session_timeout" id="session_timeout" 
                                           class="form-control @error('session_timeout') is-invalid @enderror"
                                           value="{{ old('session_timeout', $securitySettings['session_timeout']) }}" 
                                           min="15" max="1440" required>
                                    @error('session_timeout')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Durée avant expiration automatique (15-1440 minutes)
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Authentification à deux facteurs</label>
                                    <div class="form-check">
                                        <input type="checkbox" name="two_factor_enabled" id="two_factor_enabled" 
                                               class="form-check-input"
                                               {{ old('two_factor_enabled', $securitySettings['two_factor_enabled']) ? 'checked' : '' }}>
                                        <label for="two_factor_enabled" class="form-check-label">
                                            Activer l'authentification à deux facteurs
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Requiert un code supplémentaire pour la connexion
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Protection contre les attaques -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Protection contre les attaques</h5>
                                <p class="text-muted">Configurez la protection contre les tentatives de connexion malveillantes.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="max_login_attempts" class="form-label">Tentatives de connexion max <span class="text-danger">*</span></label>
                                    <input type="number" name="max_login_attempts" id="max_login_attempts" 
                                           class="form-control @error('max_login_attempts') is-invalid @enderror"
                                           value="{{ old('max_login_attempts', $securitySettings['max_login_attempts']) }}" 
                                           min="3" max="10" required>
                                    @error('max_login_attempts')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Nombre de tentatives avant blocage (3-10)
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lockout_duration" class="form-label">Durée de blocage (minutes) <span class="text-danger">*</span></label>
                                    <input type="number" name="lockout_duration" id="lockout_duration" 
                                           class="form-control @error('lockout_duration') is-invalid @enderror"
                                           value="{{ old('lockout_duration', $securitySettings['lockout_duration']) }}" 
                                           min="5" max="60" required>
                                    @error('lockout_duration')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Durée du blocage après échecs (5-60 minutes)
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Conseils de sécurité -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle"></i> Conseils de sécurité</h6>
                                    <ul class="mb-0">
                                        <li>Utilisez des mots de passe forts avec au moins 8 caractères</li>
                                        <li>Activez l'authentification à deux facteurs pour une sécurité renforcée</li>
                                        <li>Configurez des durées de session appropriées selon votre environnement</li>
                                        <li>Surveillez les tentatives de connexion suspectes</li>
                                        <li>Mettez à jour régulièrement les paramètres de sécurité</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Statistiques de sécurité -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Statistiques de sécurité</h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4>{{ \App\Models\User::count() }}</h4>
                                                <p class="mb-0">Utilisateurs</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-users fa-2x"></i>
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
                                                <h4>{{ \App\Models\User::where('is_active', true)->count() }}</h4>
                                                <p class="mb-0">Actifs</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-user-check fa-2x"></i>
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
                                                <h4>{{ \App\Models\User::where('is_active', false)->count() }}</h4>
                                                <p class="mb-0">Inactifs</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-user-times fa-2x"></i>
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
                                                <h4>{{ \App\Models\Role::count() }}</h4>
                                                <p class="mb-0">Rôles</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-user-tag fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer les paramètres
                                </button>
                                <a href="{{ route('settings.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
