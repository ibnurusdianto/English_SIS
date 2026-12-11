<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa</title>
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
    <h2>Laporan Data Siswa - Bimbel English SIS</h2>
    <div class="meta">Dicetak pada: {{ $generatedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB | Total: {{ $students->count() }} siswa</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Siswa</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Jenjang</th>
                <th>Kelas Sekolah</th>
                <th>Asal Sekolah</th>
                <th>Orang Tua / Wali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->student_code }}</td>
                    <td>{{ $student->user->name }}</td>
                    <td>{{ $student->user->email }}</td>
                    <td>{{ $student->level->code }}</td>
                    <td>{{ $student->grade_label ?? '-' }}</td>
                    <td>{{ $student->school_name ?? '-' }}</td>
                    <td>{{ $student->guardians->map(fn ($g) => $g->user->name)->implode(', ') ?: '-' }}</td>
                    <td>{{ $student->status->label() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">Tidak ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
