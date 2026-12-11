@extends('adminlte::page')

@section('title', 'Rekap Tunggakan Pembayaran')

@section('content_header')
    <x-page-header
        title="Rekap Tunggakan Pembayaran"
        subtitle="Daftar tagihan yang belum lunas atau melewati tanggal jatuh tempo"
        :breadcrumbs="[['label' => 'Tagihan', 'url' => route('rekap.billing.index')], ['label' => 'Tunggakan']]"
        :backUrl="route('rekap.billing.index')"
    >
        <x-slot:actions>
            <a href="{{ route('rekap.billing.arrears.pdf') }}" class="btn btn-danger btn-sm" data-no-loading="true">
                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Unduh PDF Tunggakan
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-adminlte-card title="Daftar Tunggakan Siswa" theme="danger" outline>
        <form method="GET" action="{{ route('rekap.billing.arrears') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-sm-8">
                <label for="arr_search" class="form-label form-label-sm">Cari Invoice / Nama Siswa</label>
                <input type="text" id="arr_search" name="search" value="{{ $search }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-sm-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="{{ route('rekap.billing.arrears') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">No. Invoice</th>
                    <th scope="col">Siswa</th>
                    <th scope="col">Jatuh Tempo</th>
                    <th scope="col">Total</th>
                    <th scope="col">Sisa Tunggakan</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($arrears as $inv)
                <tr>
                    <td><code>{{ $inv->invoice_number }}</code></td>
                    <td>{{ $inv->student->user->name }} ({{ $inv->student->level->code }})</td>
                    <td>{{ $inv->due_date->translatedFormat('d M Y') }}</td>
                    <td>Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                    <td class="fw-bold text-danger">Rp {{ number_format($inv->remainingAmount(), 0, ',', '.') }}</td>
                    <td class="text-end">
                        <a href="{{ route('rekap.billing.show', $inv) }}" class="btn btn-sm btn-outline-primary">Terima Pembayaran</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><x-empty-state icon="bi-check-circle" title="Tidak ada tunggakan aktif" /></td>
                </tr>
            @endforelse
        </x-data-table>
        <div class="mt-3">{{ $arrears->links() }}</div>
    </x-adminlte-card>
@endsection
