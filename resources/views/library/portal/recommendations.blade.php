@extends('adminlte::page')

@section('title', 'Rekomendasi Buku Untuk Anda')

@section('content_header')
    <x-page-header
        title="Rekomendasi Buku Perpustakaan"
        subtitle="Dipilih otomatis berdasarkan jenjang belajar, kategori favorit, dan rating tertinggi"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Rekomendasi Buku']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Buku yang Direkomendasikan" theme="warning" outline>
        <div class="row g-3">
            @forelse ($books as $book)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-light border">{{ $book->category }}</span>
                                <span class="small text-warning fw-semibold"><i class="bi bi-star-fill me-1" aria-hidden="true"></i>{{ number_format((float) $book->rating_avg, 1) }}</span>
                            </div>
                            <h2 class="h5 card-title mb-1">{{ $book->title }}</h2>
                            <p class="text-muted small mb-2">{{ $book->author }} ({{ $book->reading_level ?? 'Umum' }})</p>
                            <p class="small mb-3">Stok tersedia: <strong>{{ $book->available_stock }}</strong></p>
                            <a href="{{ route('library.catalog', ['search' => $book->title]) }}" class="btn btn-outline-primary btn-sm mt-auto">
                                Lihat di Katalog
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <x-empty-state icon="bi-stars" title="Belum ada rekomendasi buku tersedia" />
                </div>
            @endforelse
        </div>
    </x-adminlte-card>
@endsection
