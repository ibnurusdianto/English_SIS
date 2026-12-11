@props([
    'icon' => 'bi-inbox',
    'title' => 'Belum ada data',
    'message' => 'Data belum tersedia atau tidak cocok dengan filter Anda.',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="text-center py-4 px-3">
    <div class="text-muted mb-2">
        <i class="bi {{ $icon }} fs-1" aria-hidden="true"></i>
    </div>
    <p class="fw-semibold mb-1 text-body">{{ $title }}</p>
    <p class="text-muted small mb-3">{{ $message }}</p>
    @if ($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> {{ $actionLabel }}
        </a>
    @endif
</div>
