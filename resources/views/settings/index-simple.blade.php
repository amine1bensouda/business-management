@extends('layouts.app')

@section('title', 'Paramètres')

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
                    <a href="{{ route('settings.index') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-info-circle"></i> Général
                    </a>
                    <a href="{{ route('settings.company') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-building"></i> Entreprise
                    </a>
                    <a href="{{ route('settings.security') }}" class="list-group-item list-group-item-action">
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
                        <i class="fas fa-info-circle"></i> Paramètres généraux
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Informations de l'application -->
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informations de l'application</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Nom de l'application :</strong></td>
                                    <td>{{ $settings['app_name'] }}</td>
                                </tr>
                                <tr>
                                    <td><strong>URL :</strong></td>
                                    <td>{{ $settings['app_url'] }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Environnement :</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $settings['app_env'] == 'production' ? 'success' : 'warning' }}">
                                            {{ $settings['app_env'] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Mode debug :</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $settings['app_debug'] ? 'danger' : 'success' }}">
                                            {{ $settings['app_debug'] ? 'Activé' : 'Désactivé' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5>Configuration système</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Base de données :</strong></td>
                                    <td>{{ $settings['db_connection'] }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Mail :</strong></td>
                                    <td>{{ $settings['mail_driver'] }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Cache :</strong></td>
                                    <td>{{ $settings['cache_driver'] }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Session :</strong></td>
                                    <td>{{ $settings['session_driver'] }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Actions système -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Actions système</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                                            <h6>Test Email</h6>
                                            <p class="text-muted">Tester la configuration email</p>
                                            <form action="{{ route('settings.test-email') }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-paper-plane"></i> Tester
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-broom fa-2x text-warning mb-3"></i>
                                            <h6>Vider le cache</h6>
                                            <p class="text-muted">Nettoyer tous les caches</p>
                                            <form action="{{ route('settings.clear-cache') }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-trash"></i> Vider
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-tachometer-alt fa-2x text-success mb-3"></i>
                                            <h6>Optimiser</h6>
                                            <p class="text-muted">Optimiser l'application</p>
                                            <form action="{{ route('settings.optimize') }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-rocket"></i> Optimiser
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques de l'application -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Statistiques de l'application</h5>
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
                                                    <h4>{{ \App\Models\Client::count() }}</h4>
                                                    <p class="mb-0">Clients</p>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-user-tie fa-2x"></i>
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
                                                    <h4>{{ \App\Models\Product::count() }}</h4>
                                                    <p class="mb-0">Produits</p>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-box fa-2x"></i>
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
                                                    <h4>{{ \App\Models\Invoice::count() }}</h4>
                                                    <p class="mb-0">Factures</p>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-file-invoice fa-2x"></i>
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
        </div>
    </div>
</div>
@endsection
