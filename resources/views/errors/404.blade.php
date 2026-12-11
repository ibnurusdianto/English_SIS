@extends('adminlte::layouts.errors-master')

@section('title', '404 Halaman Tidak Ditemukan')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-7 col-lg-5 text-center">
            <div class="card shadow-sm border-0 p-4">
                <div class="mb-3 text-primary">
                    <i class="bi bi-compass display-3" aria-hidden="true"></i>
                </div>
                <h1 class="display-4 fw-bold text-dark mb-1">404</h1>
                <h2 class="h4 fw-semibold mb-3">Halaman Tidak Ditemukan</h2>
                <p class="text-muted mb-4">
                    Maaf, halaman yang Anda cari tidak tersedia, sudah dipindahkan, atau fiturnya sedang tidak diaktifkan.
                </p>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="{{ auth()->check() ? auth()->user()->dashboardRoute() : route('login') }}" class="btn btn-primary px-4 tap-target">
                        <i class="bi bi-house-door me-1" aria-hidden="true"></i> Kembali ke Beranda
                    </a>
                    @feature('library_public_catalog')
                        <a href="{{ route('public.catalog.index') }}" class="btn btn-outline-primary px-4 tap-target">
                            Buka Katalog Buku
                        </a>
                    @endfeature
                </div>
            </div>
        </div>
    </div>
@endsection
