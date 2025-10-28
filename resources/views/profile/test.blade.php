@extends('layouts.app')

@section('title', 'Test Profil')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Test Profil</h3>
                </div>
                <div class="card-body">
                    <h5>Utilisateur connecté : {{ Auth::user()->name }}</h5>
                    <p>Email : {{ Auth::user()->email }}</p>
                    <p>Téléphone : {{ Auth::user()->phone ?? 'Non renseigné' }}</p>
                    <p>Avatar : {{ Auth::user()->avatar ?? 'Aucun' }}</p>
                    <p>Préférences : {{ Auth::user()->preferences ?? 'Aucune' }}</p>
                    <p>Actif : {{ Auth::user()->is_active ? 'Oui' : 'Non' }}</p>
                    
                    <h6>Rôles :</h6>
                    @foreach(Auth::user()->roles as $role)
                        <span class="badge badge-primary">{{ $role->name }}</span>
                    @endforeach
                    
                    <h6>Permissions :</h6>
                    @if(method_exists(Auth::user(), 'getAllPermissions'))
                        @foreach(Auth::user()->getAllPermissions() as $permission)
                            <small class="d-block">{{ $permission->name }}</small>
                        @endforeach
                    @else
                        <p>Méthode getAllPermissions non disponible</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



