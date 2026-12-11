@extends('layouts.public')

@section('title', 'Katalog Buku Perpustakaan')
@section('meta_description', 'Cari koleksi buku Bahasa Inggris SD, SMP, SMA dan cek ketersediaan secara langsung.')

@section('content')
    <div class="bg-white rounded-3 shadow-sm p-3 p-md-4 mb-4">
        <h1 class="h3 fw-bold mb-1">Selamat Datang di Katalog Perpustakaan</h1>
        <p class="text-muted mb-3">Temukan buku Bahasa Inggris yang sesuai dengan jenjang belajarmu.</p>

        <form method="GET" action="{{ route('public.catalog.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label for="pub_search" class="form-label small fw-semibold mb-1">Cari Buku</label>
                <input type="text" id="pub_search" name="search" value="{{ $filters['search'] }}" class="form-control public-tap-target" placeholder="Cari judul, pengarang, atau kode...">
            </div>
            <div class="col-6 col-md-2">
                <label for="pub_level" class="form-label small fw-semibold mb-1">Jenjang</label>
                <select id="pub_level" name="reading_level" class="form-select public-tap-target">
                    <option value="">Semua Jenjang</option>
                    @foreach ($levels as $lvl)
                        <option value="{{ $lvl }}" @selected($filters['reading_level'] === $lvl)>{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="pub_cat" class="form-label small fw-semibold mb-1">Kategori</label>
                <select id="pub_cat" name="category" class="form-select public-tap-target">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($filters['category'] === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label for="pub_avail" class="form-label small fw-semibold mb-1">Ketersediaan</label>
                <select id="pub_avail" name="availability" class="form-select public-tap-target">
                    <option value="">Semua Status</option>
                    <option value="tersedia" @selected($filters['availability'] === 'tersedia')>Tersedia</option>
                    <option value="dipinjam" @selected($filters['availability'] === 'dipinjam')>Dipinjam Semua</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary public-tap-target flex-grow-1 fw-semibold">Cari</button>
                <a href="{{ route('public.catalog.index') }}" class="btn btn-outline-secondary public-tap-target px-3">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-3 g-md-4">
        @forelse ($books as $book)
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="book-cover-box">
                        @if ($book->cover_path)
                            <img src="{{ route('public.catalog.cover', $book) }}"
                                 alt="Sampul buku {{ $book->title }}"
                                 class="img-fluid"
                                 loading="lazy">
                        @else
                            <i class="bi bi-book text-primary" style="font-size: 3.5rem;" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-1 flex-wrap">
                            <span class="badge text-bg-info">{{ $book->reading_level ?? 'Umum' }}</span>
                            @if ($book->available_stock > 0)
                                <x-status-badge color="success" label="Tersedia" />
                            @else
                                <x-status-badge color="warning" label="Dipinjam" />
                            @endif
                        </div>
                        <h2 class="h6 fw-bold mb-1 text-break">{{ $book->title }}</h2>
                        <p class="text-muted small mb-2 text-truncate">{{ $book->author }}</p>
                        <div class="small text-warning-emphasis mb-3">
                            <i class="bi bi-star-fill text-warning" aria-hidden="true"></i>
                            <strong>{{ number_format((float) $book->rating_avg, 1) }}</strong>
                            <span class="text-muted">({{ $book->rating_count }} ulasan)</span>
                        </div>
                        <a href="{{ route('public.catalog.show', $book) }}" class="btn btn-outline-primary public-tap-target mt-auto w-100 fw-semibold">
                            Lihat Detail Buku
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="bg-white rounded-3 p-4 shadow-sm">
                    <x-empty-state
                        icon="bi-search"
                        title="Belum ada buku yang sesuai"
                        message="Coba ganti kata kunci atau reset filter jenjang dan kategori."
                        :actionUrl="route('public.catalog.index')"
                        actionLabel="Lihat Semua Buku"
                    />
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $books->links() }}</div>
@endsection
