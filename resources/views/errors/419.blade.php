@extends('adminlte::layouts.errors-master')

@section('title', '419 Sesi Kedaluwarsa')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-7 col-lg-5 text-center">
            <div class="card shadow-sm border-0 p-4">
                <div class="mb-3 text-info">
                    <i class="bi bi-clock-history display-3" aria-hidden="true"></i>
                </div>
                <h1 class="display-4 fw-bold text-dark mb-1">419</h1>
                <h2 class="h4 fw-semibold mb-3">Sesi Formulir Telah Berakhir</h2>
                <p class="text-muted mb-4">
                    Halaman dibuka terlalu lama atau token keamanan sudah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.
                </p>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="{{ url()->current() }}" class="btn btn-primary px-4 tap-target">
                        <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i> Muat Ulang Halaman
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary px-4 tap-target">
                        Halaman Masuk
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
