@extends('layouts.app')

@section('title', 'Mes préférences')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cog"></i> Mes préférences
                    </h3>
                </div>

                <form action="{{ route('profile.update-preferences') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Préférences générales</h5>
                                
                                <div class="form-group">
                                    <label for="language" class="form-label">Langue <span class="text-danger">*</span></label>
                                    <select name="language" id="language" 
                                            class="form-control @error('language') is-invalid @enderror" required>
                                        <option value="fr" {{ (old('language', $user->preferences ? json_decode($user->preferences, true)['language'] ?? 'fr' : 'fr') == 'fr') ? 'selected' : '' }}>
                                            Français
                                        </option>
                                        <option value="en" {{ (old('language', $user->preferences ? json_decode($user->preferences, true)['language'] ?? 'fr' : 'fr') == 'en') ? 'selected' : '' }}>
                                            English
                                        </option>
                                        <option value="ar" {{ (old('language', $user->preferences ? json_decode($user->preferences, true)['language'] ?? 'fr' : 'fr') == 'ar') ? 'selected' : '' }}>
                                            العربية
                                        </option>
                                    </select>
                                    @error('language')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="currency" class="form-label">Devise <span class="text-danger">*</span></label>
                                    <select name="currency" id="currency" 
                                            class="form-control @error('currency') is-invalid @enderror" required>
                                        <option value="MAD" {{ (old('currency', $user->preferences ? json_decode($user->preferences, true)['currency'] ?? 'MAD' : 'MAD') == 'MAD') ? 'selected' : '' }}>
                                            MAD - Dirham marocain
                                        </option>
                                        <option value="EUR" {{ (old('currency', $user->preferences ? json_decode($user->preferences, true)['currency'] ?? 'MAD' : 'MAD') == 'EUR') ? 'selected' : '' }}>
                                            EUR - Euro
                                        </option>
                                        <option value="USD" {{ (old('currency', $user->preferences ? json_decode($user->preferences, true)['currency'] ?? 'MAD' : 'MAD') == 'USD') ? 'selected' : '' }}>
                                            USD - Dollar américain
                                        </option>
                                    </select>
                                    @error('currency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h5>Notifications</h5>
                                
                                <div class="form-check">
                                    <input type="checkbox" name="notifications[email]" id="notifications_email" 
                                           class="form-check-input"
                                           {{ (old('notifications.email', $user->preferences ? json_decode($user->preferences, true)['notifications']['email'] ?? false : false)) ? 'checked' : '' }}>
                                    <label for="notifications_email" class="form-check-label">
                                        <i class="fas fa-envelope"></i> Email
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" name="notifications[sms]" id="notifications_sms" 
                                           class="form-check-input"
                                           {{ (old('notifications.sms', $user->preferences ? json_decode($user->preferences, true)['notifications']['sms'] ?? false : false)) ? 'checked' : '' }}>
                                    <label for="notifications_sms" class="form-check-label">
                                        <i class="fas fa-sms"></i> SMS
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" name="notifications[push]" id="notifications_push" 
                                           class="form-check-input"
                                           {{ (old('notifications.push', $user->preferences ? json_decode($user->preferences, true)['notifications']['push'] ?? false : false)) ? 'checked' : '' }}>
                                    <label for="notifications_push" class="form-check-label">
                                        <i class="fas fa-bell"></i> Notifications push
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer les préférences
                                </button>
                                <a href="{{ route('profile.show') }}" class="btn btn-secondary">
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
