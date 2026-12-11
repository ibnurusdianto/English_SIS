<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor Perkembangan - {{ $reportCard->student->user->name }}</title>
    <style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; margin: 24px; }
        .header { text-align: center; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 18px; color: #0d6efd; }
        .header p { margin: 4px 0 0; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #d1d5db; padding: 7px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .info td { border: none; padding: 3px 4px; }
        .comment-box { border: 1px solid #d1d5db; padding: 10px; background: #f9fafb; min-height: 60px; }
        .sign { margin-top: 28px; text-align: right; }
</style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PERKEMBANGAN BELAJAR (RAPOR)</h1>
        <p>Bimbel English SIS &bull; {{ $reportCard->period_label }} ({{ $reportCard->academic_year }})</p>
    </div>

    <table class="info">
        <tr>
            <td style="width: 140px;"><strong>Nama Siswa</strong></td>
            <td>: {{ $reportCard->student->user->name }}</td>
            <td style="width: 120px;"><strong>Kode Siswa</strong></td>
            <td>: {{ $reportCard->student->student_code }}</td>
        </tr>
        <tr>
            <td><strong>Jenjang</strong></td>
            <td>: {{ $reportCard->student->level->code }} - {{ $reportCard->student->level->name }}</td>
            <td><strong>Kelas</strong></td>
            <td>: {{ $reportCard->classroom?->name ?? 'Lintas Kelas' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Aspek Penilaian</th>
                <th>Capaian</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Persentase Kehadiran</td>
                <td><strong>{{ number_format((float) $reportCard->attendance_rate, 1) }}%</strong></td>
            </tr>
            <tr>
                <td>Rata-Rata Nilai Akademik</td>
                <td><strong>{{ number_format((float) $reportCard->average_grade, 1) }}</strong></td>
            </tr>
            <tr>
                <td>Skor Skill Listening</td>
                <td>{{ number_format((float) $reportCard->listening_score, 1) }}%</td>
            </tr>
            <tr>
                <td>Skor Skill Speaking</td>
                <td>{{ number_format((float) $reportCard->speaking_score, 1) }}%</td>
            </tr>
            <tr>
                <td>Skor Skill Reading</td>
                <td>{{ number_format((float) $reportCard->reading_score, 1) }}%</td>
            </tr>
            <tr>
                <td>Skor Skill Writing</td>
                <td>{{ number_format((float) $reportCard->writing_score, 1) }}%</td>
            </tr>
        </tbody>
    </table>

    <p><strong>Catatan &amp; Evaluasi Tutor:</strong></p>
    <div class="comment-box">
        {{ $reportCard->tutor_comment ?: 'Siswa mengikuti kegiatan belajar dengan baik.' }}
    </div>

    <div class="sign">
        Dicetak: {{ $generatedAt->translatedFormat('d M Y') }}<br><br><br>
        <strong>{{ $reportCard->classroom?->tutor?->user?->name ?? 'Koordinator Akademik' }}</strong>
    </div>
</body>
</html>
