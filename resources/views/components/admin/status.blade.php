@props(['status'])

@php
    $colors = [
        'new' => 'bg-yellow-100 text-yellow-800',
        'processing' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
        'closed'    => 'bg-red-100 text-red-800',
        'contacted' => 'bg-blue-100 text-blue-800',
    ];
@endphp

<span class="px-2 py-1 rounded text-xs {{ $colors[$status] ?? 'bg-gray-100 text-gray-800' }}">
    {{ ucfirst($status) }}
</span>