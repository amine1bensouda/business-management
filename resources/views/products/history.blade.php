@extends('layouts.app')

@section('title', 'Historique du Produit')
@section('page-title', 'Historique du Produit')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history mr-2"></i>
                        Historique de "{{ $product->name }}"
                    </h5>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Retour au produit
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($product->history->count() > 0)
                    <div class="timeline">
                        @foreach($product->history as $entry)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $entry->action_badge }}">
                                    <i class="fas fa-{{ $entry->action === 'created' ? 'plus' : ($entry->action === 'updated' ? 'edit' : 'trash') }}"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <h6 class="mb-1">
                                            {{ ucfirst($entry->action) }}
                                            @if($entry->field)
                                                - {{ ucfirst(str_replace('_', ' ', $entry->field)) }}
                                            @endif
                                        </h6>
                                        <small class="text-muted">
                                            {{ $entry->created_at->format('d/m/Y H:i') }}
                                            @if($entry->user)
                                                par {{ $entry->user->name }}
                                            @endif
                                        </small>
                                    </div>
                                    <div class="timeline-body">
                                        @if($entry->description)
                                            <p class="mb-2">{{ $entry->description }}</p>
                                        @endif
                                        
                                        @if($entry->field && $entry->old_value !== null && $entry->new_value !== null)
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <strong>Ancienne valeur:</strong>
                                                    <span class="text-danger">{{ $entry->formatted_old_value }}</span>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Nouvelle valeur:</strong>
                                                    <span class="text-success">{{ $entry->formatted_new_value }}</span>
                                                </div>
                                            </div>
                                        @endif

                                        @if($entry->metadata)
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle"></i>
                                                    IP: {{ $entry->metadata['ip_address'] ?? 'N/A' }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $product->history()->paginate(20)->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucun historique</h5>
                        <p class="text-muted">Aucune modification n'a été enregistrée pour ce produit.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e3e6f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 8px;
    color: white;
    border: 3px solid #fff;
    box-shadow: 0 0 0 3px #e3e6f0;
}

.timeline-content {
    background: #f8f9fc;
    border: 1px solid #e3e6f0;
    border-radius: 0.35rem;
    padding: 1rem;
}

.timeline-header {
    margin-bottom: 0.5rem;
}

.timeline-body {
    font-size: 0.875rem;
}
</style>
@endsection






