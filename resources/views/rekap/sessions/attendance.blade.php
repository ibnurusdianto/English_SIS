@extends('adminlte::page')

@section('title', 'Input Absensi Kelas')

@section('content_header')
    <x-page-header
        :title="'Absensi Kelas: ' . $session->classroom->name"
        :subtitle="'Tanggal ' . $session->session_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') . ' (' . substr($session->start_time, 0, 5) . ' - ' . substr($session->end_time, 0, 5) . ')' . ($session->topic ? ' | Topik: ' . $session->topic : '')"
        :breadcrumbs="[['label' => 'Sesi & Absensi', 'url' => route('rekap.sessions.index')], ['label' => 'Isi Absensi']]"
        :backUrl="route('rekap.sessions.index')"
    >
        @feature('qr_rfid_attendance')
            <x-slot:actions>
                <a href="{{ route('rekap.qr-attendance.index', $session) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-qr-code-scan me-1" aria-hidden="true"></i> Mode Scan QR / RFID
                </a>
            </x-slot:actions>
        @endfeature
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Input Massal Absensi Satu Kelas" theme="success" outline>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <span class="text-muted small">Total siswa aktif: <strong>{{ $enrollments->count() }}</strong></span>
            <button type="button" id="mark-all-present" class="btn btn-outline-success btn-sm">
                <i class="bi bi-check2-all me-1" aria-hidden="true"></i> Tandai Semua Hadir
            </button>
        </div>

        <form method="POST" action="{{ route('rekap.sessions.attendance.store', $session) }}">
            @csrf
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th scope="col" class="d-none d-md-table-cell">No</th>
                        <th scope="col" class="d-none d-lg-table-cell">Kode Siswa</th>
                        <th scope="col">Nama Siswa</th>
                        <th scope="col">Status Kehadiran</th>
                        <th scope="col" class="d-none d-md-table-cell">Catatan</th>
                    </tr>
                </x-slot:head>
                @forelse ($enrollments as $enrollment)
                    @php
$student = $enrollment->student;
                        $existing = $existingAttendances->get($student->id);
                        $currentStatus = old("attendances.{$student->id}.status", $existing?->status?->value ?? 'hadir');
@endphp
                    <tr>
                        <td class="d-none d-md-table-cell">{{ $loop->iteration }}</td>
                        <td class="d-none d-lg-table-cell"><code>{{ $student->student_code }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $student->user->name }}</div>
                            <small class="text-muted d-lg-none"><code>{{ $student->student_code }}</code></small>
                            <div class="mt-2 d-md-none">
                                <label for="att-note-mob-{{ $student->id }}" class="visually-hidden">Catatan {{ $student->user->name }}</label>
                                <input
                                    type="text"
                                    id="att-note-mob-{{ $student->id }}"
                                    class="form-control form-control-sm att-note-sync"
                                    data-target="att-note-desk-{{ $student->id }}"
                                    value="{{ old("attendances.{$student->id}.note", $existing?->note) }}"
                                    placeholder="Catatan opsional..."
                                >
                            </div>
                        </td>
                        <td>
                            <div class="attendance-toggle-group" role="radiogroup" aria-label="Kehadiran {{ $student->user->name }}">
                                @foreach ($attendanceStatuses as $status)
                                    <input
                                        type="radio"
                                        class="btn-check attendance-radio"
                                        name="attendances[{{ $student->id }}][status]"
                                        id="att-{{ $student->id }}-{{ $status->value }}"
                                        value="{{ $status->value }}"
                                        data-status="{{ $status->value }}"
                                        @checked($currentStatus === $status->value)
                                        required
                                    >
                                    <label class="btn btn-outline-{{ $status->badgeClass() }} btn-sm" for="att-{{ $student->id }}-{{ $status->value }}">
                                        {{ $status->label() }}
                                    </label>
                                @endforeach
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell">
                            <label for="att-note-desk-{{ $student->id }}" class="visually-hidden">Catatan {{ $student->user->name }}</label>
                            <input
                                type="text"
                                id="att-note-desk-{{ $student->id }}"
                                name="attendances[{{ $student->id }}][note]"
                                value="{{ old("attendances.{$student->id}.note", $existing?->note) }}"
                                class="form-control form-control-sm"
                                placeholder="Catatan opsional..."
                            >
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5"><x-empty-state icon="bi-people" title="Belum ada siswa aktif di kelas ini" /></td>
                    </tr>
                @endforelse
            </x-data-table>

            @if ($enrollments->isNotEmpty())
                <div class="mt-3 d-grid d-sm-block">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Absensi Kelas
                    </button>
                </div>
            @endif
        </form>
    </x-adminlte-card>
@endsection

@push('js')
<script>
document.getElementById('mark-all-present')?.addEventListener('click', function () {
        document.querySelectorAll('.attendance-radio[data-status="hadir"]').forEach(function (radio) {
            radio.checked = true;
        });
    });

    document.querySelectorAll('.att-note-sync').forEach(function (mobInput) {
        mobInput.addEventListener('input', function () {
            const target = document.getElementById(mobInput.dataset.target);
            if (target) target.value = mobInput.value;
        });
    });
</script>
@endpush
