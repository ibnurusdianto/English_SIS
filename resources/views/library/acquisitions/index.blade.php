@extends('adminlte::page')

@section('title', 'Pengadaan Koleksi Buku')

@section('content_header')
    <x-page-header
        title="Pengadaan Koleksi Buku"
        subtitle="Kelola usulan pengadaan dan terima koleksi otomatis ke inventaris"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Pengadaan Koleksi']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('library.acquisitions.excel', request()->query())"
                :pdfUrl="route('library.acquisitions.pdf', request()->query())"
            />
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <x-adminlte-card title="Catat Usulan / Pengadaan Baru" theme="primary" outline>
                <form method="POST" action="{{ route('library.acquisitions.store') }}">
                    @csrf
                    <div class="mb-2"><x-form-field name="title" label="Judul Buku" required /></div>
                    <div class="mb-2"><x-form-field name="author" label="Pengarang" required /></div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><x-form-field name="isbn" label="ISBN" /></div>
                        <div class="col-6"><x-form-field name="publisher" label="Penerbit" /></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><x-form-field name="category" label="Kategori" value="Grammar" required /></div>
                        <div class="col-6">
                            <x-form-field name="reading_level" type="select" label="Jenjang" required>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="Umum">Umum</option>
                            </x-form-field>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><x-form-field name="quantity" type="number" label="Jumlah" value="2" min="1" required /></div>
                        <div class="col-6"><x-form-field name="estimated_price" type="number" label="Harga (Rp)" value="65000" min="0" required /></div>
                    </div>
                    <div class="mb-3"><x-form-field name="reason" type="textarea" label="Alasan Pengadaan" rows="2" /></div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Usulan</button>
                </form>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-8">
            <x-adminlte-card title="Daftar Pengadaan &amp; Status" theme="info" outline>
                <form method="GET" action="{{ route('library.acquisitions.index') }}" class="row g-2 mb-3 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="acq_search" class="form-label form-label-sm">Cari</label>
                        <input type="text" id="acq_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari judul, pengarang, ISBN...">
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="acq_status" class="form-label form-label-sm">Status</label>
                        <select id="acq_status" name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="acq_date" class="form-label form-label-sm">Dari Tanggal</label>
                        <input type="date" id="acq_date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                        <a href="{{ route('library.acquisitions.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Judul / Pengarang</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col" class="d-none d-md-table-cell">Pemohon</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Transisi Status</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($acquisitions as $acq)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $acq->title }}</div>
                                <small class="text-muted">{{ $acq->author }} ({{ $acq->reading_level }}) | Rp {{ number_format($acq->estimated_price, 0, ',', '.') }}</small>
                                @if ($acq->book)
                                    <div class="mt-1"><span class="badge text-bg-light border">Stok Buku: <code>{{ $acq->book->code }}</code></span></div>
                                @endif
                            </td>
                            <td>{{ $acq->quantity }} eks</td>
                            <td class="d-none d-md-table-cell">{{ $acq->requester?->name ?? '-' }}</td>
                            <td><x-status-badge :color="$acq->status->badgeColor()" :label="$acq->status->label()" /></td>
                            <td class="text-end">
                                @php($transitions = $acq->status->allowedTransitions())
                                @if ($transitions !== [])
                                    <form method="POST" action="{{ route('library.acquisitions.transition', $acq) }}" class="d-inline-flex gap-1 align-items-center">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" style="width: auto;" aria-label="Pilih status berikutnya untuk {{ $acq->title }}">
                                            @foreach ($transitions as $next)
                                                <option value="{{ $next->value }}">{{ $next->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Proses</button>
                                    </form>
                                @else
                                    <small class="text-muted">Selesai</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state icon="bi-journal-plus" title="Belum ada data pengadaan buku" /></td>
                        </tr>
                    @endforelse
                    <x-slot:footer>{{ $acquisitions->links() }}</x-slot:footer>
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
