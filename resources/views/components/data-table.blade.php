@props([
    'bordered' => true,
    'hover' => true,
    'striped' => false,
    'compact' => false,
])

@php
$tableClasses = collect([
        'table',
        $bordered ? 'table-bordered' : null,
        $hover ? 'table-hover' : null,
        $striped ? 'table-striped' : null,
        $compact ? 'table-sm' : null,
        'align-middle',
        'mb-0',
    ])->filter()->implode(' ');
@endphp

<div class="table-responsive">
    <table {{ $attributes->merge(['class' => $tableClasses]) }}>
        @isset($head)
            <thead class="table-light">
                {{ $head }}
            </thead>
        @endisset
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>

@isset($footer)
    <div class="mt-3">
        {{ $footer }}
    </div>
@endisset
