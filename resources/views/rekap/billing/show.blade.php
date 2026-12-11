@extends('adminlte::page')

@section('title', 'Detail Invoice ' . $invoice->invoice_number)

@section('content_header')
    <x-page-header
        :title="'Invoice ' . $invoice->invoice_number"
        :subtitle="$invoice->student->user->name . ' (' . $invoice->student->student_code . ')'"
        :breadcrumbs="[['label' => 'Tagihan', 'url' => route('rekap.billing.index')], ['label' => $invoice->invoice_number]]"
        :backUrl="route('rekap.billing.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Ringkasan Tagihan" theme="primary" outline class="mb-3">
                <dl class="row mb-0">
                    <dt class="col-5">Judul</dt>
                    <dd class="col-7">{{ $invoice->title }}</dd>
                    <dt class="col-5">Jenis</dt>
                    <dd class="col-7">{{ $invoice->bill_type->label() }}</dd>
                    <dt class="col-5">Total Tagihan</dt>
                    <dd class="col-7 fw-bold">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</dd>
                    <dt class="col-5">Sudah Dibayar</dt>
                    <dd class="col-7 text-success fw-semibold">Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</dd>
                    <dt class="col-5">Sisa Tagihan</dt>
                    <dd class="col-7 text-danger fw-bold">Rp {{ number_format($invoice->remainingAmount(), 0, ',', '.') }}</dd>
                    <dt class="col-5">Jatuh Tempo</dt>
                    <dd class="col-7">{{ $invoice->due_date->translatedFormat('d M Y') }}</dd>
                    <dt class="col-5">Status</dt>
                    <dd class="col-7"><x-status-badge :color="$invoice->status->badgeClass()" :label="$invoice->status->label()" /></dd>
                </dl>
            </x-adminlte-card>

            @if ($canManage && $invoice->remainingAmount() > 0 && $invoice->status->value !== 'cancelled')
                <x-adminlte-card title="Catat Pembayaran (Sebagian / Lunas)" theme="success" outline>
                    <form method="POST" action="{{ route('rekap.billing.pay', $invoice) }}">
                        @csrf
                        <div class="mb-3">
                            <x-form-field name="amount" type="number" label="Nominal Bayar (Rp)" :value="$invoice->remainingAmount()" min="1" :max="$invoice->remainingAmount()" required />
                        </div>
                        <div class="mb-3">
                            <label for="pay_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select id="pay_method" name="payment_method" class="form-select" required>
                                @foreach ($paymentMethods as $pm)
                                    <option value="{{ $pm->value }}">{{ $pm->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <x-form-field name="reference_number" label="Nomor Referensi / Bukti (Opsional)" />
                        </div>
                        <div class="mb-3">
                            <x-form-field name="notes" label="Catatan (Opsional)" />
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan Pembayaran</button>
                    </form>
                </x-adminlte-card>
            @endif
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Riwayat Pembayaran &amp; Kuitansi PDF" theme="info" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">No. Kuitansi</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Metode</th>
                            <th scope="col">Nominal</th>
                            <th scope="col" class="text-end">Kuitansi</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($invoice->payments as $pay)
                        <tr>
                            <td><code>{{ $pay->receipt_number }}</code></td>
                            <td>{{ $pay->paid_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ $pay->payment_method->label() }}</td>
                            <td class="fw-semibold">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('rekap.billing.receipt', $pay) }}" class="btn btn-sm btn-outline-danger" data-no-loading="true">
                                    <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Kuitansi PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state icon="bi-cash" title="Belum ada riwayat pembayaran" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
