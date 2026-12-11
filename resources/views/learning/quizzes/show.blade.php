@extends('adminlte::page')

@section('title', 'Hasil Kuis')

@section('content_header')
    <x-page-header
        :title="'Hasil Kuis: ' . $quiz->title"
        :breadcrumbs="[['label' => 'Course', 'url' => route('learning.courses.show', $quiz->course_id)], ['label' => 'Hasil Kuis']]"
        :backUrl="route('learning.courses.show', $quiz->course_id)"
    />
@endsection

@section('content')
    <x-adminlte-card title="Daftar Percobaan Siswa" theme="primary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Nama Siswa</th>
                    <th scope="col" class="d-none d-md-table-cell">Percobaan</th>
                    <th scope="col">Skor</th>
                    <th scope="col">Persentase</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="d-none d-lg-table-cell">Waktu Selesai</th>
                </tr>
            </x-slot:head>
            @forelse ($quiz->attempts as $attempt)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $attempt->student->student_code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $attempt->student->user->name }}</div>
                        <small class="text-muted d-md-none">Percobaan #{{ $attempt->attempt_number }}</small>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $attempt->attempt_number }}</td>
                    <td>{{ number_format((float) $attempt->score, 1) }} / {{ number_format((float) $attempt->max_score, 1) }}</td>
                    <td class="fw-bold">{{ number_format((float) $attempt->percentage, 1) }}%</td>
                    <td><x-status-badge :color="$attempt->status->badgeClass()" :label="$attempt->status->label()" /></td>
                    <td class="d-none d-lg-table-cell">{{ $attempt->submitted_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state title="Belum ada siswa yang mengerjakan kuis ini" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
