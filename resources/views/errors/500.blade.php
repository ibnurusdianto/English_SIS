@extends('adminlte::layouts.errors-master')

@section('title', '500 Gangguan Server')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-7 col-lg-5 text-center">
            <div class="card shadow-sm border-0 p-4">
                <div class="mb-3 text-danger">
                    <i class="bi bi-exclamation-triangle-fill display-3" aria-hidden="true"></i>
                </div>
                <h1 class="display-4 fw-bold text-danger mb-1">500</h1>
                <h2 class="h4 fw-semibold mb-3">Terjadi Kendala Sistem</h2>
                <p class="text-muted mb-4">
                    Maaf, terjadi gangguan saat memproses permintaan Anda. Silakan coba kembali beberapa saat lagi atau hubungi admin.
                </p>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="{{ auth()->check() ? auth()->user()->dashboardRoute() : url('/') }}" class="btn btn-primary px-4 tap-target">
                        <i class="bi bi-house-door me-1" aria-hidden="true"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
