@extends('adminlte::page')

@section('title', 'Katalog Perpustakaan')

@section('content_header')
    <x-page-header
        title="Katalog Buku Perpustakaan"
        subtitle="Cari koleksi Bahasa Inggris dan beri ulasan buku yang pernah dipinjam"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Katalog']]"
    >
        <x-slot:actions>
            @feature('library_acquisitions')
                <a href="{{ route('library.acquisitions.request') }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-journal-plus me-1" aria-hidden="true"></i> Usulkan Buku Baru
                </a>
            @endfeature
            <a href="{{ route('library.my-loans') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-clock-history me-1" aria-hidden="true"></i> Riwayat Pinjaman Saya
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    @feature('library_recommendations')
        @if (($recommendations ?? collect())->isNotEmpty())
            <x-adminlte-card title="Rekomendasi Buku Untuk Anda" theme="warning" outline class="mb-3">
                <div class="row g-2">
                    @foreach ($recommendations as $rec)
                        <div class="col-12 col-md-4">
                            <div class="border rounded p-2 h-100 d-flex flex-column">
                                <div class="fw-semibold">{{ $rec->title }}</div>
                                <small class="text-muted mb-2">{{ $rec->author }} &bull; {{ $rec->reading_level ?? 'Umum' }}</small>
                                <span class="badge text-bg-light border mt-auto align-self-start">{{ $rec->category }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-adminlte-card>
        @endif
    @endfeature

    <x-adminlte-card title="Cari &amp; Filter Buku" theme="primary" outline>
        <form method="GET" action="{{ route('library.catalog') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="cat_search" class="form-label form-label-sm">Cari Buku</label>
                <input type="text" id="cat_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari judul, pengarang, ISBN...">
            </div>
            <div class="col-6 col-md-3">
                <label for="cat_category" class="form-label form-label-sm">Kategori</label>
                <select id="cat_category" name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="cat_status" class="form-label form-label-sm">Ketersediaan</label>
                <select id="cat_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="{{ route('library.catalog') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="row g-3">
            @forelse ($books as $book)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2 flex-wrap">
                                <span class="badge text-bg-light border">{{ $book->category }}</span>
                                <x-status-badge :color="$book->status->badgeClass()" :label="$book->status->label()" />
                            </div>
                            <h2 class="h5 card-title mb-1 text-break">{{ $book->title }}</h2>
                            <p class="text-muted small mb-2">{{ $book->author }} ({{ $book->reading_level ?? 'Umum' }})</p>
                            <p class="small mb-2">Stok tersedia: <strong>{{ $book->available_stock }}</strong> / {{ $book->total_stock }} | Lokasi: {{ $book->location ?? '-' }}</p>

                            @feature('library_reviews')
                                <div class="small mb-2">
                                    <i class="bi bi-star-fill text-warning" aria-hidden="true"></i>
                                    <strong>{{ number_format((float) $book->rating_avg, 1) }}</strong>
                                    <span class="text-muted">({{ $book->rating_count }} ulasan)</span>
                                </div>
                                @php($existingReview = $myReviews->get($book->id))
                                @if ($existingReview)
                                    <div class="mt-auto">
                                        <x-status-badge
                                            :color="$existingReview->status->badgeColor()"
                                            :label="'Ulasan Anda: ' . $existingReview->rating . '★ (' . $existingReview->status->label() . ')'"
                                        />
                                    </div>
                                @elseif (in_array($book->id, $borrowedBookIds, true))
                                    <form method="POST" action="{{ route('library.reviews.store', $book) }}" class="mt-auto border-top pt-2">
                                        @csrf
                                        <div class="d-flex gap-2 align-items-center mb-2">
                                            <label for="rate_{{ $book->id }}" class="visually-hidden">Rating buku {{ $book->title }}</label>
                                            <select id="rate_{{ $book->id }}" name="rating" class="form-select form-select-sm" style="width: auto;" required>
                                                <option value="5">5 ★</option>
                                                <option value="4">4 ★</option>
                                                <option value="3">3 ★</option>
                                                <option value="2">2 ★</option>
                                                <option value="1">1 ★</option>
                                            </select>
                                            <button type="submit" class="btn btn-outline-warning btn-sm flex-grow-1">Beri Bintang</button>
                                        </div>
                                        @if (! ($isElementaryStudent ?? false))
                                            <label for="comm_{{ $book->id }}" class="visually-hidden">Komentar untuk {{ $book->title }}</label>
                                            <input type="text" id="comm_{{ $book->id }}" name="comment" class="form-control form-control-sm" placeholder="Tulis komentar singkat (opsional)" maxlength="500">
                                        @endif
                                    </form>
                                @endif
                            @endfeature
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <x-empty-state icon="bi-search" title="Tidak ada buku ditemukan" message="Coba kata kunci lain atau klik Reset filter." :actionUrl="route('library.catalog')" actionLabel="Reset Filter" />
                </div>
            @endforelse
        </div>

        <div class="mt-3">{{ $books->links() }}</div>
    </x-adminlte-card>
@endsection
