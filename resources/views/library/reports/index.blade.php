@extends('adminlte::page')

@section('title', 'Laporan Perpustakaan')

@section('content_header')
    <x-page-header
        title="Laporan Buku, Anggota &amp; Transaksi Perpustakaan"
        subtitle="Filter dan unduh laporan Excel atau PDF"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Laporan']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Filter Laporan Perpustakaan" theme="secondary" outline class="mb-3">
        <form method="GET" action="{{ route('library.reports.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label for="lrep_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="lrep_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari buku, anggota, transaksi...">
            </div>
            <div class="col-6 col-md-2">
                <label for="lrep_cat" class="form-label form-label-sm">Kategori</label>
                <select id="lrep_cat" name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="lrep_start" class="form-label form-label-sm">Dari Tanggal</label>
                <input type="date" id="lrep_start" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2">
                <label for="lrep_end" class="form-label form-label-sm">Sampai Tanggal</label>
                <input type="date" id="lrep_end" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Terapkan</button>
                <a href="{{ route('library.reports.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </x-adminlte-card>

    <div class="row g-3">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 class="card-title h5 mb-0">Laporan Buku</h2>
                    <x-export-buttons
                        :excelUrl="route('library.reports.books.excel', request()->query())"
                        :pdfUrl="route('library.reports.books.pdf', request()->query())"
                    />
                </div>
                <div class="card-body">
                    <x-data-table compact>
                        <x-slot:head>
                            <tr>
                                <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                                <th scope="col">Judul</th>
                                <th scope="col" class="d-none d-md-table-cell">Pengarang</th>
                                <th scope="col" class="d-none d-lg-table-cell">Kategori</th>
                                <th scope="col">Stok</th>
                                <th scope="col">Status</th>
                            </tr>
                        </x-slot:head>
                        @forelse ($books as $book)
                            <tr>
                                <td class="d-none d-sm-table-cell"><code>{{ $book->code }}</code></td>
                                <td>{{ $book->title }}</td>
                                <td class="d-none d-md-table-cell">{{ $book->author }}</td>
                                <td class="d-none d-lg-table-cell">{{ $book->category }}</td>
                                <td>{{ $book->available_stock }} / {{ $book->total_stock }}</td>
                                <td><x-status-badge :color="$book->status->badgeClass()" :label="$book->status->label()" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-empty-state title="Tidak ada data buku" /></td></tr>
                        @endforelse
                        <x-slot:footer>{{ $books->links() }}</x-slot:footer>
                    </x-data-table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card card-outline card-info">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 class="card-title h5 mb-0">Laporan Anggota</h2>
                    <x-export-buttons
                        :excelUrl="route('library.reports.members.excel', request()->query())"
                        :pdfUrl="route('library.reports.members.pdf', request()->query())"
                    />
                </div>
                <div class="card-body">
                    <x-data-table compact>
                        <x-slot:head>
                            <tr>
                                <th scope="col" class="d-none d-sm-table-cell">No. Anggota</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Tipe</th>
                                <th scope="col">Pinjaman Aktif</th>
                                <th scope="col" class="d-none d-md-table-cell">Total Riwayat</th>
                            </tr>
                        </x-slot:head>
                        @forelse ($members as $member)
                            <tr>
                                <td class="d-none d-sm-table-cell"><code>{{ $member->member_code }}</code></td>
                                <td>{{ $member->user->name }}</td>
                                <td>{{ $member->member_type->label() }}</td>
                                <td>{{ $member->active_loans_count }}</td>
                                <td class="d-none d-md-table-cell">{{ $member->loans_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="Tidak ada data anggota" /></td></tr>
                        @endforelse
                        <x-slot:footer>{{ $members->links() }}</x-slot:footer>
                    </x-data-table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card card-outline card-success">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 class="card-title h5 mb-0">Laporan Transaksi Peminjaman</h2>
                    <x-export-buttons
                        :excelUrl="route('library.reports.loans.excel', request()->query())"
                        :pdfUrl="route('library.reports.loans.pdf', request()->query())"
                    />
                </div>
                <div class="card-body">
                    <x-data-table compact>
                        <x-slot:head>
                            <tr>
                                <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                                <th scope="col">Buku</th>
                                <th scope="col">Anggota</th>
                                <th scope="col" class="d-none d-md-table-cell">Pinjam</th>
                                <th scope="col" class="d-none d-md-table-cell">Jatuh Tempo</th>
                                <th scope="col">Status</th>
                            </tr>
                        </x-slot:head>
                        @forelse ($loans as $loan)
                            <tr>
                                <td class="d-none d-sm-table-cell"><code>{{ $loan->loan_code }}</code></td>
                                <td>{{ $loan->book?->title ?? '-' }}</td>
                                <td>{{ $loan->member->user->name }}</td>
                                <td class="d-none d-md-table-cell">{{ $loan->borrowed_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                                <td class="d-none d-md-table-cell">{{ $loan->due_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                                <td><x-status-badge :color="$loan->status->badgeClass()" :label="$loan->status->label()" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-empty-state title="Tidak ada data transaksi" /></td></tr>
                        @endforelse
                        <x-slot:footer>{{ $loans->links() }}</x-slot:footer>
                    </x-data-table>
                </div>
            </div>
        </div>
    </div>
@endsection
