@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
    'backUrl' => null,
    'backLabel' => 'Kembali',
])

<div class="d-flex justify-content-between align-items-start align-items-md-center flex-wrap gap-2">
    <div class="min-w-0">
        @if (!empty($breadcrumbs))
            <nav aria-label="Navigasi breadcrumb" class="mb-1">
                <ol class="breadcrumb small mb-0">
                    @foreach ($breadcrumbs as $crumb)
                        @if (!empty($crumb['url']) && !$loop->last)
                            <li class="breadcrumb-item">
                                <a href="{{ $crumb['url'] }}" class="text-decoration-none">{{ $crumb['label'] }}</a>
                            </li>
                        @else
                            <li class="breadcrumb-item active" aria-current="page">{{ $crumb['label'] }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
        <h1 class="h3 mb-0 text-break">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-muted small mb-0 mt-1">{{ $subtitle }}</p>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2 align-items-center">
        {{ $actions ?? '' }}
        @if ($backUrl)
            <a href="{{ $backUrl }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> {{ $backLabel }}
            </a>
        @endif
    </div>
</div>
