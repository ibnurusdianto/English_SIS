@extends('adminlte::page')

@section('title', 'Penyusutan Koleksi (Weeding)')

@section('content_header')
    <x-page-header
        title="Penyusutan Koleksi Buku (Weeding)"
        subtitle="Catat pengurangan eksemplar rusak, usang, atau hilang sambil menjaga riwayat transaksi"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Penyusutan Koleksi']]"
    >
        <x-slot:actions>
            <a href="{{ route('library.weedings.pdf', request()->query()) }}" class="btn btn-danger btn-sm" data-no-loading="true">
                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Berita Acara PDF
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <x-adminlte-card title="Catat Penyusutan Buku" theme="danger" outline class="mb-3">
                <form method="POST" action="{{ route('library.weedings.store') }}" data-confirm="Proses penyusutan akan mengurangi stok buku. Lanjutkan?">
                    @csrf
                    <div class="mb-2">
                        <x-form-field name="book_id" type="select" label="Pilih Buku" required>
                            <option value="">Pilih Koleksi</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" @selected((string) old('book_id') === (string) $book->id)>
                                    [{{ $book->code }}] {{ $book->title }} (Tersedia: {{ $book->available_stock }})
                                </option>
                            @endforeach
                        </x-form-field>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><x-form-field name="weeding_date" type="date" label="Tanggal" :value="now('Asia/Jakarta')->toDateString()" required /></div>
                        <div class="col-6"><x-form-field name="quantity" type="number" label="Jumlah" value="1" min="1" required /></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <x-form-field name="reason" type="select" label="Alasan" required>
                                @foreach ($reasons as $reason)
                                    <option value="{{ $reason->value }}">{{ $reason->label() }}</option>
                                @endforeach
                            </x-form-field>
                        </div>
                        <div class="col-6">
                            <x-form-field name="action" type="select" label="Tindakan" required>
                                @foreach ($actions as $action)
                                    <option value="{{ $action->value }}">{{ $action->label() }}</option>
                                @endforeach
                            </x-form-field>
                        </div>
                    </div>
                    <div class="mb-2"><x-form-field name="condition_note" label="Kondisi Fisik" placeholder="Contoh: Jilid lepas / Halaman robek" required /></div>
                    <div class="mb-3"><x-form-field name="notes" type="textarea" label="Catatan Tambahan" rows="2" /></div>
                    <button type="submit" class="btn btn-danger btn-sm w-100">Simpan Penyusutan</button>
                </form>
            </x-adminlte-card>

            <x-adminlte-card title="Kandidat Weeding (Usang / Rating Rendah)" theme="warning" outline>
                <ul class="list-group list-group-flush">
                    @forelse ($candidates as $cand)
                        <li class="list-group-item px-0">
                            <div class="fw-semibold">{{ $cand->title }}</div>
                            <small class="text-muted"><code>{{ $cand->code }}</code> | Tahun: {{ $cand->published_year ?? '-' }} | Rating: {{ number_format((float) $cand->rating_avg, 1) }}</small>
                        </li>
                    @empty
                        <li class="list-group-item text-muted text-center px-0">Tidak ada kandidat weeding otomatis saat ini.</li>
                    @endforelse
                </ul>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-8">
            <x-adminlte-card title="Riwayat Penyusutan Koleksi" theme="primary" outline>
                <form method="GET" action="{{ route('library.weedings.index') }}" class="row g-2 mb-3 align-items-end">
                    <div class="col-12 col-md-5">
                        <label for="wd_search" class="form-label form-label-sm">Cari</label>
                        <input type="text" id="wd_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nomor batch atau judul buku...">
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="wd_reason" class="form-label form-label-sm">Alasan</label>
                        <select id="wd_reason" name="reason" class="form-select form-select-sm">
                            <option value="">Semua Alasan</option>
                            @foreach ($reasons as $reason)
                                <option value="{{ $reason->value }}" @selected(($filters['reason'] ?? '') === $reason->value)>{{ $reason->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        <a href="{{ route('library.weedings.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Batch &amp; Tanggal</th>
                            <th scope="col">Buku</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Alasan &amp; Kondisi</th>
                            <th scope="col" class="d-none d-md-table-cell">Tindakan</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($weedings as $w)
                        <tr>
                            <td>
                                <code>{{ $w->batch_code }}</code>
                                <div class="small text-muted">{{ $w->weeding_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $w->book?->title ?? '-' }}</div>
                                <small class="text-muted"><code>{{ $w->book?->code }}</code></small>
                            </td>
                            <td>{{ $w->quantity }} eks</td>
                            <td>
                                <x-status-badge color="warning" :label="$w->reason->label()" />
                                <div class="small text-muted mt-1">{{ $w->condition_note }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <x-status-badge color="secondary" :label="$w->action->label()" />
                                <div class="small text-muted mt-1">Petugas: {{ $w->officer?->name ?? '-' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state icon="bi-archive" title="Belum ada riwayat penyusutan koleksi" /></td>
                        </tr>
                    @endforelse
                    <x-slot:footer>{{ $weedings->links() }}</x-slot:footer>
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
