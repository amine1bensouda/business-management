@props(['status', 'type' => 'default'])

@php
    $statusInfo = get_status_label($status, $type);
@endphp

<span class="badge bg-{{ $statusInfo['color'] }} text-white">
    {{ $statusInfo['label'] }}
</span>
