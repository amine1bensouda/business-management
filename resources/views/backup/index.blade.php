@extends('layouts.app')

@section('title', 'Gestion des sauvegardes')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-database"></i> Gestion des sauvegardes
                    </h3>
                    <div class="card-tools">
                        <form action="{{ route('backup.create') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Créer une sauvegarde
                            </button>
                        </form>
                        <a href="{{ route('backup.export-json') }}" class="btn btn-success">
                            <i class="fas fa-download"></i> Exporter JSON
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($backups->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nom du fichier</th>
                                        <th>Type</th>
                                        <th>Taille</th>
                                        <th>Date de création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($backups as $backup)
                                        <tr>
                                            <td>
                                                <i class="fas fa-file-{{ $backup['type'] == 'JSON' ? 'code' : 'database' }}"></i>
                                                {{ $backup['filename'] }}
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $backup['type'] == 'JSON' ? 'info' : 'primary' }}">
                                                    {{ $backup['type'] }}
                                                </span>
                                            </td>
                                            <td>{{ number_format($backup['size'] / 1024, 2) }} KB</td>
                                            <td>{{ $backup['created_at']->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('backup.download', $backup['filename']) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-download"></i> Télécharger
                                                    </a>
                                                    @if($backup['type'] == 'SQL')
                                                        <form action="{{ route('backup.restore', $backup['filename']) }}" 
                                                              method="POST" class="d-inline"
                                                              onsubmit="return confirm('Êtes-vous sûr de vouloir restaurer cette sauvegarde ? Cette action est irréversible.')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                                                <i class="fas fa-undo"></i> Restaurer
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('backup.destroy', $backup['filename']) }}" 
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette sauvegarde ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash"></i> Supprimer
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-database fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucune sauvegarde trouvée</h5>
                            <p class="text-muted">Créez votre première sauvegarde pour commencer.</p>
                            <form action="{{ route('backup.create') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Créer une sauvegarde
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



