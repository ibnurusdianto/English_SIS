@props([
    'color' => 'secondary',
    'label',
    'icon' => null,
])

@php
$resolvedIcon = $icon ?? match ($color) {
        'success' => 'bi-check-circle-fill',
        'danger' => 'bi-exclamation-octagon-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        'info' => 'bi-info-circle-fill',
        'primary' => 'bi-dot',
        default => 'bi-dash-circle',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge text-bg-' . $color . ' d-inline-flex align-items-center gap-1']) }}>
    <i class="bi {{ $resolvedIcon }}" aria-hidden="true"></i>
    <span>{{ $label }}</span>
</span>
