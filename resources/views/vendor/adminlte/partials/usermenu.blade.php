@php
$user = auth()->user();
    $name = $user->name ?? ($user->email ?? 'Tamu');
    $avatar = ! empty($user?->profile_photo_url)
        ? $user->profile_photo_url
        : asset('vendor/adminlte/img/user2-160x160.jpg');
    $memberSince = $user?->created_at ? $user->created_at->timezone('Asia/Jakarta')->translatedFormat('M Y') : null;
    $showImage = (bool) config('adminlte.usermenu_image');
    $profileUrl = config('adminlte.usermenu_profile_url');
    $roleLabel = method_exists($user ?? new stdClass(), 'primaryRoleLabel') ? $user->primaryRoleLabel() : '';
@endphp
<li class="nav-item dropdown user-menu">
    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-label="Menu akun {{ $name }}">
        <img src="{{ $avatar }}" class="user-image rounded-circle shadow-sm object-fit-cover" alt="Foto {{ $name }}" width="30" height="30" loading="lazy">
        <span class="d-none d-md-inline">{{ $name }}</span>
    </a>
    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
        @if (config('adminlte.usermenu_header'))
            <li class="user-header {{ config('adminlte.usermenu_header_class', 'text-bg-primary') }}"
                @unless ($showImage) style="min-height: 0" @endunless>
                @if ($showImage)
                    <img src="{{ $avatar }}" class="rounded-circle shadow object-fit-cover" alt="Foto {{ $name }}" width="90" height="90" loading="lazy">
                @endif
                <p class="mb-0">
                    {{ $name }}
                    @if ($roleLabel !== '')
                        <small class="d-block opacity-75">{{ $roleLabel }}</small>
                    @endif
                    @if (config('adminlte.usermenu_desc') && $memberSince)
                        <small>{{ __('adminlte.member_since') }} {{ $memberSince }}</small>
                    @endif
                </p>
            </li>
        @endif
        <li class="user-footer d-flex flex-column gap-2 p-2">
            @if ($user)
                <a href="{{ $user->dashboardRoute() }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-speedometer2 me-1" aria-hidden="true"></i> {{ __('adminlte.dashboard') }}
                </a>
            @endif
            @feature('editable_profile')
                @if ($profileUrl)
                    <a href="{{ url($profileUrl) }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-person-circle me-1" aria-hidden="true"></i> Ubah Profil
                    </a>
                @endif
            @endfeature
            <a href="#" class="btn btn-outline-danger btn-sm w-100"
               onclick="event.preventDefault(); document.getElementById('adminlte-logout-form').submit();">
                <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i> {{ __('adminlte.sign_out') }}
            </a>
            <form id="adminlte-logout-form" action="{{ url('logout') }}" method="POST" class="d-none">@csrf</form>
        </li>
    </ul>
</li>
