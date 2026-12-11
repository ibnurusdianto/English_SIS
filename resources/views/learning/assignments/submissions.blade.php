@extends('adminlte::page')

@section('title', 'Penilaian Tugas')

@section('content_header')
    <x-page-header
        :title="'Pengumpulan Tugas: ' . $assignment->title"
        :subtitle="'Skill: ' . $assignment->skill->label() . ' | Skor Maksimal: ' . number_format((float) $assignment->max_score, 0)"
        :breadcrumbs="[['label' => 'Course', 'url' => route('learning.courses.show', $assignment->course_id)], ['label' => 'Penilaian Tugas']]"
        :backUrl="route('learning.courses.show', $assignment->course_id)"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Jawaban Siswa &amp; Penilaian Manual" theme="primary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Siswa</th>
                    <th scope="col">Jawaban &amp; Lampiran</th>
                    <th scope="col" class="d-none d-lg-table-cell">Waktu Kirim</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="col-min-w-md-280">Nilai &amp; Umpan Balik</th>
                </tr>
            </x-slot:head>
            @forelse ($assignment->submissions as $submission)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $submission->student->user->name }}</div>
                        <small class="text-muted"><code>{{ $submission->student->student_code }}</code></small>
                    </td>
                    <td>
                        @if ($submission->answer_text)
                            <p class="mb-1 small text-break">{{ $submission->answer_text }}</p>
                        @endif
                        @if ($submission->file_path)
                            <a href="{{ route('learning.files.submission-file', $submission) }}" class="btn btn-sm btn-outline-info mb-1" data-no-loading="true">
                                <i class="bi bi-download me-1" aria-hidden="true"></i> {{ $submission->file_name ?? 'Unduh Jawaban' }}
                            </a>
                        @endif
                        @feature('speaking_recording')
                            @if ($submission->audio_recording_path)
                                <div class="mt-2">
                                    <x-audio-player :src="route('learning.files.submission-recording', $submission)" :title="$submission->audio_recording_name ?? 'Rekaman Speaking'" />
                                </div>
                            @endif
                        @endfeature
                        @feature('ai_speaking_assessment')
                            @if ($assignment->skill->value === 'speaking')
                                <div class="mt-2">
                                    <form method="POST" action="{{ route('learning.assignments.ai-assess', $submission) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-cpu me-1" aria-hidden="true"></i> Cek Pra-Penilaian AI ({{ $aiConfigured ? 'Aktif' : 'Stub' }})
                                        </button>
                                    </form>
                                    @if ($submission->ai_assessment_notes)
                                        <div class="small text-muted mt-1">{{ $submission->ai_assessment_notes }}</div>
                                    @endif
                                </div>
                            @endif
                        @endfeature
                    </td>
                    <td class="d-none d-lg-table-cell">{{ $submission->submitted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? '-' }}</td>
                    <td><x-status-badge :color="$submission->status->badgeClass()" :label="$submission->status->label()" /></td>
                    <td>
                        <form method="POST" action="{{ route('learning.submissions.grade', $submission) }}" class="row g-2">
                            @csrf
                            <div class="col-5 col-sm-4">
                                <label for="sub_score_{{ $submission->id }}" class="visually-hidden">Skor</label>
                                <input type="number" id="sub_score_{{ $submission->id }}" inputmode="decimal" step="0.5" min="0" max="{{ $assignment->max_score }}" name="score" value="{{ $submission->score }}" class="form-control form-control-sm" placeholder="Skor" required>
                            </div>
                            <div class="col-7 col-sm-5">
                                <label for="sub_fb_{{ $submission->id }}" class="visually-hidden">Komentar</label>
                                <input type="text" id="sub_fb_{{ $submission->id }}" name="feedback" value="{{ $submission->feedback }}" class="form-control form-control-sm" placeholder="Komentar...">
                            </div>
                            <div class="col-12 col-sm-3">
                                <button type="submit" class="btn btn-success btn-sm w-100">Simpan</button>
                            </div>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"><x-empty-state title="Belum ada pengumpulan tugas" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
