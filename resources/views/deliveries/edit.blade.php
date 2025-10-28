@extends('layouts.app')

@section('title', 'Modifier la livraison')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i> Modifier la livraison #{{ $delivery->delivery_number }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('deliveries.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <form action="{{ route('deliveries.update', $delivery) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="row">
                            <!-- Informations générales -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                    <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                                        <option value="">Sélectionner un client</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}" {{ old('client_id', $delivery->client_id) == $client->id ? 'selected' : '' }}>
                                                {{ $client->name }} ({{ $client->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('client_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="order_id" class="form-label">Commande</label>
                                    <select name="order_id" id="order_id" class="form-control @error('order_id') is-invalid @enderror">
                                        <option value="">Sélectionner une commande (optionnel)</option>
                                        @foreach($orders as $order)
                                            <option value="{{ $order->id }}" {{ old('order_id', $delivery->order_id) == $order->id ? 'selected' : '' }}>
                                                {{ $order->order_number }} - {{ $order->client->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('order_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="employee_id" class="form-label">Employé responsable</label>
                                    <select name="employee_id" id="employee_id" class="form-control @error('employee_id') is-invalid @enderror">
                                        <option value="">Sélectionner un employé</option>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ old('employee_id', $delivery->employee_id) == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->first_name }} {{ $employee->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('employee_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="delivery_date" class="form-label">Date de livraison <span class="text-danger">*</span></label>
                                    <input type="date" name="delivery_date" id="delivery_date" 
                                           class="form-control @error('delivery_date') is-invalid @enderror"
                                           value="{{ old('delivery_date', $delivery->delivery_date ? $delivery->delivery_date->format('Y-m-d') : '') }}" required>
                                    @error('delivery_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Informations complémentaires -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label">Statut</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="pending" {{ old('status', $delivery->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                                        <option value="in_transit" {{ old('status', $delivery->status) == 'in_transit' ? 'selected' : '' }}>En transit</option>
                                        <option value="out_for_delivery" {{ old('status', $delivery->status) == 'out_for_delivery' ? 'selected' : '' }}>En cours de livraison</option>
                                        <option value="delivered" {{ old('status', $delivery->status) == 'delivered' ? 'selected' : '' }}>Livrée</option>
                                        <option value="failed" {{ old('status', $delivery->status) == 'failed' ? 'selected' : '' }}>Échouée</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="tracking_number" class="form-label">Numéro de suivi</label>
                                    <input type="text" name="tracking_number" id="tracking_number" 
                                           class="form-control @error('tracking_number') is-invalid @enderror"
                                           value="{{ old('tracking_number', $delivery->tracking_number) }}"
                                           placeholder="Numéro de suivi du transporteur">
                                    @error('tracking_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="carrier" class="form-label">Transporteur</label>
                                    <input type="text" name="carrier" id="carrier" 
                                           class="form-control @error('carrier') is-invalid @enderror"
                                           value="{{ old('carrier', $delivery->carrier) }}"
                                           placeholder="Nom du transporteur">
                                    @error('carrier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="shipping_address" class="form-label">Adresse de livraison</label>
                                    <textarea name="shipping_address" id="shipping_address" rows="3" 
                                              class="form-control @error('shipping_address') is-invalid @enderror"
                                              placeholder="Adresse complète de livraison...">{{ old('shipping_address', $delivery->shipping_address) }}</textarea>
                                    @error('shipping_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea name="notes" id="notes" rows="3" 
                                              class="form-control @error('notes') is-invalid @enderror"
                                              placeholder="Notes internes...">{{ old('notes', $delivery->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer les modifications
                                </button>
                                <a href="{{ route('deliveries.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                @if($delivery->status == 'pending')
                                    <a href="{{ route('deliveries.change-status', $delivery) }}" 
                                       class="btn btn-info" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir commencer l\'expédition ?')">
                                        <i class="fas fa-shipping-fast"></i> Commencer l'expédition
                                    </a>
                                @elseif($delivery->status != 'delivered' && $delivery->status != 'failed')
                                    <a href="{{ route('deliveries.mark-as-delivered', $delivery) }}" 
                                       class="btn btn-success" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir marquer cette livraison comme livrée ?')">
                                        <i class="fas fa-check"></i> Marquer comme livrée
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection



