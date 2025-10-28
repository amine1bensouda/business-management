@extends('layouts.app')

@section('title', 'Test de Contraste')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-eye"></i>
                        Test de Contraste des Badges
                    </h3>
                </div>
                
                <div class="card-body">
                    <h4>Badges de Statut - Livraisons</h4>
                    <div class="mb-4">
                        <span class="badge bg-warning text-dark me-2">En attente</span>
                        <span class="badge bg-info text-white me-2">En transit</span>
                        <span class="badge bg-success text-white me-2">Livré</span>
                        <span class="badge bg-danger text-white me-2">Échec</span>
                        <span class="badge bg-secondary text-white me-2">Retourné</span>
                    </div>

                    <h4>Badges de Statut - Factures</h4>
                    <div class="mb-4">
                        <span class="badge bg-secondary text-white me-2">Brouillon</span>
                        <span class="badge bg-warning text-dark me-2">Envoyée</span>
                        <span class="badge bg-success text-white me-2">Payée</span>
                        <span class="badge bg-danger text-white me-2">En retard</span>
                        <span class="badge bg-dark text-white me-2">Annulée</span>
                    </div>

                    <h4>Badges de Statut - Devis</h4>
                    <div class="mb-4">
                        <span class="badge bg-secondary text-white me-2">Brouillon</span>
                        <span class="badge bg-warning text-dark me-2">Envoyé</span>
                        <span class="badge bg-success text-white me-2">Accepté</span>
                        <span class="badge bg-danger text-white me-2">Rejeté</span>
                        <span class="badge bg-dark text-white me-2">Expiré</span>
                    </div>

                    <h4>Badges de Statut - Commandes</h4>
                    <div class="mb-4">
                        <span class="badge bg-warning text-dark me-2">En attente</span>
                        <span class="badge bg-info text-white me-2">En cours</span>
                        <span class="badge bg-success text-white me-2">Terminé</span>
                        <span class="badge bg-danger text-white me-2">Annulé</span>
                    </div>

                    <h4>Boutons d'Action</h4>
                    <div class="mb-4">
                        <button class="btn btn-outline-primary me-2">
                            <i class="fas fa-eye"></i> Voir
                        </button>
                        <button class="btn btn-outline-warning me-2">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <button class="btn btn-outline-danger me-2">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </div>

                    <h4>Test avec la fonction get_status_label</h4>
                    <div class="mb-4">
                        @php
                            $deliveryStatuses = ['pending', 'in_transit', 'delivered', 'failed', 'returned'];
                        @endphp
                        @foreach($deliveryStatuses as $status)
                            <x-status-badge :status="$status" type="delivery" class="me-2" />
                        @endforeach
                    </div>

                    <h4>Tableau de Test</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Numéro</th>
                                    <th>Client</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>LIV-202510-0001</strong></td>
                                    <td>
                                        <div>
                                            <strong>Client Test</strong>
                                            <br>
                                            <small class="text-muted">test@client.com</small>
                                        </div>
                                    </td>
                                    <td>
                                        <x-status-badge status="delivered" type="delivery" />
                                    </td>
                                    <td>
                                        <x-action-buttons 
                                            view-route="#" 
                                            edit-route="#" 
                                            delete-route="#" />
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>LIV-202510-0002</strong></td>
                                    <td>
                                        <div>
                                            <strong>Client Test 2</strong>
                                            <br>
                                            <small class="text-muted">test2@client.com</small>
                                        </div>
                                    </td>
                                    <td>
                                        <x-status-badge status="pending" type="delivery" />
                                    </td>
                                    <td>
                                        <x-action-buttons 
                                            view-route="#" 
                                            edit-route="#" 
                                            delete-route="#" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
