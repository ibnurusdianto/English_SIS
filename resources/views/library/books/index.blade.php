@extends('adminlte::page')

@section('title', 'Data Buku Perpustakaan')

@section('content_header')
    <x-page-header
        title="Data Buku Perpustakaan"
        subtitle="Kelola koleksi buku, stok eksemplar, harga, dan sampul"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Data Buku']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('library.reports.books.excel', request()->query())"
                :pdfUrl="route('library.reports.books.pdf', request()->query())"
            />
            <a href="{{ route('library.books.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Buku
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Koleksi Buku" theme="primary" outline>
        <form method="GET" action="{{ route('library.books.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="bk_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="bk_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari judul, pengarang, ISBN, kode...">
            </div>
            <div class="col-6 col-md-3">
                <label for="bk_cat" class="form-label form-label-sm">Kategori</label>
                <select id="bk_cat" name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="bk_status" class="form-label form-label-sm">Ketersediaan</label>
                <select id="bk_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('library.books.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Judul &amp; Pengarang</th>
                    <th scope="col" class="d-none d-md-table-cell">Kategori</th>
                    <th scope="col" class="d-none d-lg-table-cell">Level</th>
                    <th scope="col">Stok</th>
                    <th scope="col" class="d-none d-lg-table-cell">Lokasi</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($books as $book)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $book->code }}</code></td>
                    <td>
                        <div class="fw-semibold text-break">{{ $book->title }}</div>
                        <small class="text-muted">{{ $book->author }} {{ $book->isbn ? '• ISBN: '.$book->isbn : '' }}</small>
                        <div class="small text-muted d-sm-none"><code>{{ $book->code }}</code></div>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $book->category }}</td>
                    <td class="d-none d-lg-table-cell">{{ $book->reading_level ?? '-' }}</td>
                    <td>{{ $book->available_stock }} / {{ $book->total_stock }}</td>
                    <td class="d-none d-lg-table-cell">{{ $book->location ?? '-' }}</td>
                    <td><x-status-badge :color="$book->status->badgeClass()" :label="$book->status->label()" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('library.books.show', $book) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('library.books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <x-confirm-delete :action="route('library.books.destroy', $book)" confirm="Hapus buku ini?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"><x-empty-state icon="bi-book" title="Belum ada data buku" :actionUrl="route('library.books.create')" actionLabel="Tambah Buku" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $books->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
