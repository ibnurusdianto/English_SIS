<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Koleksi Buku</title>
    <style>
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0 0 4px 0; font-size: 16px; }
        .meta { margin-bottom: 12px; color: #555; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f2f5; font-weight: bold; }
        .num { text-align: center; }
</style>
</head>
<body>
    <h2>Laporan Koleksi Buku Perpustakaan - Bimbel English SIS</h2>
    <div class="meta">Dicetak pada: {{ $generatedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total Judul: {{ $books->count() }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Kategori</th>
                <th>Level</th>
                <th>ISBN</th>
                <th class="num">Tersedia / Total</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $index => $book)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $book->code }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category }}</td>
                    <td>{{ $book->reading_level ?? '-' }}</td>
                    <td>{{ $book->isbn ?? '-' }}</td>
                    <td class="num">{{ $book->available_stock }} / {{ $book->total_stock }}</td>
                    <td>{{ $book->location ?? '-' }}</td>
                    <td>{{ $book->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="10" style="text-align: center;">Tidak ada data buku.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
