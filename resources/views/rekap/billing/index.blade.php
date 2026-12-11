@extends('adminlte::page')

@section('title', 'Tagihan & Pembayaran')

@section('content_header')
    <x-page-header
        title="Tagihan &amp; Pembayaran Siswa"
        subtitle="Kelola invoice SPP, pendaftaran, pembayaran sebagian maupun lunas"
        :breadcrumbs="[['label' => 'Rekap'], ['label' => 'Tagihan & Pembayaran']]"
    >
        <x-slot:actions>
            <a href="{{ route('rekap.billing.arrears') }}" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i> Rekap Tunggakan
            </a>
            <a href="{{ route('rekap.billing.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Buat Tagihan
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <x-adminlte-small-box :title="'Rp ' . number_format($summary['total_billed'], 0, ',', '.')" text="Total Tagihan Aktif" icon="bi bi-receipt" theme="primary" />
        </div>
        <div class="col-12 col-md-4">
            <x-adminlte-small-box :title="'Rp ' . number_format($summary['total_paid'], 0, ',', '.')" text="Total Pembayaran Masuk" icon="bi bi-cash-stack" theme="success" />
        </div>
        <div class="col-12 col-md-4">
            <x-adminlte-small-box :title="(string) $summary['unpaid_count']" text="Invoice Belum Lunas" icon="bi bi-hourglass-split" theme="warning" />
        </div>
    </div>

    <x-adminlte-card title="Daftar Invoice Tagihan" theme="primary" outline>
        <form method="GET" action="{{ route('rekap.billing.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="inv_search" class="form-label form-label-sm">Cari Invoice / Siswa</label>
                <input type="text" id="inv_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="No invoice atau nama siswa...">
            </div>
            <div class="col-6 col-md-3">
                <label for="inv_type" class="form-label form-label-sm">Jenis Tagihan</label>
                <select id="inv_type" name="bill_type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach ($billTypes as $bt)
                        <option value="{{ $bt->value }}" @selected(($filters['bill_type'] ?? '') === $bt->value)>{{ $bt->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="inv_status" class="form-label form-label-sm">Status</label>
                <select id="inv_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st->value }}" @selected(($filters['status'] ?? '') === $st->value)>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="{{ route('rekap.billing.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">No. Invoice</th>
                    <th scope="col">Siswa</th>
                    <th scope="col" class="d-none d-md-table-cell">Jenis / Tagihan</th>
                    <th scope="col">Nominal</th>
                    <th scope="col">Terbayar</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($invoices as $inv)
                <tr>
                    <td><code>{{ $inv->invoice_number }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $inv->student->user->name }}</div>
                        <small class="text-muted">{{ $inv->student->level->code }} • Jatuh tempo {{ $inv->due_date->translatedFormat('d M Y') }}</small>
                    </td>
                    <td class="d-none d-md-table-cell">
                        <span class="badge text-bg-light border">{{ $inv->bill_type->label() }}</span>
                        <div class="small">{{ $inv->title }}</div>
                    </td>
                    <td>Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($inv->paid_amount, 0, ',', '.') }}</td>
                    <td><x-status-badge :color="$inv->status->badgeClass()" :label="$inv->status->label()" /></td>
                    <td class="text-end">
                        <a href="{{ route('rekap.billing.show', $inv) }}" class="btn btn-sm btn-outline-primary">Detail / Bayar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state icon="bi-receipt" title="Belum ada tagihan" :actionUrl="route('rekap.billing.create')" actionLabel="Buat Tagihan" /></td>
                </tr>
            @endforelse
        </x-data-table>
        <div class="mt-3">{{ $invoices->links() }}</div>
    </x-adminlte-card>
@endsection
