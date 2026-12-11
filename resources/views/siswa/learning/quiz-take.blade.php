@extends('adminlte::page')

@section('title', 'Pengerjaan Kuis')

@section('content_header')
    <x-page-header
        :title="$attempt->quiz->title"
        :subtitle="'Percobaan ke-' . $attempt->attempt_number . ($attempt->expires_at ? ' | Batas waktu: ' . $attempt->expires_at->timezone('Asia/Jakarta')->format('H:i:s') . ' WIB' : '')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="quiz-sticky-bar d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="badge text-bg-warning fs-6" id="quiz-timer" role="timer" aria-live="off">
                Sisa Waktu: --:--
            </span>
            <span class="badge text-bg-light border text-dark" id="quiz-answered-count">
                Terjawab: 0 / {{ $questions->count() }} soal
            </span>
        </div>
        <small class="text-muted d-none d-md-inline" id="quiz-autosave-status">
            <i class="bi bi-cloud-check me-1" aria-hidden="true"></i> Jawaban otomatis tersimpan di perangkat
        </small>
    </div>

    <form method="POST" action="{{ route('siswa.learning.quiz.submit', $attempt) }}" id="quiz-form" data-no-loading="true">
        @csrf
        @foreach ($questions as $index => $question)
            <x-adminlte-card :title="'Soal ' . ($index + 1) . ' (' . $question->skill->label() . ' - ' . number_format((float) ($question->pivot->points_override ?? $question->points), 0) . ' poin)'" theme="primary" outline class="mb-3">
                <p class="fw-semibold fs-6 mb-3">{{ $question->question_text }}</p>

                @if ($question->audio_path)
                    <div class="mb-3">
                        <x-audio-player :src="route('learning.files.question-audio', $question)" :title="$question->audio_name ?? 'Audio Listening Soal'" />
                    </div>
                @endif

                @if ($question->question_type->value === 'multiple_choice' && is_array($question->options))
                    <div role="radiogroup" aria-label="Pilihan jawaban soal {{ $index + 1 }}">
                        @foreach ($question->options as $key => $label)
                            <label class="quiz-option-card" for="q-{{ $question->id }}-{{ $key }}">
                                <input class="form-check-input quiz-answer-input"
                                       type="radio"
                                       name="answers[{{ $question->id }}]"
                                       id="q-{{ $question->id }}-{{ $key }}"
                                       value="{{ $key }}"
                                       data-question-id="{{ $question->id }}">
                                <span><strong>{{ $key }}.</strong> {{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                @elseif ($question->question_type->value === 'true_false')
                    <div role="radiogroup" aria-label="Pilihan benar atau salah soal {{ $index + 1 }}">
                        <label class="quiz-option-card" for="q-{{ $question->id }}-true">
                            <input class="form-check-input quiz-answer-input" type="radio" name="answers[{{ $question->id }}]" id="q-{{ $question->id }}-true" value="true" data-question-id="{{ $question->id }}">
                            <span>Benar (True)</span>
                        </label>
                        <label class="quiz-option-card" for="q-{{ $question->id }}-false">
                            <input class="form-check-input quiz-answer-input" type="radio" name="answers[{{ $question->id }}]" id="q-{{ $question->id }}-false" value="false" data-question-id="{{ $question->id }}">
                            <span>Salah (False)</span>
                        </label>
                    </div>
                @else
                    <label for="q-{{ $question->id }}-short" class="form-label small text-muted">Jawaban Singkat</label>
                    <input type="text"
                           id="q-{{ $question->id }}-short"
                           name="answers[{{ $question->id }}]"
                           class="form-control quiz-answer-input"
                           data-question-id="{{ $question->id }}"
                           placeholder="Ketik jawaban singkat Anda...">
                @endif
            </x-adminlte-card>
        @endforeach

        <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
            <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#confirmSubmitQuizModal">
                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i> Kumpulkan Jawaban Kuis
            </button>
        </div>
    </form>

    <div class="modal fade" id="confirmSubmitQuizModal" tabindex="-1" aria-labelledby="confirmSubmitQuizLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmSubmitQuizLabel">Konfirmasi Pengumpulan Kuis</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2" id="modal-quiz-summary">Apakah Anda yakin ingin mengumpulkan jawaban kuis ini?</p>
                    <p class="text-muted small mb-0">Setelah dikumpulkan, jawaban tidak dapat diubah lagi.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Periksa Lagi</button>
                    <button type="button" class="btn btn-success" id="btn-confirm-quiz-submit">
                        <i class="bi bi-send-check me-1" aria-hidden="true"></i> Ya, Kumpulkan Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
(function () {
    const storageKey = 'quiz_attempt_{{ $attempt->id }}';
    const totalQuestions = {{ $questions->count() }};
    const formEl = document.getElementById('quiz-form');
    const countEl = document.getElementById('quiz-answered-count');
    const summaryEl = document.getElementById('modal-quiz-summary');
    const confirmBtn = document.getElementById('btn-confirm-quiz-submit');
    const inputs = Array.from(document.querySelectorAll('.quiz-answer-input'));
    let isSubmitting = false;

    function loadSaved() {
        try {
            const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
            inputs.forEach((input) => {
                const qid = input.dataset.questionId;
                if (!(qid in saved)) return;
                if (input.type === 'radio') {
                    input.checked = (saved[qid] === input.value);
                } else {
                    input.value = saved[qid] || '';
                }
            });
        } catch (e) {}
    }

    function saveAllAndUpdateCount() {
        const answers = {};
        const answeredSet = new Set();

        inputs.forEach((input) => {
            const qid = input.dataset.questionId;
            if (input.type === 'radio') {
                if (input.checked) {
                    answers[qid] = input.value;
                    answeredSet.add(qid);
                }
            } else {
                const val = input.value.trim();
                if (val !== '') {
                    answers[qid] = input.value;
                    answeredSet.add(qid);
                }
            }
        });

        try {
            localStorage.setItem(storageKey, JSON.stringify(answers));
        } catch (e) {}

        const count = answeredSet.size;
        if (countEl) {
            countEl.textContent = 'Terjawab: ' + count + ' / ' + totalQuestions + ' soal';
        }
        if (summaryEl) {
            summaryEl.textContent = 'Anda telah menjawab ' + count + ' dari ' + totalQuestions + ' soal. Kumpulkan jawaban sekarang?';
        }
    }

    inputs.forEach((input) => {
        input.addEventListener('change', saveAllAndUpdateCount);
        if (input.type === 'text') {
            input.addEventListener('input', saveAllAndUpdateCount);
        }
    });

    function performSubmit() {
        if (isSubmitting || !formEl) return;
        isSubmitting = true;
        try {
            localStorage.removeItem(storageKey);
        } catch (e) {}
        if (confirmBtn) {
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';
        }
        formEl.submit();
    }

    confirmBtn?.addEventListener('click', performSubmit);

    loadSaved();
    saveAllAndUpdateCount();

    @if ($attempt->expires_at)
        const expiresAt = new Date('{{ $attempt->expires_at->toIso8601String() }}').getTime();
        const timerEl = document.getElementById('quiz-timer');

        const interval = setInterval(function () {
            const diff = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
            const mins = String(Math.floor(diff / 60)).padStart(2, '0');
            const secs = String(diff % 60).padStart(2, '0');
            if (timerEl) {
                timerEl.textContent = 'Sisa Waktu: ' + mins + ':' + secs;
                if (diff <= 60) {
                    timerEl.className = 'badge text-bg-danger fs-6';
                }
            }
            if (diff <= 0) {
                clearInterval(interval);
                performSubmit();
            }
        }, 1000);
    @endif
})();
</script>
@endpush
