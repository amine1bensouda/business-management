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
                        <!-- Préférences générales -->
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
                                    <label for="timezone" class="form-label">Fuseau horaire <span class="text-danger">*</span></label>
                                    <select name="timezone" id="timezone" 
                                            class="form-control @error('timezone') is-invalid @enderror" required>
                                        <option value="Africa/Casablanca" {{ (old('timezone', $user->preferences ? json_decode($user->preferences, true)['timezone'] ?? 'Africa/Casablanca' : 'Africa/Casablanca') == 'Africa/Casablanca') ? 'selected' : '' }}>
                                            Casablanca (GMT+1)
                                        </option>
                                        <option value="Europe/Paris" {{ (old('timezone', $user->preferences ? json_decode($user->preferences, true)['timezone'] ?? 'Africa/Casablanca' : 'Africa/Casablanca') == 'Europe/Paris') ? 'selected' : '' }}>
                                            Paris (GMT+1)
                                        </option>
                                        <option value="Europe/London" {{ (old('timezone', $user->preferences ? json_decode($user->preferences, true)['timezone'] ?? 'Africa/Casablanca' : 'Africa/Casablanca') == 'Europe/London') ? 'selected' : '' }}>
                                            Londres (GMT+0)
                                        </option>
                                        <option value="America/New_York" {{ (old('timezone', $user->preferences ? json_decode($user->preferences, true)['timezone'] ?? 'Africa/Casablanca' : 'Africa/Casablanca') == 'America/New_York') ? 'selected' : '' }}>
                                            New York (GMT-5)
                                        </option>
                                    </select>
                                    @error('timezone')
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
                                <h5>Format d'affichage</h5>
                                
                                <div class="form-group">
                                    <label for="date_format" class="form-label">Format de date <span class="text-danger">*</span></label>
                                    <select name="date_format" id="date_format" 
                                            class="form-control @error('date_format') is-invalid @enderror" required>
                                        <option value="Y-m-d" {{ (old('date_format', $user->preferences ? json_decode($user->preferences, true)['date_format'] ?? 'Y-m-d' : 'Y-m-d') == 'Y-m-d') ? 'selected' : '' }}>
                                            YYYY-MM-DD (2024-01-15)
                                        </option>
                                        <option value="d/m/Y" {{ (old('date_format', $user->preferences ? json_decode($user->preferences, true)['date_format'] ?? 'Y-m-d' : 'Y-m-d') == 'd/m/Y') ? 'selected' : '' }}>
                                            DD/MM/YYYY (15/01/2024)
                                        </option>
                                        <option value="m/d/Y" {{ (old('date_format', $user->preferences ? json_decode($user->preferences, true)['date_format'] ?? 'Y-m-d' : 'Y-m-d') == 'm/d/Y') ? 'selected' : '' }}>
                                            MM/DD/YYYY (01/15/2024)
                                        </option>
                                    </select>
                                    @error('date_format')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="time_format" class="form-label">Format d'heure <span class="text-danger">*</span></label>
                                    <select name="time_format" id="time_format" 
                                            class="form-control @error('time_format') is-invalid @enderror" required>
                                        <option value="H:i" {{ (old('time_format', $user->preferences ? json_decode($user->preferences, true)['time_format'] ?? 'H:i' : 'H:i') == 'H:i') ? 'selected' : '' }}>
                                            24h (14:30)
                                        </option>
                                        <option value="h:i A" {{ (old('time_format', $user->preferences ? json_decode($user->preferences, true)['time_format'] ?? 'H:i' : 'H:i') == 'h:i A') ? 'selected' : '' }}>
                                            12h (2:30 PM)
                                        </option>
                                    </select>
                                    @error('time_format')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Notifications -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Préférences de notifications</h5>
                                <p class="text-muted">Choisissez comment vous souhaitez recevoir les notifications.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" name="notifications[email]" id="notifications_email" 
                                           class="form-check-input"
                                           {{ (old('notifications.email', $user->preferences ? json_decode($user->preferences, true)['notifications']['email'] ?? false : false)) ? 'checked' : '' }}>
                                    <label for="notifications_email" class="form-check-label">
                                        <i class="fas fa-envelope"></i> Email
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" name="notifications[sms]" id="notifications_sms" 
                                           class="form-check-input"
                                           {{ (old('notifications.sms', $user->preferences ? json_decode($user->preferences, true)['notifications']['sms'] ?? false : false)) ? 'checked' : '' }}>
                                    <label for="notifications_sms" class="form-check-label">
                                        <i class="fas fa-sms"></i> SMS
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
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

        <div class="col-md-4">
            <!-- Aperçu des préférences -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-eye"></i> Aperçu
                    </h3>
                </div>
                <div class="card-body">
                    <h6>Langue :</h6>
                    <p id="preview-language">Français</p>
                    
                    <h6>Fuseau horaire :</h6>
                    <p id="preview-timezone">Casablanca (GMT+1)</p>
                    
                    <h6>Devise :</h6>
                    <p id="preview-currency">MAD - Dirham marocain</p>
                    
                    <h6>Format de date :</h6>
                    <p id="preview-date-format">15/01/2024</p>
                    
                    <h6>Format d'heure :</h6>
                    <p id="preview-time-format">14:30</p>
                </div>
            </div>

            <!-- Actions avancées -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs"></i> Actions avancées
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.export') }}" class="btn btn-outline-success">
                            <i class="fas fa-download"></i> Exporter mes données
                        </a>
                        <a href="{{ route('profile.activity') }}" class="btn btn-outline-info">
                            <i class="fas fa-history"></i> Voir mon activité
                        </a>
                        <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#deleteAccountModal">
                            <i class="fas fa-trash"></i> Supprimer mon compte
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de suppression de compte -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Supprimer mon compte</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <strong>Attention !</strong> Cette action est irréversible. Toutes vos données seront supprimées définitivement.
                </div>
                <form action="{{ route('profile.delete-account') }}" method="POST" id="deleteAccountForm">
                    @csrf
                    <div class="form-group">
                        <label for="password">Mot de passe actuel</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="confirmation">Tapez "DELETE" pour confirmer</label>
                        <input type="text" name="confirmation" id="confirmation" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <button type="submit" form="deleteAccountForm" class="btn btn-danger">Supprimer définitivement</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Aperçu en temps réel
    const languageSelect = document.getElementById('language');
    const timezoneSelect = document.getElementById('timezone');
    const currencySelect = document.getElementById('currency');
    const dateFormatSelect = document.getElementById('date_format');
    const timeFormatSelect = document.getElementById('time_format');

    const previewLanguage = document.getElementById('preview-language');
    const previewTimezone = document.getElementById('preview-timezone');
    const previewCurrency = document.getElementById('preview-currency');
    const previewDateFormat = document.getElementById('preview-date-format');
    const previewTimeFormat = document.getElementById('preview-time-format');

    languageSelect.addEventListener('change', function() {
        const options = {
            'fr': 'Français',
            'en': 'English',
            'ar': 'العربية'
        };
        previewLanguage.textContent = options[this.value];
    });

    timezoneSelect.addEventListener('change', function() {
        previewTimezone.textContent = this.options[this.selectedIndex].text;
    });

    currencySelect.addEventListener('change', function() {
        previewCurrency.textContent = this.options[this.selectedIndex].text;
    });

    dateFormatSelect.addEventListener('change', function() {
        const formats = {
            'Y-m-d': '2024-01-15',
            'd/m/Y': '15/01/2024',
            'm/d/Y': '01/15/2024'
        };
        previewDateFormat.textContent = formats[this.value];
    });

    timeFormatSelect.addEventListener('change', function() {
        const formats = {
            'H:i': '14:30',
            'h:i A': '2:30 PM'
        };
        previewTimeFormat.textContent = formats[this.value];
    });
});
</script>
@endsection
