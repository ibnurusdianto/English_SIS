<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aktivitas & Performa Pembelajaran</title>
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
    <h2>Laporan Aktivitas & Performa Pembelajaran - Bimbel English SIS</h2>
    <div class="meta">Dicetak pada: {{ $generatedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total Baris: {{ $rows->count() }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Course</th>
                <th class="num">Materi</th>
                <th class="num">Progres</th>
                <th class="num">Rata Kuis</th>
                <th class="num">Rata Tugas</th>
                <th class="num">Aktivitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['student']->student_code }}</td>
                    <td>{{ $row['student']->user->name }}</td>
                    <td>{{ $row['classroom']->name }}</td>
                    <td>{{ $row['course']->title }}</td>
                    <td class="num">{{ $row['completed_materials'] }} / {{ $row['total_materials'] }}</td>
                    <td class="num">{{ number_format($row['progress_percent'], 1) }}%</td>
                    <td class="num">{{ number_format($row['quiz_avg'], 1) }}%</td>
                    <td class="num">{{ number_format($row['assignment_avg'], 1) }}%</td>
                    <td class="num">{{ $row['total_activities'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center;">Tidak ada data pembelajaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
