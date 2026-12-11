@extends('adminlte::page')

@section('title', $course->title)

@php
$isElementary = ($course->classroom->level?->code ?? '') === 'SD';
@endphp

@section('content_header')
    <x-page-header
        :title="$course->title"
        :subtitle="$course->classroom->name . ' (' . $course->classroom->level->code . ')'"
        :breadcrumbs="[['label' => 'Belajar & Kuis', 'url' => route('siswa.learning.index')], ['label' => $course->title]]"
        :backUrl="route('siswa.learning.index')"
    >
        @feature('course_discussions')
            <x-slot:actions>
                <a href="{{ route('learning.discussions.index', $course) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i> Forum Diskusi Course
                </a>
            </x-slot:actions>
        @endfeature
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="{{ $isElementary ? 'sd-friendly-ui' : '' }}">
        <div class="row g-3 mb-3">
            <div class="col-12 col-lg-8">
                <x-adminlte-card :title="$isElementary ? 'Kemajuan Belajar Kamu' : 'Progres Belajar Course'" theme="success" outline>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Materi Selesai</span>
                        <strong>{{ $progress['completed'] }} / {{ $progress['total'] }} ({{ $progress['percent'] }}%)</strong>
                    </div>
                    <div class="progress" style="height: 20px;" role="progressbar" aria-valuenow="{{ $progress['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-success fw-semibold" style="width: {{ $progress['percent'] }}%">{{ $progress['percent'] }}%</div>
                    </div>
                </x-adminlte-card>
            </div>
            <div class="col-12 col-lg-4">
                <x-adminlte-card title="Skor Skill" theme="info" outline>
                    <div class="d-flex justify-content-between small">
                        <span>Listening: <strong>{{ $radar['scores']['listening'] ?? 0 }}%</strong></span>
                        <span>Speaking: <strong>{{ $radar['scores']['speaking'] ?? 0 }}%</strong></span>
                    </div>
                    <div class="d-flex justify-content-between small mt-1">
                        <span>Reading: <strong>{{ $radar['scores']['reading'] ?? 0 }}%</strong></span>
                        <span>Writing: <strong>{{ $radar['scores']['writing'] ?? 0 }}%</strong></span>
                    </div>
                </x-adminlte-card>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-7">
                <x-adminlte-card :title="$isElementary ? 'Materi Belajar' : 'Modul &amp; Materi Pembelajaran'" theme="primary" outline>
                    @forelse ($course->modules as $module)
                        <div class="mb-4">
                            <h2 class="h5 border-bottom pb-2 fw-bold">{{ $module->sort_order }}. {{ $module->title }}</h2>
                            @foreach ($module->materials as $material)
                                @php
$done = in_array($material->id, $progress['completedIds'], true);
@endphp
                                <div class="card mb-2 {{ $done ? 'border-success' : '' }}">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                            <div>
                                                <span class="badge text-bg-{{ $material->type->badgeClass() }} me-1">{{ $material->type->label() }}</span>
                                                <strong>{{ $material->title }}</strong>
                                            </div>
                                            @if ($done)
                                                <x-status-badge color="success" label="Selesai" />
                                            @else
                                                <form method="POST" action="{{ route('siswa.learning.materials.complete', $material) }}" class="complete-material-form">
                                                    @csrf
                                                    <input type="hidden" name="time_spent_seconds" value="0" class="study-seconds-input">
                                                    <button type="submit" class="btn btn-outline-success btn-sm">Tandai Selesai</button>
                                                </form>
                                            @endif
                                        </div>

                                        @if ($material->content)
                                            <div class="mb-2">{!! $material->content !!}</div>
                                        @endif

                                        @if ($material->external_url)
                                            <div class="mb-2">
                                                <a href="{{ $material->external_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info">
                                                    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Buka Tautan Materi
                                                </a>
                                            </div>
                                        @endif

                                        @if ($material->attachment_path)
                                            <div class="mb-2 d-flex flex-wrap gap-2">
                                                <a href="{{ route('learning.files.material-attachment', $material) }}" class="btn btn-sm btn-outline-secondary" data-no-loading="true">
                                                    <i class="bi bi-paperclip me-1" aria-hidden="true"></i> {{ $material->attachment_name ?? 'Unduh Lampiran' }}
                                                </a>
                                                @feature('rich_media_uploads')
                                                    <a href="{{ route('learning.files.material-preview', $material) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary" data-no-loading="true">
                                                        <i class="bi bi-eye me-1" aria-hidden="true"></i> Pratinjau Berkas
                                                    </a>
                                                @endfeature
                                            </div>
                                        @endif

                                        @feature('rich_media_uploads')
                                            @if ($embedUrl = $material->youtubeEmbedUrl())
                                                <div class="ratio ratio-16x9 mb-2 rounded overflow-hidden border">
                                                    <iframe src="{{ $embedUrl }}" title="Video {{ $material->title }}" allowfullscreen loading="lazy"></iframe>
                                                </div>
                                            @endif
                                        @endfeature

                                        @if ($material->audio_path)
                                            <x-audio-player :src="route('learning.files.material-audio', $material)" :title="$material->audio_name ?? 'Audio Listening'" />
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <x-empty-state title="Belum ada modul tersedia" />
                    @endforelse
                </x-adminlte-card>
            </div>

            <div class="col-12 col-lg-5">
                <x-adminlte-card title="Kuis Online" theme="warning" outline class="mb-3">
                    @forelse ($course->quizzes as $quiz)
                        <div class="border rounded p-3 mb-2">
                            <div class="fw-semibold">{{ $quiz->title }}</div>
                            <small class="text-muted d-block mb-2">
                                {{ $quiz->questions_count }} soal | {{ $quiz->duration_minutes }} menit | Maks {{ $quiz->max_attempts }}x percobaan
                            </small>
                            @foreach ($quiz->attempts as $attempt)
                                <div class="small mb-1">
                                    Percobaan #{{ $attempt->attempt_number }}:
                                    <strong>{{ number_format((float) $attempt->percentage, 1) }}%</strong>
                                    (<a href="{{ route('siswa.learning.quiz.result', $attempt) }}">Lihat Hasil</a>)
                                </div>
                            @endforeach
                            <form method="POST" action="{{ route('siswa.learning.quizzes.start', $quiz) }}" class="mt-2">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-sm w-100">
                                    <i class="bi bi-play-fill me-1" aria-hidden="true"></i>
                                    {{ $isElementary ? 'Mulai Kuis' : 'Mulai / Lanjutkan Kuis' }}
                                </button>
                            </form>
                        </div>
                    @empty
                        <x-empty-state title="Belum ada kuis tersedia" />
                    @endforelse
                </x-adminlte-card>

                <x-adminlte-card title="Tugas" theme="info" outline>
                    @forelse ($course->assignments as $assignment)
                        @php
$submission = $assignment->submissions->first();
@endphp
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-1">
                                <strong>{{ $assignment->title }}</strong>
                                <span class="badge text-bg-{{ $assignment->skill->badgeClass() }}">{{ $assignment->skill->label() }}</span>
                            </div>
                            <p class="small text-muted mb-2">{{ $assignment->instructions }}</p>
                            @if ($assignment->attachment_path)
                                <a href="{{ route('learning.files.assignment-attachment', $assignment) }}" class="btn btn-sm btn-outline-secondary mb-2" data-no-loading="true">
                                    <i class="bi bi-paperclip me-1" aria-hidden="true"></i> {{ $assignment->attachment_name ?? 'Unduh Lampiran Tugas' }}
                                </a>
                            @endif
                            @if ($submission)
                                <div class="alert alert-{{ $submission->status->badgeClass() }} py-2 px-3 small mb-2">
                                    Status: <strong>{{ $submission->status->label() }}</strong>
                                    @if ($submission->score !== null)
                                        | Nilai: <strong>{{ number_format((float) $submission->score, 1) }} / {{ number_format((float) $assignment->max_score, 0) }}</strong>
                                    @endif
                                    @if ($submission->feedback)
                                        <div>Catatan tutor: {{ $submission->feedback }}</div>
                                    @endif
                                </div>
                            @endif
                            <form method="POST" action="{{ route('siswa.learning.assignments.submit', $assignment) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-2">
                                    <label for="answer_text_{{ $assignment->id }}" class="form-label form-label-sm">Jawaban Tulis</label>
                                    <textarea id="answer_text_{{ $assignment->id }}" name="answer_text" rows="2" class="form-control form-control-sm" placeholder="Tulis jawaban tugas...">{{ old('answer_text', $submission?->answer_text) }}</textarea>
                                </div>
                                <div class="mb-2">
                                    <label for="answer_file_{{ $assignment->id }}" class="form-label form-label-sm">Unggah Lampiran (Opsional)</label>
                                    <input type="file" id="answer_file_{{ $assignment->id }}" name="file" class="form-control form-control-sm">
                                </div>
                                @feature('speaking_recording')
                                    @if ($assignment->skill->value === 'speaking')
                                        <div class="mb-2 p-2 border rounded bg-body-tertiary">
                                            <div class="small fw-semibold mb-1">Rekaman Suara Speaking (Browser Recorder)</div>
                                            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                                <button type="button" class="btn btn-outline-danger btn-sm btn-rec-start" data-assignment="{{ $assignment->id }}">
                                                    <i class="bi bi-mic-fill me-1" aria-hidden="true"></i> Mulai Rekam
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm btn-rec-stop d-none" data-assignment="{{ $assignment->id }}">
                                                    <i class="bi bi-stop-circle me-1" aria-hidden="true"></i> Hentikan
                                                </button>
                                                <span class="small text-muted rec-status" id="rec_status_{{ $assignment->id }}">Belum merekam</span>
                                            </div>
                                            <label for="answer_rec_{{ $assignment->id }}" class="visually-hidden">Berkas Rekaman Suara</label>
                                            <input type="file" id="answer_rec_{{ $assignment->id }}" name="audio_recording" accept="audio/*,video/webm" class="form-control form-control-sm">
                                            @if ($submission?->audio_recording_path)
                                                <div class="mt-2">
                                                    <x-audio-player :src="route('learning.files.submission-recording', $submission)" :title="$submission->audio_recording_name ?? 'Rekaman Anda'" />
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                @endfeature
                                <button type="submit" class="btn btn-info btn-sm text-white w-100">Kirim / Perbarui Jawaban</button>
                            </form>
                        </div>
                    @empty
                        <x-empty-state title="Belum ada tugas tersedia" />
                    @endforelse
                </x-adminlte-card>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
(() => {
    const startMs = Date.now();
    document.querySelectorAll('.complete-material-form').forEach((form) => {
        form.addEventListener('submit', () => {
            const elapsed = Math.max(1, Math.round((Date.now() - startMs) / 1000));
            const input = form.querySelector('.study-seconds-input');
            if (input) input.value = String(elapsed);
        });
    });

    const recorders = new Map();
    document.querySelectorAll('.btn-rec-start').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.assignment;
            const statusEl = document.getElementById('rec_status_' + id);
            const stopBtn = document.querySelector('.btn-rec-stop[data-assignment="' + id + '"]');
            const fileInput = document.getElementById('answer_rec_' + id);
            if (!navigator.mediaDevices || !window.MediaRecorder) {
                if (statusEl) statusEl.textContent = 'Browser tidak mendukung perekam. Unggah file audio di bawah.';
                return;
            }
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                const chunks = [];
                const mr = new MediaRecorder(stream);
                recorders.set(id, { mr, stream });
                mr.ondataavailable = (e) => { if (e.data.size > 0) chunks.push(e.data); };
                mr.onstop = () => {
                    const blob = new Blob(chunks, { type: 'audio/webm' });
                    const dt = new DataTransfer();
                    dt.items.add(new File([blob], 'speaking-' + id + '.webm', { type: 'audio/webm' }));
                    if (fileInput) fileInput.files = dt.files;
                    if (statusEl) statusEl.textContent = 'Rekaman siap dikirim (' + Math.max(1, Math.round(blob.size / 1024)) + ' KB).';
                    stream.getTracks().forEach((t) => t.stop());
                };
                mr.start();
                btn.classList.add('d-none');
                stopBtn?.classList.remove('d-none');
                if (statusEl) statusEl.textContent = 'Sedang merekam...';
            } catch {
                if (statusEl) statusEl.textContent = 'Izin mikrofon ditolak. Pilih file audio manual.';
            }
        });
    });

    document.querySelectorAll('.btn-rec-stop').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.assignment;
            const startBtn = document.querySelector('.btn-rec-start[data-assignment="' + id + '"]');
            const rec = recorders.get(id);
            if (rec && rec.mr.state !== 'inactive') {
                rec.mr.stop();
            }
            btn.classList.add('d-none');
            startBtn?.classList.remove('d-none');
        });
    });
})();
</script>
@endpush
