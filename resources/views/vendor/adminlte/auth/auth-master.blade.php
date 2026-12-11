@php
$title = trim(($title ?? config('adminlte.title', 'Bimbel English SIS')));
    $authType = $authType ?? 'login';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    @vite(['resources/css/adminlte.css', 'resources/js/adminlte.js'])
    @include('adminlte::partials.theme-colors')
    @stack('css')
</head>
<body class="{{ $authType }}-page bg-body-secondary min-vh-100 d-flex align-items-center justify-content-center p-3">
    <main class="{{ $authType }}-box w-100" style="max-width: 420px;">
        <div class="card card-outline card-primary shadow-sm border-0">
            <div class="card-header text-center bg-transparent py-3">
                <a href="{{ url('/') }}" class="h2 text-decoration-none text-body fw-bold">
                    {!! config('adminlte.logo', '<b>English</b>SIS') !!}
                </a>
                <p class="text-muted small mb-0 mt-1">Sistem Informasi Bimbel Bahasa Inggris (SD • SMP • SMA)</p>
            </div>
            <div class="card-body p-4">
                @yield('auth_body')
            </div>
        </div>
    </main>
    @stack('js')
</body>
</html>
