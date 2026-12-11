<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kelas</title>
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
    <h2>Laporan Data Kelas - Bimbel English SIS</h2>
    <div class="meta">Dicetak pada: {{ $generatedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total: {{ $classes->count() }} kelas</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Kelas</th>
                <th>Jenjang</th>
                <th>Tutor Pengampu</th>
                <th>Tahun Ajaran</th>
                <th>Terisi / Kapasitas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($classes as $index => $classroom)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $classroom->code }}</td>
                    <td>{{ $classroom->name }}</td>
                    <td>{{ $classroom->level->code }}</td>
                    <td>{{ $classroom->tutor?->user?->name ?? 'Belum ditentukan' }}</td>
                    <td>{{ $classroom->academic_year }}</td>
                    <td>{{ $classroom->active_enrollments_count }} / {{ $classroom->capacity }}</td>
                    <td>{{ $classroom->status->label() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data kelas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
