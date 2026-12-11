@extends('adminlte::page')

@section('title', 'Buku Tamu Perpustakaan')

@section('content_header')
    <x-page-header
        title="Buku Tamu Perpustakaan"
        subtitle="Catat kunjungan harian pembaca dan ekspor rekap kunjungan"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Buku Tamu']]"
    >
        <x-slot:actions>
            <a href="{{ route('library.guestbook.public') }}" target="_blank" rel="noopener" class="btn btn-outline-info btn-sm">
                <i class="bi bi-tablet me-1" aria-hidden="true"></i> Mode Kiosk Tablet
            </a>
            <a href="{{ route('library.guestbook.excel', request()->query()) }}" class="btn btn-success btn-sm" data-no-loading="true">
                <i class="bi bi-file-earmark-excel me-1" aria-hidden="true"></i> Ekspor Excel
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Statistik Kunjungan 14 Hari Terakhir" theme="info" outline>
                @if ($chartLabels !== [])
                    <x-adminlte-chart
                        id="guestbookDailyChart"
                        type="bar"
                        :series="[['name' => 'Jumlah Pengunjung', 'data' => $chartValues]]"
                        :categories="$chartLabels"
                        height="260px"
                    />
                @else
                    <x-empty-state icon="bi-bar-chart" title="Belum ada data statistik" message="Belum ada kunjungan tercatat dalam 14 hari terakhir." />
                @endif
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Catat Kunjungan (Petugas)" theme="primary" outline>
                <form method="POST" action="{{ route('library.guestbook.store') }}">
                    @csrf
                    <input type="text" name="website_hp" value="" class="d-none" tabindex="-1" autocomplete="off">
                    <div class="mb-2"><x-form-field name="name" label="Nama Pengunjung" required /></div>
                    <div class="mb-2"><x-form-field name="affiliation" label="Kelas / Instansi" placeholder="Contoh: Kelas SMP-A / Tamu" required /></div>
                    <div class="mb-2"><x-form-field name="purpose" label="Tujuan Kunjungan" placeholder="Baca di tempat / Pinjam buku" required /></div>
                    <div class="mb-3"><x-form-field name="notes" label="Catatan" help="Opsional" /></div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Kunjungan</button>
                </form>
            </x-adminlte-card>
        </div>
    </div>

    <x-adminlte-card title="Riwayat Kunjungan Perpustakaan" theme="primary" outline>
        <form method="GET" action="{{ route('library.guestbook.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="gb_idx_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="gb_idx_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama, kelas, tujuan...">
            </div>
            <div class="col-6 col-md-3">
                <label for="gb_idx_start" class="form-label form-label-sm">Dari Tanggal</label>
                <input type="date" id="gb_idx_start" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
                <label for="gb_idx_end" class="form-label form-label-sm">Sampai Tanggal</label>
                <input type="date" id="gb_idx_end" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('library.guestbook.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Waktu</th>
                    <th scope="col">Nama Pengunjung</th>
                    <th scope="col" class="d-none d-sm-table-cell">Kelas / Instansi</th>
                    <th scope="col">Tujuan</th>
                    <th scope="col" class="d-none d-md-table-cell">Catatan</th>
                </tr>
            </x-slot:head>
            @forelse ($entries as $entry)
                <tr>
                    <td>{{ $entry->visited_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }} WIB</td>
                    <td>
                        <div class="fw-semibold">{{ $entry->name }}</div>
                        <small class="text-muted d-sm-none">{{ $entry->affiliation }}</small>
                    </td>
                    <td class="d-none d-sm-table-cell">{{ $entry->affiliation }}</td>
                    <td>{{ $entry->purpose }}</td>
                    <td class="d-none d-md-table-cell">{{ $entry->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"><x-empty-state icon="bi-journal-check" title="Belum ada catatan pengunjung" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $entries->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
