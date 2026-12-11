<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Penyusutan Koleksi Perpustakaan</title>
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
    <h2>Berita Acara Penyusutan Koleksi Perpustakaan (Weeding)</h2>
    <div class="meta">Dicetak: {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total Catatan: {{ $weedings->count() }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Batch</th>
                <th>Tanggal</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Jumlah</th>
                <th>Alasan</th>
                <th>Kondisi</th>
                <th>Tindakan</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($weedings as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->batch_code }}</td>
                    <td>{{ $item->weeding_date->format('d/m/Y') }}</td>
                    <td>{{ $item->book?->code ?? '-' }}</td>
                    <td>{{ $item->book?->title ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->reason->label() }}</td>
                    <td>{{ $item->condition_note }}</td>
                    <td>{{ $item->action->label() }}</td>
                    <td>{{ $item->officer?->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
