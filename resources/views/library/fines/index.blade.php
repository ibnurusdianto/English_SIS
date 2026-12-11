@extends('adminlte::page')

@section('title', 'Denda Keterlambatan Perpustakaan')

@section('content_header')
    <x-page-header
        title="Denda Keterlambatan Buku"
        subtitle="Kelola pembayaran, penghapusan denda, dan hari libur perpustakaan"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Denda']]"
    >
        <x-slot:actions>
            <form method="POST" action="{{ route('library.fines.sync-running') }}">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm">
                    <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i> Hitung Ulang Denda Berjalan
                </button>
            </form>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box :title="'Rp ' . number_format($totals['unpaid'], 0, ',', '.')" text="Total Denda Belum Lunas / Berjalan" icon="bi bi-cash-coin" theme="danger" />
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box :title="'Rp ' . number_format($totals['paid'], 0, ',', '.')" text="Total Denda Lunas" icon="bi bi-check-circle-fill" theme="success" />
        </div>
        <div class="col-12 col-md-4">
            <x-adminlte-small-box :title="'Rp ' . number_format($totals['waived'], 0, ',', '.')" text="Total Denda Dihapuskan" icon="bi bi-shield-x" theme="secondary" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <x-adminlte-card title="Daftar Denda Peminjaman" theme="primary" outline>
                <form method="GET" action="{{ route('library.fines.index') }}" class="row g-2 mb-3 align-items-end">
                    <div class="col-12 col-md-6">
                        <label for="fin_search" class="form-label form-label-sm">Cari</label>
                        <input type="text" id="fin_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode pinjam, judul buku, nama anggota...">
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="fin_status" class="form-label form-label-sm">Status</label>
                        <select id="fin_status" name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                        <a href="{{ route('library.fines.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Transaksi</th>
                            <th scope="col">Anggota</th>
                            <th scope="col" class="d-none d-md-table-cell">Telat</th>
                            <th scope="col">Nominal</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($fines as $fine)
                        <tr>
                            <td>
                                <code>{{ $fine->loan->loan_code }}</code>
                                <div class="small fw-semibold">{{ $fine->loan->book?->title ?? '-' }}</div>
                            </td>
                            <td>
                                <div>{{ $fine->member->user->name }}</div>
                                <small class="text-muted">{{ $fine->member->member_code }}</small>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $fine->days_late }} hari</td>
                            <td class="fw-bold">Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                            <td>
                                <x-status-badge :color="$fine->status->badgeColor()" :label="$fine->status->label()" />
                                @if ($fine->waived_reason)
                                    <div class="small text-muted mt-1">Alasan: {{ $fine->waived_reason }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                @if (! $fine->isSettled())
                                    <div class="table-actions">
                                        <form method="POST" action="{{ route('library.fines.pay', $fine) }}" data-confirm="Tandai denda ini sudah dibayar lunas?">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-check2 me-1" aria-hidden="true"></i> Bayar
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#waiveModal{{ $fine->id }}">
                                            <i class="bi bi-x-circle me-1" aria-hidden="true"></i> Hapuskan
                                        </button>
                                    </div>

                                    <div class="modal fade text-start" id="waiveModal{{ $fine->id }}" tabindex="-1" aria-labelledby="waiveTitle{{ $fine->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                            <form method="POST" action="{{ route('library.fines.waive', $fine) }}" class="modal-content">
                                                @csrf
                                                <div class="modal-header">
                                                    <h2 class="modal-title h5" id="waiveTitle{{ $fine->id }}">Hapuskan Denda {{ $fine->loan->loan_code }}</h2>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="mb-2">Nominal: <strong>Rp {{ number_format($fine->amount, 0, ',', '.') }}</strong></p>
                                                    <label for="waive_reason_{{ $fine->id }}" class="form-label">Alasan Penghapusan Denda <span class="text-danger">*</span></label>
                                                    <textarea id="waive_reason_{{ $fine->id }}" name="waived_reason" rows="3" class="form-control" required minlength="5" placeholder="Contoh: Siswa sakit dan telah melampirkan surat dokter"></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Hapuskan Denda</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <small class="text-muted">{{ $fine->paid_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? '-' }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-empty-state icon="bi-cash" title="Belum ada data denda keterlambatan" /></td>
                        </tr>
                    @endforelse
                    <x-slot:footer>{{ $fines->links() }}</x-slot:footer>
                </x-data-table>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-4">
            <x-adminlte-card title="Hari Libur (Dikecualikan)" theme="info" outline>
                <form method="POST" action="{{ route('library.fines.holidays.store') }}" class="mb-3">
                    @csrf
                    <div class="mb-2">
                        <x-form-field name="holiday_date" type="date" label="Tanggal Libur" required />
                    </div>
                    <div class="mb-3">
                        <x-form-field name="name" label="Keterangan" placeholder="Contoh: Libur Nasional" required />
                    </div>
                    <button type="submit" class="btn btn-info btn-sm w-100 text-white">Tambah Hari Libur</button>
                </form>

                <ul class="list-group list-group-flush">
                    @forelse ($holidays as $holiday)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 gap-2">
                            <div>
                                <div class="fw-semibold">{{ $holiday->name }}</div>
                                <small class="text-muted">{{ $holiday->holiday_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</small>
                            </div>
                            <x-confirm-delete :action="route('library.fines.holidays.destroy', $holiday)" label="" confirm="Hapus hari libur ini?" />
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center px-0">Belum ada hari libur terdaftar.</li>
                    @endforelse
                </ul>
            </x-adminlte-card>
        </div>
    </div>
@endsection
