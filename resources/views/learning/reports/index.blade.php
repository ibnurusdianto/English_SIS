@extends('adminlte::page')

@section('title', 'Laporan Aktivitas & Performa')

@section('content_header')
    <x-page-header
        title="Laporan Aktivitas &amp; Performa Siswa"
        subtitle="Pantau progres materi, nilai kuis, tugas, dan radar skill siswa"
        :breadcrumbs="[['label' => 'Pembelajaran'], ['label' => 'Laporan Aktivitas']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('learning.reports.excel', request()->query())"
                :pdfUrl="route('learning.reports.pdf', request()->query())"
            />
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Filter Performa Pembelajaran" theme="primary" outline>
        <form method="GET" action="{{ route('learning.reports.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-3">
                <label for="lr_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="lr_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama/kode siswa...">
            </div>
            <div class="col-6 col-md-2">
                <label for="lr_level" class="form-label form-label-sm">Jenjang</label>
                <select id="lr_level" name="level_id" class="form-select form-select-sm">
                    <option value="">Semua Jenjang</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" @selected((string) ($filters['level_id'] ?? '') === (string) $level->id)>{{ $level->code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="lr_class" class="form-label form-label-sm">Kelas</label>
                <select id="lr_class" name="class_id" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $classroom->id)>{{ $classroom->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="lr_course" class="form-label form-label-sm">Course</label>
                <select id="lr_course" name="course_id" class="form-select form-select-sm">
                    <option value="">Semua Course</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) ($filters['course_id'] ?? '') === (string) $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('learning.reports.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Siswa</th>
                    <th scope="col">Kelas &amp; Course</th>
                    <th scope="col" class="text-center d-none d-lg-table-cell">Materi</th>
                    <th scope="col" class="col-min-w-md-140">Progres</th>
                    <th scope="col" class="text-center d-none d-md-table-cell">Kuis</th>
                    <th scope="col" class="text-center d-none d-md-table-cell">Tugas</th>
                    <th scope="col" class="text-center d-none d-lg-table-cell">Aktivitas</th>
                    <th scope="col" class="text-end">Skill Radar</th>
                </tr>
            </x-slot:head>
            @forelse ($rows as $row)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $row['student']->user->name }}</div>
                        <small class="text-muted"><code>{{ $row['student']->student_code }}</code> ({{ $row['student']->level->code }})</small>
                    </td>
                    <td>
                        <div>{{ $row['course']->title }}</div>
                        <small class="text-muted">{{ $row['classroom']->name }}</small>
                    </td>
                    <td class="text-center d-none d-lg-table-cell">{{ $row['completed_materials'] }} / {{ $row['total_materials'] }}</td>
                    <td>
                        <div class="progress" style="height: 18px;" role="progressbar" aria-valuenow="{{ number_format($row['progress_percent'], 0) }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-success" style="width: {{ $row['progress_percent'] }}%">
                                {{ number_format($row['progress_percent'], 0) }}%
                            </div>
                        </div>
                    </td>
                    <td class="text-center d-none d-md-table-cell">{{ number_format($row['quiz_avg'], 1) }}%</td>
                    <td class="text-center d-none d-md-table-cell">{{ number_format($row['assignment_avg'], 1) }}%</td>
                    <td class="text-center d-none d-lg-table-cell"><span class="badge text-bg-info">{{ $row['total_activities'] }}</span></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('learning.reports.student-skills', ['student' => $row['student']->id, 'course_id' => $row['course']->id]) }}" class="btn btn-sm btn-outline-primary">
                                Grafik Skill
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"><x-empty-state title="Belum ada data aktivitas pembelajaran" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
