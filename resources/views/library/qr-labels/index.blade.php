@extends('adminlte::page')

@section('title', 'Cetak Label QR Buku')

@section('content_header')
    <x-page-header
        title="Cetak Label QR Buku (Batch PDF)"
        subtitle="Pilih buku atau rentang kode untuk mencetak stiker label QR"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Label QR Buku']]"
        :backUrl="route('library.books.index')"
        backLabel="Daftar Buku"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Filter Koleksi Buku" theme="info" outline class="mb-3">
        <form method="GET" action="{{ route('library.qr-labels.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label for="qr_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="qr_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode / judul...">
            </div>
            <div class="col-6 col-md-3">
                <label for="qr_cat" class="form-label form-label-sm">Kategori</label>
                <select id="qr_cat" name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="qr_from" class="form-label form-label-sm">Kode Dari</label>
                <input type="text" id="qr_from" name="code_from" value="{{ $filters['code_from'] ?? '' }}" class="form-control form-control-sm" placeholder="BK-001">
            </div>
            <div class="col-6 col-md-2">
                <label for="qr_to" class="form-label form-label-sm">Kode Sampai</label>
                <input type="text" id="qr_to" name="code_to" value="{{ $filters['code_to'] ?? '' }}" class="form-control form-control-sm" placeholder="BK-099">
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('library.qr-labels.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </x-adminlte-card>

    <x-adminlte-card title="Pilih Buku &amp; Pengaturan Cetak" theme="primary" outline>
        <form method="POST" action="{{ route('library.qr-labels.print') }}" data-no-loading="true">
            @csrf
            <div class="row g-3 mb-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="qr_layout" class="form-label form-label-sm">Ukuran Label A4</label>
                    <select id="qr_layout" name="layout" class="form-select form-select-sm">
                        <option value="3x7">3 Kolom x 7 Baris (21 label/hal)</option>
                        <option value="4x10">4 Kolom x 10 Baris (40 label/hal)</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="qr_copies" class="form-label form-label-sm">Salinan</label>
                    <input type="number" id="qr_copies" name="copies" value="1" min="1" max="20" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-3">
                    <small class="text-muted">Batas per batch: <strong>{{ $maxBatch }} stiker</strong>.</small>
                </div>
                <div class="col-12 col-md-3 text-md-end">
                    <button type="submit" class="btn btn-danger btn-sm w-100 w-md-auto">
                        <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Unduh PDF Label QR
                    </button>
                </div>
            </div>

            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th scope="col" style="width: 40px;">
                            <input type="checkbox" id="checkAllBooks" class="form-check-input" aria-label="Pilih semua buku">
                        </th>
                        <th scope="col">Kode Buku</th>
                        <th scope="col">Judul</th>
                        <th scope="col" class="d-none d-md-table-cell">Pengarang</th>
                        <th scope="col" class="d-none d-md-table-cell">Kategori</th>
                        <th scope="col" class="d-none d-lg-table-cell">Lokasi</th>
                    </tr>
                </x-slot:head>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" class="form-check-input book-checkbox" aria-label="Pilih {{ $book->title }}">
                        </td>
                        <td><code>{{ $book->code }}</code></td>
                        <td>{{ $book->title }}</td>
                        <td class="d-none d-md-table-cell">{{ $book->author }}</td>
                        <td class="d-none d-md-table-cell">{{ $book->category }}</td>
                        <td class="d-none d-lg-table-cell">{{ $book->location ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"><x-empty-state title="Tidak ada buku yang cocok" /></td>
                    </tr>
                @endforelse
                <x-slot:footer>{{ $books->links() }}</x-slot:footer>
            </x-data-table>
        </form>
    </x-adminlte-card>
@endsection

@push('js')
<script>
document.getElementById('checkAllBooks')?.addEventListener('change', function () {
    document.querySelectorAll('.book-checkbox').forEach((cb) => {
        cb.checked = this.checked;
    });
});
</script>
@endpush
