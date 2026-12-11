<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi {{ $payment->receipt_number }}</title>
    <style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; margin: 20px; }
        .header { border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; color: #0d6efd; margin: 0; }
        .subtitle { font-size: 11px; color: #6b7280; margin: 2px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 6px 4px; vertical-align: top; }
        .label { width: 170px; font-weight: bold; color: #374151; }
        .amount-box { margin-top: 14px; padding: 10px; background: #f3f4f6; border: 1px solid #d1d5db; font-size: 14px; font-weight: bold; }
        .footer { margin-top: 28px; text-align: right; font-size: 11px; }
</style>
</head>
<body>
    <div class="header">
        <p class="title">KUITANSI PEMBAYARAN</p>
        <p class="subtitle">Bimbel English SIS &bull; No. Kuitansi: {{ $payment->receipt_number }} &bull; Invoice: {{ $invoice->invoice_number }}</p>
    </div>

    <table>
        <tr>
            <td class="label">Sudah Diterima Dari</td>
            <td>: {{ $invoice->student->user->name }} ({{ $invoice->student->student_code }} - {{ $invoice->student->level->code }})</td>
        </tr>
        <tr>
            <td class="label">Untuk Pembayaran</td>
            <td>: {{ $invoice->title }} ({{ $invoice->bill_type->label() }})</td>
        </tr>
        <tr>
            <td class="label">Metode Pembayaran</td>
            <td>: {{ $payment->payment_method->label() }} {{ $payment->reference_number ? '(' . $payment->reference_number . ')' : '' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Bayar</td>
            <td>: {{ $payment->paid_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="label">Status Tagihan</td>
            <td>: {{ $invoice->status->label() }} (Sisa: Rp {{ number_format($invoice->remainingAmount(), 0, ',', '.') }})</td>
        </tr>
    </table>

    <div class="amount-box">
        Jumlah Diterima: Rp {{ number_format($payment->amount, 0, ',', '.') }}
    </div>

    <div class="footer">
        Diterima oleh,<br><br><br>
        <strong>{{ $payment->receiver?->name ?? 'Admin Bimbel' }}</strong>
    </div>
</body>
</html>
