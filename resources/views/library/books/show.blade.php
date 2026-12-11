@extends('adminlte::page')

@section('title', $book->title)

@section('content_header')
    <x-page-header
        :title="$book->title"
        :breadcrumbs="[['label' => 'Data Buku', 'url' => route('library.books.index')], ['label' => $book->title]]"
        :backUrl="auth()->user()?->can('manage', \App\Models\Book::class) ? route('library.books.index') : route('library.catalog')"
        :backLabel="auth()->user()?->can('manage', \App\Models\Book::class) ? 'Kembali' : 'Kembali ke Katalog'"
    >
        <x-slot:actions>
            @can('manage', \App\Models\Book::class)
                <a href="{{ route('library.books.edit', $book) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil me-1" aria-hidden="true"></i> Ubah Buku
                </a>
            @endcan
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Detail Buku" theme="primary" outline>
                @if ($book->cover_path)
                    <div class="mb-3 book-cover-box rounded">
                        <img src="{{ route('library.books.cover', $book) }}" alt="Sampul {{ $book->title }}" class="img-fluid" loading="lazy">
                    </div>
                @endif
                <table class="table table-sm mb-0">
                    <tr><th scope="row">Kode</th><td><code>{{ $book->code }}</code></td></tr>
                    <tr><th scope="row">Judul</th><td>{{ $book->title }}</td></tr>
                    <tr><th scope="row">Pengarang</th><td>{{ $book->author }}</td></tr>
                    <tr><th scope="row">Kategori</th><td>{{ $book->category }}</td></tr>
                    <tr><th scope="row">ISBN</th><td>{{ $book->isbn ?? '-' }}</td></tr>
                    <tr><th scope="row">Penerbit / Tahun</th><td>{{ $book->publisher ?? '-' }} ({{ $book->published_year ?? '-' }})</td></tr>
                    <tr><th scope="row">Level Bacaan</th><td>{{ $book->reading_level ?? '-' }}</td></tr>
                    <tr><th scope="row">Harga</th><td>Rp {{ number_format((int) ($book->price ?? 0), 0, ',', '.') }}</td></tr>
                    <tr><th scope="row">Stok</th><td>{{ $book->available_stock }} tersedia dari {{ $book->total_stock }}</td></tr>
                    <tr><th scope="row">Lokasi</th><td>{{ $book->location ?? '-' }}</td></tr>
                    <tr><th scope="row">Status</th><td><x-status-badge :color="$book->status->badgeClass()" :label="$book->status->label()" /></td></tr>
                </table>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Riwayat Peminjaman Buku" theme="info" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                            <th scope="col">Peminjam</th>
                            <th scope="col">Tgl Pinjam</th>
                            <th scope="col" class="d-none d-md-table-cell">Jatuh Tempo</th>
                            <th scope="col">Status</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($book->loans as $loan)
                        <tr>
                            <td class="d-none d-sm-table-cell"><code>{{ $loan->loan_code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $loan->member->user->name }}</div>
                                <small class="text-muted d-sm-none"><code>{{ $loan->loan_code }}</code></small>
                            </td>
                            <td>{{ $loan->borrowed_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                            <td class="d-none d-md-table-cell">{{ $loan->due_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                            <td><x-status-badge :color="$loan->status->badgeClass()" :label="$loan->status->label()" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state title="Belum ada riwayat peminjaman" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
