@extends('adminlte::page')

@section('title', 'Tagihan & Pembayaran Anak')

@section('content_header')
    <x-page-header
        title="Tagihan &amp; Pembayaran Anak"
        subtitle="Pantau tagihan SPP, status pelunasan, dan unduh kuitansi PDF pembayaran anak Anda"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('orangtua.dashboard')], ['label' => 'Tagihan Anak']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Daftar Tagihan Anak" theme="primary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">No. Invoice</th>
                    <th scope="col">Anak</th>
                    <th scope="col">Tagihan</th>
                    <th scope="col">Nominal</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Kuitansi</th>
                </tr>
            </x-slot:head>
            @forelse ($invoices as $inv)
                <tr>
                    <td><code>{{ $inv->invoice_number }}</code></td>
                    <td class="fw-semibold">{{ $inv->student->user->name }}</td>
                    <td>
                        <div>{{ $inv->title }}</div>
                        <small class="text-muted">Jatuh tempo: {{ $inv->due_date->translatedFormat('d M Y') }}</small>
                    </td>
                    <td>
                        <div>Rp {{ number_format($inv->amount, 0, ',', '.') }}</div>
                        <small class="text-success">Dibayar: Rp {{ number_format($inv->paid_amount, 0, ',', '.') }}</small>
                    </td>
                    <td><x-status-badge :color="$inv->status->badgeClass()" :label="$inv->status->label()" /></td>
                    <td class="text-end">
                        @if ($inv->payments->isNotEmpty())
                            @foreach ($inv->payments as $pay)
                                <a href="{{ route('rekap.billing.receipt', $pay) }}" class="btn btn-sm btn-outline-danger mb-1" data-no-loading="true">
                                    {{ $pay->receipt_number }}
                                </a>
                            @endforeach
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><x-empty-state icon="bi-receipt" title="Belum ada catatan tagihan" /></td>
                </tr>
            @endforelse
        </x-data-table>
        @if ($invoices instanceof \Illuminate\Contracts\Pagination\Paginator)
            <div class="mt-3">{{ $invoices->links() }}</div>
        @endif
    </x-adminlte-card>
@endsection
