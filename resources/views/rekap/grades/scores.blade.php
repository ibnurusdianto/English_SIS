@extends('adminlte::page')

@section('title', 'Input Nilai Komponen')

@section('content_header')
    <x-page-header
        :title="'Input Nilai: ' . $component->name"
        :subtitle="'Kelas: ' . $component->classroom->name . ' | Kategori: ' . $component->category->label() . ' | Skor Maksimal: ' . number_format((float) $component->max_score, 0)"
        :breadcrumbs="[['label' => 'Nilai', 'url' => route('rekap.grades.index')], ['label' => $component->name]]"
        :backUrl="route('rekap.grades.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Nilai Siswa" theme="primary" outline>
        <form method="POST" action="{{ route('rekap.grades.scores.store', $component) }}">
            @csrf
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th scope="col" class="d-none d-md-table-cell">No</th>
                        <th scope="col" class="d-none d-lg-table-cell">Kode Siswa</th>
                        <th scope="col">Nama Siswa</th>
                        <th scope="col" class="col-min-w-md-180">Skor (0 - {{ number_format((float) $component->max_score, 0) }})</th>
                        <th scope="col" class="d-none d-md-table-cell">Catatan</th>
                    </tr>
                </x-slot:head>
                @forelse ($enrollments as $enrollment)
                    @php
$student = $enrollment->student;
                        $existing = $existingGrades->get($student->id);
@endphp
                    <tr>
                        <td class="d-none d-md-table-cell">{{ $loop->iteration }}</td>
                        <td class="d-none d-lg-table-cell"><code>{{ $student->student_code }}</code></td>
                        <td>
                            <a href="{{ route('rekap.grades.student-stats', $student) }}" class="fw-semibold text-decoration-none">{{ $student->user->name }}</a>
                            <small class="d-block text-muted d-lg-none"><code>{{ $student->student_code }}</code></small>
                        </td>
                        <td>
                            <label for="score_{{ $student->id }}" class="visually-hidden">Skor {{ $student->user->name }}</label>
                            <input
                                type="number"
                                id="score_{{ $student->id }}"
                                inputmode="decimal"
                                step="0.01"
                                min="0"
                                max="{{ $component->max_score }}"
                                name="grades[{{ $student->id }}][score]"
                                value="{{ old("grades.{$student->id}.score", $existing?->score) }}"
                                class="form-control form-control-sm"
                                placeholder="0 - {{ number_format((float) $component->max_score, 0) }}"
                            >
                        </td>
                        <td class="d-none d-md-table-cell">
                            <label for="note_{{ $student->id }}" class="visually-hidden">Catatan {{ $student->user->name }}</label>
                            <input
                                type="text"
                                id="note_{{ $student->id }}"
                                name="grades[{{ $student->id }}][notes]"
                                value="{{ old("grades.{$student->id}.notes", $existing?->notes) }}"
                                class="form-control form-control-sm"
                                placeholder="Catatan opsional..."
                            >
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5"><x-empty-state title="Belum ada siswa aktif di kelas ini" /></td>
                    </tr>
                @endforelse
            </x-data-table>

            @if ($enrollments->isNotEmpty())
                <div class="mt-3 d-grid d-sm-block">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Nilai
                    </button>
                </div>
            @endif
        </form>
    </x-adminlte-card>
@endsection
