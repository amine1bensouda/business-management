@extends('layouts.app')

@section('title', 'Paramètres de sauvegarde')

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
                    <a href="{{ route('settings.security') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-shield-alt"></i> Sécurité
                    </a>
                    <a href="{{ route('settings.backup') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-database"></i> Sauvegarde
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-database"></i> Paramètres de sauvegarde
                    </h3>
                </div>

                <form action="{{ route('settings.update-backup') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <!-- Configuration de la sauvegarde automatique -->
                        <div class="row">
                            <div class="col-12">
                                <h5>Configuration de la sauvegarde automatique</h5>
                                <p class="text-muted">Configurez les paramètres de sauvegarde automatique de votre application.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Sauvegarde automatique</label>
                                    <div class="form-check">
                                        <input type="checkbox" name="auto_backup_enabled" id="auto_backup_enabled" 
                                               class="form-check-input"
                                               {{ old('auto_backup_enabled', $backupSettings['auto_backup_enabled']) ? 'checked' : '' }}>
                                        <label for="auto_backup_enabled" class="form-check-label">
                                            Activer la sauvegarde automatique
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Active la sauvegarde automatique selon la fréquence définie
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="backup_frequency" class="form-label">Fréquence <span class="text-danger">*</span></label>
                                    <select name="backup_frequency" id="backup_frequency" 
                                            class="form-control @error('backup_frequency') is-invalid @enderror" required>
                                        <option value="hourly" {{ old('backup_frequency', $backupSettings['backup_frequency']) == 'hourly' ? 'selected' : '' }}>
                                            Toutes les heures
                                        </option>
                                        <option value="daily" {{ old('backup_frequency', $backupSettings['backup_frequency']) == 'daily' ? 'selected' : '' }}>
                                            Quotidienne
                                        </option>
                                        <option value="weekly" {{ old('backup_frequency', $backupSettings['backup_frequency']) == 'weekly' ? 'selected' : '' }}>
                                            Hebdomadaire
                                        </option>
                                        <option value="monthly" {{ old('backup_frequency', $backupSettings['backup_frequency']) == 'monthly' ? 'selected' : '' }}>
                                            Mensuelle
                                        </option>
                                    </select>
                                    @error('backup_frequency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="backup_retention" class="form-label">Rétention (jours) <span class="text-danger">*</span></label>
                                    <input type="number" name="backup_retention" id="backup_retention" 
                                           class="form-control @error('backup_retention') is-invalid @enderror"
                                           value="{{ old('backup_retention', $backupSettings['backup_retention']) }}" 
                                           min="1" max="365" required>
                                    @error('backup_retention')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Nombre de jours de conservation des sauvegardes (1-365)
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="backup_location" class="form-label">Emplacement <span class="text-danger">*</span></label>
                                    <select name="backup_location" id="backup_location" 
                                            class="form-control @error('backup_location') is-invalid @enderror" required>
                                        <option value="local" {{ old('backup_location', $backupSettings['backup_location']) == 'local' ? 'selected' : '' }}>
                                            Stockage local
                                        </option>
                                        <option value="s3" {{ old('backup_location', $backupSettings['backup_location']) == 's3' ? 'selected' : '' }}>
                                            Amazon S3
                                        </option>
                                        <option value="ftp" {{ old('backup_location', $backupSettings['backup_location']) == 'ftp' ? 'selected' : '' }}>
                                            Serveur FTP
                                        </option>
                                    </select>
                                    @error('backup_location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Informations sur les sauvegardes -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Informations sur les sauvegardes</h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4>{{ $backupSettings['last_backup'] }}</h4>
                                                <p class="mb-0">Dernière sauvegarde</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-clock fa-2x"></i>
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
                                                <h4>{{ $backupSettings['backup_size'] }}</h4>
                                                <p class="mb-0">Taille totale</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-hdd fa-2x"></i>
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
                                                <h4>{{ $backupSettings['backup_retention'] }}</h4>
                                                <p class="mb-0">Jours de rétention</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-calendar fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions de sauvegarde -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Actions de sauvegarde</h5>
                                <p class="text-muted">Effectuez des actions de sauvegarde manuelles.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-database fa-3x text-primary mb-3"></i>
                                        <h6>Créer une sauvegarde</h6>
                                        <p class="text-muted">Créer une sauvegarde immédiate</p>
                                        <a href="{{ route('backup.create') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Créer
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-download fa-3x text-success mb-3"></i>
                                        <h6>Exporter les données</h6>
                                        <p class="text-muted">Exporter en format JSON</p>
                                        <a href="{{ route('backup.export-json') }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-file-export"></i> Exporter
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-list fa-3x text-info mb-3"></i>
                                        <h6>Gérer les sauvegardes</h6>
                                        <p class="text-muted">Voir toutes les sauvegardes</p>
                                        <a href="{{ route('backup.index') }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-folder-open"></i> Gérer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Conseils de sauvegarde -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-lightbulb"></i> Conseils de sauvegarde</h6>
                                    <ul class="mb-0">
                                        <li>Effectuez des sauvegardes régulières pour protéger vos données</li>
                                        <li>Testez régulièrement la restauration de vos sauvegardes</li>
                                        <li>Stockez vos sauvegardes dans un emplacement sécurisé</li>
                                        <li>Configurez une rétention appropriée selon vos besoins</li>
                                        <li>Surveillez l'espace de stockage disponible</li>
                                    </ul>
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
