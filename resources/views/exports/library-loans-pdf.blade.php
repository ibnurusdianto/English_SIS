<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Peminjaman</title>
    <style>
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0 0 4px 0; font-size: 16px; }
        .meta { margin-bottom: 12px; color: #555; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f2f5; font-weight: bold; }
</style>
</head>
<body>
    <h2>Laporan Transaksi Peminjaman Perpustakaan - Bimbel English SIS</h2>
    <div class="meta">Dicetak pada: {{ $generatedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total Transaksi: {{ $loans->count() }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Buku</th>
                <th>Anggota</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Tgl Kembali</th>
                <th>Perpanjangan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $index => $loan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $loan->loan_code }}</td>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->member->member_code }} - {{ $loan->member->user->name }}</td>
                    <td>{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                    <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                    <td>{{ $loan->returned_at?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $loan->renewals_count }}x</td>
                    <td>{{ $loan->status->label() }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align: center;">Tidak ada data transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
