@props(['viewRoute', 'editRoute', 'deleteRoute', 'viewTitle' => 'Voir', 'editTitle' => 'Modifier', 'deleteTitle' => 'Supprimer'])

<div class="btn-group" role="group">
    @if($viewRoute)
        <a href="{{ $viewRoute }}" 
           class="btn btn-sm btn-outline-primary" 
           title="{{ $viewTitle }}">
            <i class="fas fa-eye"></i>
        </a>
    @endif
    
    @if($editRoute)
        <a href="{{ $editRoute }}" 
           class="btn btn-sm btn-outline-warning" 
           title="{{ $editTitle }}">
            <i class="fas fa-edit"></i>
        </a>
    @endif
    
    @if($deleteRoute)
        <button type="button" 
                class="btn btn-sm btn-outline-danger" 
                onclick="deleteItem('{{ $deleteRoute }}')"
                title="{{ $deleteTitle }}">
            <i class="fas fa-trash"></i>
        </button>
    @endif
</div>

<script>
function deleteItem(route) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
        fetch(route, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la suppression');
        });
    }
}
</script>
