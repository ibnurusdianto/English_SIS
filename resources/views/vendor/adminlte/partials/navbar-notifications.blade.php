@php
use ColorlibHQ\AdminLte\Support\NavbarData;

    $notifications = NavbarData::notifications();
    $notificationCount = NavbarData::notificationCount();
@endphp
<li class="nav-item dropdown">
    <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-label="Notifikasi ({{ $notificationCount }})">
        <i class="bi bi-bell-fill" aria-hidden="true"></i>
        @if ($notificationCount > 0)
            <span class="navbar-badge badge text-bg-warning">{{ $notificationCount }}</span>
        @endif
    </a>
    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
        <span class="dropdown-item dropdown-header fw-semibold">{{ $notificationCount }} {{ __('adminlte.notifications') }}</span>
        <div class="dropdown-divider"></div>
        @forelse ($notifications as $note)
            <a href="{{ $note['url'] ?? (auth()->check() ? auth()->user()->dashboardRoute() : '#') }}" class="dropdown-item text-wrap">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="small"><i class="{{ $note['icon'] }} me-1" aria-hidden="true"></i> {{ $note['text'] }}</span>
                    <small class="text-secondary text-nowrap">{{ $note['time'] }}</small>
                </div>
            </a>
            <div class="dropdown-divider"></div>
        @empty
            <span class="dropdown-item text-secondary text-center small py-2">{{ __('adminlte.no_notifications') }}</span>
        @endforelse
    </div>
</li>
