@props([
    'type' => 'order',
    'status' => 'joined',
    'isFull' => false,
    'label' => null,
    'tone' => null,
    'icon' => null,
])

@php
    $meta = match ($type) {
        'group' => \App\Support\Format::groupStatusMeta($status, (bool) $isFull),
        'custom' => [
            'label' => $label ?? ucfirst($status),
            'tone' => $tone ?? 'neutral',
            'icon' => $icon ?? 'info',
        ],
        default => \App\Support\Format::orderStatusMeta($status),
    };
@endphp

<span class="gb-badge gb-badge-{{ $meta['tone'] }}">
    <x-icon :name="$meta['icon']" :size="14" />
    <span>{{ $label ?? $meta['label'] }}</span>
</span>
