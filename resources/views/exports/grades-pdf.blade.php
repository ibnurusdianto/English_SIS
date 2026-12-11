<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Siswa</title>
    <style>
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0 0 4px 0; font-size: 16px; }
        .meta { margin-bottom: 12px; color: #555; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f2f5; font-weight: bold; }
        .num { text-align: right; }
</style>
</head>
<body>
    <h2>Rekap Nilai Siswa - Bimbel English SIS</h2>
    <div class="meta">Dicetak pada: {{ $generatedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total Baris: {{ $grades->count() }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Komponen</th>
                <th>Kategori</th>
                <th class="num">Skor</th>
                <th class="num">Maks</th>
                <th class="num">Nilai (%)</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($grades as $index => $grade)
                @php
$max = (float) $grade->component->max_score;
                    $percent = $max > 0 ? round(((float) $grade->score / $max) * 100, 1) : 0;
@endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $grade->student->student_code }}</td>
                    <td>{{ $grade->student->user->name }}</td>
                    <td>{{ $grade->component->classroom->name }}</td>
                    <td>{{ $grade->component->name }}</td>
                    <td>{{ $grade->component->category->label() }}</td>
                    <td class="num">{{ number_format((float) $grade->score, 1) }}</td>
                    <td class="num">{{ number_format($max, 1) }}</td>
                    <td class="num">{{ number_format($percent, 1) }}%</td>
                    <td>{{ $grade->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center;">Tidak ada data nilai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
