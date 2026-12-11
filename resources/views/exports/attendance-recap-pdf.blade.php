<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Siswa</title>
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
    <h2>Rekap Absensi Siswa - Bimbel English SIS</h2>
    <div class="meta">
        Dicetak pada: {{ $generatedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
        @if (!empty($filters['start_date']) || !empty($filters['end_date']))
            | Periode: {{ $filters['start_date'] ?? '...' }} s/d {{ $filters['end_date'] ?? '...' }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Siswa</th>
                <th>Nama Siswa</th>
                <th>Jenjang</th>
                <th>Kelas</th>
                <th class="num">Total</th>
                <th class="num">Hadir</th>
                <th class="num">Izin</th>
                <th class="num">Sakit</th>
                <th class="num">Alpa</th>
                <th class="num">Kehadiran (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['student']->student_code }}</td>
                    <td>{{ $row['student']->user->name }}</td>
                    <td>{{ $row['student']->level->code }}</td>
                    <td>{{ $row['classroom']->name }}</td>
                    <td class="num">{{ $row['total'] }}</td>
                    <td class="num">{{ $row['hadir'] }}</td>
                    <td class="num">{{ $row['izin'] }}</td>
                    <td class="num">{{ $row['sakit'] }}</td>
                    <td class="num">{{ $row['alpa'] }}</td>
                    <td class="num">{{ number_format($row['percentage'], 1) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center;">Tidak ada data absensi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
