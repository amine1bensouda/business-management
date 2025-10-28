@extends('layouts.app')

@section('title', 'Paramètres de l\'entreprise')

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
                    <a href="{{ route('settings.company') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-building"></i> Entreprise
                    </a>
                    <a href="{{ route('settings.notifications') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-bell"></i> Notifications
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
                        <i class="fas fa-building"></i> Paramètres de l'entreprise
                    </h3>
                </div>

                <form action="{{ route('settings.update-company') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="card-body">
                        <div class="row">
                            <!-- Informations de base -->
                            <div class="col-md-6">
                                <h5>Informations de base</h5>
                                
                                <div class="form-group">
                                    <label for="name" class="form-label">Nom de l'entreprise <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" 
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $company['name']) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="address" class="form-label">Adresse</label>
                                    <textarea name="address" id="address" rows="3" 
                                              class="form-control @error('address') is-invalid @enderror"
                                              placeholder="Adresse complète de l'entreprise">{{ old('address', $company['address']) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="text" name="phone" id="phone" 
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $company['phone']) }}"
                                           placeholder="+212 5XX XXX XXX">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" id="email" 
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $company['email']) }}"
                                           placeholder="contact@entreprise.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="website" class="form-label">Site web</label>
                                    <input type="url" name="website" id="website" 
                                           class="form-control @error('website') is-invalid @enderror"
                                           value="{{ old('website', $company['website']) }}"
                                           placeholder="https://www.entreprise.com">
                                    @error('website')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Logo et paramètres -->
                            <div class="col-md-6">
                                <h5>Logo et paramètres</h5>
                                
                                <div class="form-group">
                                    <label for="logo" class="form-label">Logo de l'entreprise</label>
                                    <div class="mb-3">
                                        @if($company['logo'])
                                            <img src="{{ Storage::url($company['logo']) }}" 
                                                 alt="Logo actuel" 
                                                 class="img-thumbnail" 
                                                 style="max-width: 200px; max-height: 100px; object-fit: contain;">
                                        @else
                                            <div class="border rounded p-3 text-center">
                                                <i class="fas fa-image fa-3x text-muted"></i>
                                                <p class="text-muted mt-2">Aucun logo</p>
                                            </div>
                                        @endif
                                    </div>
                                    <input type="file" name="logo" id="logo" 
                                           class="form-control @error('logo') is-invalid @enderror"
                                           accept="image/*">
                                    @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Formats acceptés : JPEG, PNG, JPG, GIF. Taille max : 2MB
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="currency" class="form-label">Devise <span class="text-danger">*</span></label>
                                    <select name="currency" id="currency" 
                                            class="form-control @error('currency') is-invalid @enderror" required>
                                        <option value="MAD" {{ old('currency', $company['currency']) == 'MAD' ? 'selected' : '' }}>
                                            MAD - Dirham marocain
                                        </option>
                                        <option value="EUR" {{ old('currency', $company['currency']) == 'EUR' ? 'selected' : '' }}>
                                            EUR - Euro
                                        </option>
                                        <option value="USD" {{ old('currency', $company['currency']) == 'USD' ? 'selected' : '' }}>
                                            USD - Dollar américain
                                        </option>
                                    </select>
                                    @error('currency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="tax_rate" class="form-label">Taux de TVA (%) <span class="text-danger">*</span></label>
                                    <input type="number" name="tax_rate" id="tax_rate" 
                                           class="form-control @error('tax_rate') is-invalid @enderror"
                                           value="{{ old('tax_rate', $company['tax_rate']) }}" 
                                           min="0" max="100" step="0.01" required>
                                    @error('tax_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="timezone" class="form-label">Fuseau horaire <span class="text-danger">*</span></label>
                                    <select name="timezone" id="timezone" 
                                            class="form-control @error('timezone') is-invalid @enderror" required>
                                        <option value="Africa/Casablanca" {{ old('timezone', $company['timezone']) == 'Africa/Casablanca' ? 'selected' : '' }}>
                                            Casablanca (GMT+1)
                                        </option>
                                        <option value="Europe/Paris" {{ old('timezone', $company['timezone']) == 'Europe/Paris' ? 'selected' : '' }}>
                                            Paris (GMT+1)
                                        </option>
                                        <option value="Europe/London" {{ old('timezone', $company['timezone']) == 'Europe/London' ? 'selected' : '' }}>
                                            Londres (GMT+0)
                                        </option>
                                        <option value="America/New_York" {{ old('timezone', $company['timezone']) == 'America/New_York' ? 'selected' : '' }}>
                                            New York (GMT-5)
                                        </option>
                                    </select>
                                    @error('timezone')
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Aperçu du logo
    const logoInput = document.getElementById('logo');
    logoInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.querySelector('.card-body img');
                if (img) {
                    img.src = e.target.result;
                } else {
                    const container = document.querySelector('.border.rounded.p-3');
                    if (container) {
                        container.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px; max-height: 100px; object-fit: contain;">`;
                    }
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
@endsection



