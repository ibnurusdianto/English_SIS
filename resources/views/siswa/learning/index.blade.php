@extends('adminlte::page')

@section('title', 'Belajar & Kuis')

@php
$isElementary = ($student->level?->code ?? '') === 'SD';
@endphp

@section('content_header')
    <x-page-header
        :title="$isElementary ? 'Belajar Bahasa Inggris' : 'Belajar &amp; Kuis Bahasa Inggris'"
        :subtitle="$isElementary ? 'Pilih pelajaran di bawah ini dan kumpulkan bintang belajarmu.' : 'Akses materi, audio listening, kuis, tugas, dan radar skill'"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('siswa.dashboard')], ['label' => 'Belajar & Kuis']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 {{ $isElementary ? 'sd-friendly-ui' : '' }}">
        <div class="col-12 col-lg-7">
            <x-adminlte-card :title="$isElementary ? 'Pelajaran Kamu' : 'Course Saya'" theme="primary" outline>
                @forelse ($courses as $item)
                    @php
$course = $item['course'];
                        $progress = $item['progress'];
@endphp
                    <div class="border rounded-3 p-3 mb-3 {{ $isElementary ? 'bg-body-tertiary' : '' }}">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div>
                                <h2 class="h5 fw-bold mb-1">{{ $course->title }}</h2>
                                <small class="text-muted">{{ $course->classroom->name }} | Tutor: {{ $course->classroom->tutor?->user?->name ?? '-' }}</small>
                            </div>
                            <a href="{{ route('siswa.learning.courses.show', $course) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-play-circle me-1" aria-hidden="true"></i>
                                {{ $isElementary ? 'Mulai Belajar' : 'Buka Course' }}
                            </a>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>{{ $isElementary ? 'Pelajaran Selesai' : 'Progres Materi' }}</span>
                                <strong>{{ $progress['completed'] }} / {{ $progress['total'] }} ({{ $progress['percent'] }}%)</strong>
                            </div>
                            <div class="progress" style="height: {{ $isElementary ? '14px' : '10px' }};" role="progressbar" aria-valuenow="{{ $progress['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-success" style="width: {{ $progress['percent'] }}%"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="bi-journal-bookmark" title="Belum ada materi belajar" message="Course belum tersedia untuk kelas Anda saat ini." />
                @endforelse
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-5">
            @if ($isElementary)
                <x-adminlte-card title="Lencana Kemampuan Kamu" theme="warning" outline>
                    <p class="small text-muted mb-3">Terus berlatih mendengar, berbicara, membaca, dan menulis Bahasa Inggris.</p>
                    <div class="row g-2">
                        @foreach (['listening' => ['Mendengarkan', 'primary', 'bi-headphones'], 'speaking' => ['Berbicara', 'success', 'bi-mic-fill'], 'reading' => ['Membaca', 'info', 'bi-book-fill'], 'writing' => ['Menulis', 'warning', 'bi-pencil-fill']] as $key => [$label, $theme, $icon])
                            @php($val = (float) ($radar['scores'][$key] ?? 0))
                            <div class="col-6">
                                <div class="border rounded-3 p-3 text-center h-100 bg-body-tertiary">
                                    <i class="bi {{ $icon }} text-{{ $theme }} fs-3 mb-1" aria-hidden="true"></i>
                                    <div class="fw-bold">{{ $label }}</div>
                                    <div class="fs-5 text-{{ $theme }} fw-bold">{{ number_format($val, 0) }}%</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-adminlte-card>
            @else
                <x-adminlte-card title="Grafik Radar Skill Saya" theme="info" outline>
                    <x-adminlte-chart
                        id="siswa-skill-radar"
                        type="radar"
                        :series="$radar['series']"
                        :categories="$radar['labels']"
                        :options="['scales' => ['r' => ['min' => 0, 'max' => 100]]]"
                        height="300px"
                    />
                </x-adminlte-card>
            @endif
        </div>
    </div>
@endsection
