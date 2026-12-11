@extends('adminlte::page')

@section('title', 'Analitik Pola Belajar')

@section('content_header')
    <x-page-header
        title="Analitik Pola Belajar"
        subtitle="Pantau durasi belajar aktif, materi dengan tingkat penyelesaian rendah, dan soal dengan tingkat kesalahan tertinggi"
        :breadcrumbs="[['label' => 'Pembelajaran'], ['label' => 'Analitik Belajar']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Filter Course" theme="light" class="mb-3">
        <form method="GET" action="{{ route('learning.analytics.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-8">
                <label for="an_course" class="form-label form-label-sm">Pilih Course</label>
                <select id="an_course" name="course_id" class="form-select form-select-sm">
                    <option value="">Semua Course Terjangkau</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected($selectedCourseId === $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Terapkan Filter</button>
                <a href="{{ route('learning.analytics.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </x-adminlte-card>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <x-adminlte-small-box :title="$analytics['totalActiveMinutes'] . ' mnt'" text="Total Durasi Aktif Tercatat" icon="bi bi-clock-history" theme="primary" />
        </div>
        <div class="col-12 col-md-4">
            <x-adminlte-small-box :title="(string) $analytics['totalCompletedMaterials']" text="Total Penyelesaian Materi" icon="bi bi-check2-circle" theme="success" />
        </div>
        <div class="col-12 col-md-4">
            <x-adminlte-small-box :title="(string) $analytics['totalQuizAttempts']" text="Total Percobaan Kuis Selesai" icon="bi bi-ui-checks" theme="info" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <x-adminlte-card title="Materi Paling Sulit (Tingkat Selesai Terendah)" theme="warning" outline class="h-100">
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Materi / Course</th>
                            <th scope="col">Selesai</th>
                            <th scope="col">Persentase</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($analytics['hardestMaterials'] as $mat)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $mat['title'] }}</div>
                                <small class="text-muted">{{ $mat['course_title'] }} ({{ $mat['type'] }})</small>
                            </td>
                            <td>{{ $mat['completed_count'] }} / {{ $mat['enrolled_count'] }}</td>
                            <td><span class="badge text-bg-warning text-dark">{{ $mat['completion_rate'] }}%</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3"><x-empty-state icon="bi-bar-chart" title="Belum ada data materi" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-6">
            <x-adminlte-card title="Soal Kuis dengan Error Tertinggi" theme="danger" outline class="h-100">
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Pertanyaan</th>
                            <th scope="col">Salah / Total</th>
                            <th scope="col">Error Rate</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($analytics['highestErrorQuestions'] as $q)
                        <tr>
                            <td>
                                <div class="small fw-semibold">{{ \Illuminate\Support\Str::limit($q['question_text'], 80) }}</div>
                                <small class="text-muted">{{ $q['course_title'] }} &bull; {{ $q['skill'] }}</small>
                            </td>
                            <td>{{ $q['wrong_answers'] }} / {{ $q['total_answers'] }}</td>
                            <td><span class="badge text-bg-danger">{{ $q['error_rate'] }}%</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3"><x-empty-state icon="bi-patch-question" title="Belum ada jawaban kuis tercatat" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>

    <x-adminlte-card title="Siswa Paling Aktif" theme="success" outline class="mt-3">
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Kode Siswa</th>
                    <th scope="col">Nama Siswa</th>
                    <th scope="col">Materi Selesai</th>
                    <th scope="col">Waktu Aktif</th>
                </tr>
            </x-slot:head>
            @forelse ($analytics['topActiveStudents'] as $st)
                <tr>
                    <td><code>{{ $st->student_code }}</code></td>
                    <td class="fw-semibold">{{ $st->student_name }}</td>
                    <td>{{ $st->materials_done }} materi</td>
                    <td>{{ (int) round(((int) $st->total_seconds) / 60) }} menit</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4"><x-empty-state icon="bi-people" title="Belum ada aktivitas belajar siswa" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
