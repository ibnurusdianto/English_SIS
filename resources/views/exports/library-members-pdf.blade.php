<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Anggota Perpustakaan</title>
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
    <h2>Laporan Anggota Perpustakaan - Bimbel English SIS</h2>
    <div class="meta">Dicetak pada: {{ $generatedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total Anggota: {{ $members->count() }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Anggota</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Tipe</th>
                <th>Tanggal Gabung</th>
                <th class="num">Pinjaman Aktif</th>
                <th class="num">Total Riwayat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($members as $index => $member)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $member->member_code }}</td>
                    <td>{{ $member->user->name }}</td>
                    <td>{{ $member->user->email }}</td>
                    <td>{{ $member->member_type->label() }}</td>
                    <td>{{ $member->joined_at->format('d/m/Y') }}</td>
                    <td class="num">{{ $member->active_loans_count }}</td>
                    <td class="num">{{ $member->loans_count }}</td>
                    <td>{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align: center;">Tidak ada data anggota.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
