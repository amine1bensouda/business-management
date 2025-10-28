@extends('layouts.app')

@section('title', 'Modifier mon profil')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i> Modifier mon profil
                    </h3>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="row">
                            <!-- Informations de base -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" 
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" 
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="text" name="phone" id="phone" 
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $user->phone) }}"
                                           placeholder="+212 6XX XXX XXX">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Avatar -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="avatar" class="form-label">Avatar</label>
                                    <div class="mb-3">
                                        @if($user->avatar)
                                            <img src="{{ Storage::url($user->avatar) }}" 
                                                 alt="Avatar actuel" 
                                                 class="img-thumbnail" 
                                                 style="width: 100px; height: 100px; object-fit: cover;">
                                            <br>
                                            <a href="{{ route('profile.delete-avatar') }}" 
                                               class="btn btn-sm btn-danger mt-2"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet avatar ?')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </a>
                                        @else
                                            <div class="border rounded p-3 text-center">
                                                <i class="fas fa-user fa-3x text-muted"></i>
                                                <p class="text-muted mt-2">Aucun avatar</p>
                                            </div>
                                        @endif
                                    </div>
                                    <input type="file" name="avatar" id="avatar" 
                                           class="form-control @error('avatar') is-invalid @enderror"
                                           accept="image/*">
                                    @error('avatar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Formats acceptés : JPEG, PNG, JPG, GIF. Taille max : 2MB
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Changement de mot de passe -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5>Changer le mot de passe</h5>
                                <p class="text-muted">Laissez vide si vous ne souhaitez pas changer votre mot de passe.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="current_password" class="form-label">Mot de passe actuel</label>
                                    <input type="password" name="current_password" id="current_password" 
                                           class="form-control @error('current_password') is-invalid @enderror"
                                           placeholder="Votre mot de passe actuel">
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="password" class="form-label">Nouveau mot de passe</label>
                                    <input type="password" name="password" id="password" 
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Nouveau mot de passe">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" 
                                           class="form-control"
                                           placeholder="Confirmer le nouveau mot de passe">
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
            <!-- Aperçu du profil -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-eye"></i> Aperçu
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" 
                                 alt="Avatar" 
                                 class="rounded-circle" 
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 100px; height: 100px;">
                                <i class="fas fa-user fa-2x text-white"></i>
                            </div>
                        @endif
                    </div>
                    <h5 id="preview-name">{{ $user->name }}</h5>
                    <p class="text-muted" id="preview-email">{{ $user->email }}</p>
                    <p class="text-muted" id="preview-phone">{{ $user->phone ?? 'Non renseigné' }}</p>
                </div>
            </div>

            <!-- Conseils de sécurité -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt"></i> Conseils de sécurité
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            Utilisez un mot de passe fort
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            Ne partagez jamais vos identifiants
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            Déconnectez-vous après utilisation
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            Mettez à jour régulièrement vos informations
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Aperçu en temps réel
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    
    const previewName = document.getElementById('preview-name');
    const previewEmail = document.getElementById('preview-email');
    const previewPhone = document.getElementById('preview-phone');

    nameInput.addEventListener('input', function() {
        previewName.textContent = this.value || '{{ $user->name }}';
    });

    emailInput.addEventListener('input', function() {
        previewEmail.textContent = this.value || '{{ $user->email }}';
    });

    phoneInput.addEventListener('input', function() {
        previewPhone.textContent = this.value || 'Non renseigné';
    });

    // Aperçu de l'avatar
    const avatarInput = document.getElementById('avatar');
    avatarInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.querySelector('.card-body img');
                if (img) {
                    img.src = e.target.result;
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
@endsection



