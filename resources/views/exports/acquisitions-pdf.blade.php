<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengadaan Koleksi Perpustakaan</title>
    <style>
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h2 { margin: 0 0 4px 0; font-size: 15px; }
        .meta { margin-bottom: 10px; color: #555; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; text-align: left; }
        th { background-color: #f0f2f5; }
</style>
</head>
<body>
    <h2>Laporan Pengadaan Koleksi Perpustakaan</h2>
    <div class="meta">Dicetak: {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total Usulan: {{ $acquisitions->count() }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Jenjang</th>
                <th>Jumlah</th>
                <th>Perkiraan Harga</th>
                <th>Pemohon</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($acquisitions as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->created_at?->timezone('Asia/Jakarta')->format('d/m/Y') }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->author }}</td>
                    <td>{{ $item->reading_level }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->estimated_price, 0, ',', '.') }}</td>
                    <td>{{ $item->requester?->name ?? '-' }}</td>
                    <td>{{ $item->status->label() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
