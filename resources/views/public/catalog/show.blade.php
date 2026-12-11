@extends('layouts.public')

@section('title', $book->title)
@section('meta_description', $book->title . ' oleh ' . $book->author . ' - ' . ($book->reading_level ?? 'Umum'))

@section('content')
    <div class="mb-3">
        <a href="{{ route('public.catalog.index') }}" class="btn btn-outline-secondary public-tap-target px-3">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Katalog
        </a>
    </div>

    <article class="bg-white rounded-3 shadow-sm p-3 p-md-4 mb-4">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-md-4">
                <div class="book-cover-box book-cover-box--tall rounded-3">
                    @if ($book->cover_path)
                        <img src="{{ route('public.catalog.cover', $book) }}"
                             alt="Sampul buku {{ $book->title }}"
                             class="img-fluid"
                             loading="lazy">
                    @else
                        <i class="bi bi-book text-primary" style="font-size: 5rem;" aria-hidden="true"></i>
                    @endif
                </div>
            </div>
            <div class="col-12 col-md-8">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge text-bg-info fs-6">{{ $book->reading_level ?? 'Umum' }}</span>
                    <span class="badge text-bg-light border text-dark fs-6">{{ $book->category }}</span>
                    @if ($book->available_stock > 0)
                        <x-status-badge color="success" label="Tersedia" class="fs-6" />
                    @else
                        <x-status-badge color="warning" label="Sedang Dipinjam" class="fs-6" />
                    @endif
                </div>
                <h1 class="h2 fw-bold mb-1 text-break">{{ $book->title }}</h1>
                <p class="text-muted fs-5 mb-3">Oleh {{ $book->author }}</p>

                <div class="mb-3 fs-5">
                    <i class="bi bi-star-fill text-warning" aria-hidden="true"></i>
                    <strong>{{ number_format((float) $book->rating_avg, 1) }}</strong> / 5.0
                    <span class="text-muted fs-6">({{ $book->rating_count }} ulasan pembaca)</span>
                </div>

                <dl class="row mb-3">
                    <dt class="col-4 col-sm-3">Kode Buku</dt>
                    <dd class="col-8 col-sm-9"><code>{{ $book->code }}</code></dd>
                    <dt class="col-4 col-sm-3">Penerbit</dt>
                    <dd class="col-8 col-sm-9">{{ $book->publisher ?? '-' }} {{ $book->published_year ? '(' . $book->published_year . ')' : '' }}</dd>
                    <dt class="col-4 col-sm-3">Lokasi Rak</dt>
                    <dd class="col-8 col-sm-9">{{ $book->location ?? 'Rak Perpustakaan Utama' }}</dd>
                </dl>

                @if ($book->description)
                    <p class="mb-0">{{ $book->description }}</p>
                @endif
            </div>
        </div>
    </article>

    @feature('library_reviews')
        <section class="bg-white rounded-3 shadow-sm p-3 p-md-4 mb-4" aria-labelledby="reviews-heading">
            <h2 class="h5 fw-bold mb-3" id="reviews-heading">Ulasan Pembaca</h2>
            @forelse ($book->approvedReviews as $review)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <strong>{{ $review->user?->name ?? 'Pembaca' }}</strong>
                        <span class="text-warning" aria-label="Rating {{ $review->rating }} dari 5 bintang">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}" aria-hidden="true"></i>
                            @endfor
                        </span>
                    </div>
                    @if ($review->comment)
                        <p class="mb-1 mt-1">{{ $review->comment }}</p>
                    @endif
                    <small class="text-muted">{{ $review->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</small>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada ulasan yang ditampilkan untuk buku ini.</p>
            @endforelse
        </section>
    @endfeature

    @if ($recommended->isNotEmpty())
        <section class="bg-white rounded-3 shadow-sm p-3 p-md-4" aria-labelledby="rec-heading">
            <h2 class="h5 fw-bold mb-3" id="rec-heading">Rekomendasi Buku Jenjang Serupa</h2>
            <div class="row g-3">
                @foreach ($recommended as $rec)
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="border rounded-3 p-3 h-100 d-flex flex-column">
                            <h3 class="h6 fw-bold mb-1 text-break">{{ $rec->title }}</h3>
                            <p class="small text-muted mb-2 text-truncate">{{ $rec->author }}</p>
                            <a href="{{ route('public.catalog.show', $rec) }}" class="btn btn-sm btn-outline-primary public-tap-target mt-auto">Lihat</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
