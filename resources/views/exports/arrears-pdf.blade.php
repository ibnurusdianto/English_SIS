<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Tunggakan Pembayaran</title>
    <style>
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        .meta { font-size: 10px; color: #6b7280; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
        .text-right { text-align: right; }
</style>
</head>
<body>
    <h1>Rekap Tunggakan Pembayaran Siswa</h1>
    <div class="meta">Dicetak: {{ $generatedAt->translatedFormat('d M Y H:i') }} WIB</div>
    <table>
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Siswa</th>
                <th>Jenjang</th>
                <th>Tagihan</th>
                <th>Jatuh Tempo</th>
                <th class="text-right">Sisa Tunggakan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($arrears as $inv)
                <tr>
                    <td>{{ $inv->invoice_number }}</td>
                    <td>{{ $inv->student->user->name }}</td>
                    <td>{{ $inv->student->level->code }}</td>
                    <td>{{ $inv->title }}</td>
                    <td>{{ $inv->due_date->translatedFormat('d M Y') }}</td>
                    <td class="text-right">Rp {{ number_format($inv->remainingAmount(), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada tunggakan aktif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
