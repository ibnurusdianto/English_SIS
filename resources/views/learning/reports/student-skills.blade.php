@extends('adminlte::page')

@section('title', 'Profil Skill Siswa')

@section('content_header')
    <x-page-header
        :title="'Grafik Radar Skill: ' . $student->user->name"
        :subtitle="$student->student_code . ' | ' . $student->level->code"
        :breadcrumbs="[['label' => 'Laporan Aktivitas', 'url' => route('learning.reports.index')], ['label' => 'Grafik Skill']]"
        :backUrl="route('learning.reports.index')"
    />
@endsection

@section('content')
    <x-adminlte-card title="Filter Per Course" theme="secondary" outline class="mb-3">
        <form method="GET" action="{{ route('learning.reports.student-skills', $student) }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="sk_course" class="form-label form-label-sm">Pilih Course</label>
                <select id="sk_course" name="course_id" class="form-select form-select-sm">
                    <option value="">Gabungan Semua Course</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((int) $selectedCourseId === $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Terapkan</button>
            </div>
        </form>
    </x-adminlte-card>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Radar Skor 4 Skill Bahasa Inggris" theme="primary" outline>
                <x-adminlte-chart
                    id="student-skill-radar"
                    type="radar"
                    :series="$radar['series']"
                    :categories="$radar['labels']"
                    :options="['scales' => ['r' => ['min' => 0, 'max' => 100]]]"
                    height="320px"
                />
            </x-adminlte-card>
        </div>
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Ringkasan Skor Per Skill" theme="info" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Skill</th>
                            <th scope="col" class="text-end">Rata-rata Skor</th>
                        </tr>
                    </x-slot:head>
                    <tr><td>Listening</td><td class="text-end fw-bold">{{ number_format($radar['scores']['listening'] ?? 0, 1) }}%</td></tr>
                    <tr><td>Speaking</td><td class="text-end fw-bold">{{ number_format($radar['scores']['speaking'] ?? 0, 1) }}%</td></tr>
                    <tr><td>Reading</td><td class="text-end fw-bold">{{ number_format($radar['scores']['reading'] ?? 0, 1) }}%</td></tr>
                    <tr><td>Writing</td><td class="text-end fw-bold">{{ number_format($radar['scores']['writing'] ?? 0, 1) }}%</td></tr>
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
