<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Katalog Perpustakaan') - {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Katalog buku perpustakaan Bimbel Bahasa Inggris untuk jenjang SD, SMP, dan SMA.')">
    @vite(['resources/css/public.css', 'resources/js/public.js'])
</head>
<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <header>
        <nav class="navbar navbar-expand-md navbar-dark bg-primary shadow-sm" aria-label="Navigasi katalog publik">
            <div class="container">
                <a class="navbar-brand fw-bold public-tap-target" href="{{ route('public.catalog.index') }}">
                    <i class="bi bi-book-half me-2" aria-hidden="true"></i>Perpustakaan Bimbel English
                </a>
                <button class="navbar-toggler public-tap-target" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbarNav"
                        aria-controls="publicNavbarNav" aria-expanded="false" aria-label="Buka menu navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="publicNavbarNav">
                    <div class="ms-auto d-flex flex-column flex-md-row gap-2 pt-2 pt-md-0">
                        @feature('library_guestbook')
                            <a href="{{ route('library.guestbook.public') }}" class="btn btn-outline-light btn-sm public-tap-target px-3">
                                <i class="bi bi-journal-check me-1" aria-hidden="true"></i> Buku Tamu
                            </a>
                        @endfeature
                        @auth
                            <a href="{{ auth()->user()->dashboardRoute() }}" class="btn btn-light btn-sm public-tap-target px-3 fw-semibold">
                                <i class="bi bi-speedometer2 me-1" aria-hidden="true"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light btn-sm public-tap-target px-3 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Masuk
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content" class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-auto text-center text-muted small">
        <div class="container">
            &copy; {{ date('Y') }} {{ config('app.name') }} &mdash; Katalog Perpustakaan Ramah Anak (SD / SMP / SMA)
        </div>
    </footer>
</body>
</html>
