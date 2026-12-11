@extends('adminlte::page')

@section('title', 'Sirkulasi Peminjaman & Pengembalian')

@section('content_header')
    <x-page-header
        title="Sirkulasi Peminjaman &amp; Pengembalian"
        subtitle="Pantau transaksi pinjam, perpanjangan, pengembalian, dan buku hilang"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Sirkulasi Pinjam']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('library.reports.loans.excel', request()->query())"
                :pdfUrl="route('library.reports.loans.pdf', request()->query())"
            />
            <a href="{{ route('library.loans.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Catat Peminjaman
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Transaksi Peminjaman" theme="primary" outline>
        <form method="GET" action="{{ route('library.loans.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="ln_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="ln_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode transaksi, buku, anggota...">
            </div>
            <div class="col-6 col-md-2">
                <label for="ln_status" class="form-label form-label-sm">Status</label>
                <select id="ln_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="ln_start" class="form-label form-label-sm">Dari Tanggal</label>
                <input type="date" id="ln_start" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2">
                <label for="ln_end" class="form-label form-label-sm">Sampai Tanggal</label>
                <input type="date" id="ln_end" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('library.loans.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Buku</th>
                    <th scope="col">Peminjam</th>
                    <th scope="col">Tanggal &amp; Jatuh Tempo</th>
                    <th scope="col" class="d-none d-lg-table-cell">Perpanjangan</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($loans as $loan)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $loan->loan_code }}</code></td>
                    <td>
                        <div class="fw-semibold text-break">{{ $loan->book?->title ?? '-' }}</div>
                        <small class="text-muted"><code>{{ $loan->book?->code }}</code></small>
                    </td>
                    <td>
                        <div>{{ $loan->member->user->name }}</div>
                        <small class="text-muted"><code>{{ $loan->member->member_code }}</code></small>
                    </td>
                    <td>
                        <div>{{ $loan->borrowed_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }} &rarr; <strong>{{ $loan->due_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</strong></div>
                        @if ($loan->returned_at)
                            <small class="text-success">Kembali: {{ $loan->returned_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</small>
                        @elseif ($loan->isLate())
                            <small class="text-danger fw-semibold">Melewati jatuh tempo</small>
                        @endif
                    </td>
                    <td class="d-none d-lg-table-cell">{{ $loan->renewals_count }} / {{ config('library.max_renewals') }}</td>
                    <td><x-status-badge :color="$loan->status->badgeClass()" :label="$loan->status->label()" /></td>
                    <td class="text-end">
                        @if (in_array($loan->status->value, ['borrowed', 'overdue'], true))
                            <div class="table-actions">
                                <form method="POST" action="{{ route('library.loans.return', $loan) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
                                </form>
                                <form method="POST" action="{{ route('library.loans.renew', $loan) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Perpanjang</button>
                                </form>
                                <form method="POST" action="{{ route('library.loans.return', $loan) }}" data-confirm="Tandai buku pada transaksi ini sebagai HILANG?">
                                    @csrf
                                    <input type="hidden" name="mark_lost" value="1">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hilang</button>
                                </form>
                            </div>
                        @else
                            <span class="text-muted small">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state icon="bi-arrow-left-right" title="Belum ada transaksi peminjaman" :actionUrl="route('library.loans.create')" actionLabel="Catat Peminjaman" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $loans->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
