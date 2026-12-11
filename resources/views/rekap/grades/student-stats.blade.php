@extends('adminlte::page')

@section('title', 'Statistik Nilai Siswa')

@section('content_header')
    <x-page-header
        :title="'Statistik Nilai: ' . $student->user->name"
        :subtitle="$student->student_code . ' | ' . $student->level->code"
        :breadcrumbs="[['label' => 'Nilai', 'url' => route('rekap.grades.index')], ['label' => $student->user->name]]"
        :backUrl="route('rekap.grades.index')"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('rekap.grades.excel', ['student_id' => $student->id, 'class_id' => $selectedClassId])"
                :pdfUrl="route('rekap.grades.pdf', ['student_id' => $student->id, 'class_id' => $selectedClassId])"
            />
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-adminlte-small-box :title="(string) $stats['count']" text="Jumlah Penilaian" icon="bi bi-list-check" theme="primary" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-adminlte-small-box :title="number_format($stats['average'], 1) . '%'" text="Rata-rata Nilai" icon="bi bi-calculator" theme="success" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-adminlte-small-box :title="number_format($stats['min'], 1) . '%'" text="Nilai Terendah" icon="bi bi-arrow-down-circle" theme="warning" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-adminlte-small-box :title="number_format($stats['max'], 1) . '%'" text="Nilai Tertinggi" icon="bi bi-arrow-up-circle" theme="info" />
        </div>
    </div>

    @if ($stats['count'] > 0)
        <x-adminlte-card title="Tren Perkembangan Nilai" theme="primary" outline class="mb-3">
            <x-adminlte-chart
                id="student-grade-trend"
                type="line"
                :series="$stats['trendSeries']"
                :categories="$stats['trendLabels']"
                height="260px"
            />
        </x-adminlte-card>
    @endif

    <x-adminlte-card title="Rincian Nilai" theme="secondary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-md-table-cell">Kelas</th>
                    <th scope="col">Komponen</th>
                    <th scope="col" class="d-none d-sm-table-cell">Kategori</th>
                    <th scope="col">Skor</th>
                    <th scope="col">Persentase</th>
                    <th scope="col" class="d-none d-lg-table-cell">Catatan</th>
                </tr>
            </x-slot:head>
            @forelse ($stats['grades'] as $grade)
                @php
$max = (float) $grade->component->max_score;
                    $pct = $max > 0 ? round(((float) $grade->score / $max) * 100, 1) : 0;
@endphp
                <tr>
                    <td class="d-none d-md-table-cell">{{ $grade->component->classroom->name }}</td>
                    <td>
                        <div class="fw-semibold">{{ $grade->component->name }}</div>
                        <small class="text-muted d-md-none">{{ $grade->component->classroom->name }}</small>
                    </td>
                    <td class="d-none d-sm-table-cell"><x-status-badge :color="$grade->component->category->badgeClass()" :label="$grade->component->category->label()" /></td>
                    <td>{{ number_format((float) $grade->score, 1) }} / {{ number_format($max, 0) }}</td>
                    <td class="fw-bold">{{ number_format($pct, 1) }}%</td>
                    <td class="d-none d-lg-table-cell">{{ $grade->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><x-empty-state title="Belum ada nilai yang tercatat" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
