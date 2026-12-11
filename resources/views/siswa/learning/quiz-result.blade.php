@extends('adminlte::page')

@section('title', 'Hasil Kuis')

@section('content_header')
    <x-page-header
        :title="'Hasil Kuis: ' . $attempt->quiz->title"
        :breadcrumbs="[['label' => 'Belajar & Kuis', 'url' => route('siswa.learning.index')], ['label' => 'Hasil Kuis']]"
        :backUrl="route('siswa.learning.courses.show', $attempt->quiz->course_id)"
        backLabel="Kembali ke Course"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box
                :title="number_format((float) $attempt->score, 1) . ' / ' . number_format((float) $attempt->max_score, 1)"
                text="Total Skor"
                icon="bi bi-trophy-fill"
                theme="primary"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box
                :title="number_format((float) $attempt->percentage, 1) . '%'"
                text="Persentase Nilai"
                icon="bi bi-percent"
                :theme="(float) $attempt->percentage >= (float) $attempt->quiz->passing_score ? 'success' : 'warning'"
            />
        </div>
        <div class="col-12 col-md-4">
            <x-adminlte-small-box
                :title="(float) $attempt->percentage >= (float) $attempt->quiz->passing_score ? 'LULUS' : 'BELUM LULUS'"
                :text="'KKM: ' . number_format((float) $attempt->quiz->passing_score, 0) . '%'"
                icon="bi bi-check-circle-fill"
                :theme="(float) $attempt->percentage >= (float) $attempt->quiz->passing_score ? 'success' : 'danger'"
            />
        </div>
    </div>

    <x-adminlte-card title="Pembahasan Jawaban" theme="primary" outline>
        @foreach ($attempt->answers as $index => $answer)
            <div class="border rounded p-3 mb-2 {{ $answer->is_correct ? 'border-success' : 'border-danger' }}">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <strong>{{ $index + 1 }}. {{ $answer->question->question_text }}</strong>
                    <x-status-badge
                        :color="$answer->is_correct ? 'success' : 'danger'"
                        :label="$answer->is_correct ? 'Benar (+' . $answer->points_earned . ')' : 'Salah (0)'"
                    />
                </div>
                <div class="small mt-2">
                    Jawaban Anda: <code>{{ $answer->answer_text ?? '(kosong)' }}</code> |
                    Kunci Jawaban: <code>{{ $answer->question->correct_answer }}</code>
                </div>
                @if ($answer->question->explanation)
                    <div class="small text-muted mt-1">Pembahasan: {{ $answer->question->explanation }}</div>
                @endif
            </div>
        @endforeach
    </x-adminlte-card>
@endsection
