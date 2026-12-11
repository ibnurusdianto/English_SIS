@extends('adminlte::page')

@section('title', 'Scan Absensi QR / RFID')

@section('content_header')
    <x-page-header
        title="Scan Absensi QR / RFID Siswa"
        subtitle="Gunakan pemindai QR atau pembaca kartu RFID keyboard-emulation untuk mencatat kehadiran otomatis"
        :breadcrumbs="[['label' => 'Sesi & Absensi', 'url' => route('rekap.sessions.index')], ['label' => 'Scan QR / RFID']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Pilih Sesi Pertemuan &amp; Pindai Kode Siswa" theme="primary" outline class="mb-3">
        <form method="GET" action="{{ route('rekap.qr-attendance.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-9">
                <label for="qr_session_pick" class="form-label form-label-sm">Sesi Pertemuan Aktif</label>
                <select id="qr_session_pick" name="session_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach ($sessions as $s)
                        <option value="{{ $s->id }}" @selected($selectedSession?->id === $s->id)>
                            {{ $s->session_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }} | {{ $s->classroom->name }} ({{ substr($s->start_time, 0, 5) }})
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        @if ($selectedSession)
            <form method="POST" action="{{ route('rekap.qr-attendance.scan', $selectedSession) }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-12 col-md-9">
                    <label for="qr_rfid_input" class="form-label">Scan QR Token / Kartu RFID / Kode Siswa <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="qr_rfid_input"
                        name="code"
                        value="{{ old('code') }}"
                        class="form-control form-control-lg @error('code') is-invalid @enderror"
                        placeholder="Arahkan scanner QR atau tap kartu RFID di sini..."
                        autofocus
                        autocomplete="off"
                        required
                    >
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-qr-code-scan me-1" aria-hidden="true"></i> Catat Hadir
                    </button>
                </div>
            </form>
        @else
            <x-empty-state icon="bi-calendar-x" title="Belum ada sesi pertemuan" message="Buat sesi pertemuan terlebih dahulu di menu Sesi & Absensi Siswa." />
        @endif
    </x-adminlte-card>

    @if ($selectedSession)
        <x-adminlte-card title="Daftar Siswa Kelas &amp; Token QR / RFID" theme="success" outline>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th scope="col">Kode Siswa</th>
                        <th scope="col">Nama Siswa</th>
                        <th scope="col" class="d-none d-md-table-cell">QR / RFID</th>
                        <th scope="col">Status Sesi Ini</th>
                        <th scope="col" class="text-end">QR Siswa</th>
                    </tr>
                </x-slot:head>
                @foreach ($enrollments as $enr)
                    @php
$student = $enr->student;
                        $att = $existingAttendances->get($student->id);
@endphp
                    <tr>
                        <td><code>{{ $student->student_code }}</code></td>
                        <td class="fw-semibold">{{ $student->user->name }}</td>
                        <td class="d-none d-md-table-cell small">
                            <div>QR: <code>{{ $student->qr_token ?? '-' }}</code></div>
                            <div>RFID: <code>{{ $student->rfid_code ?? '-' }}</code></div>
                        </td>
                        <td>
                            @if ($att)
                                <x-status-badge :color="$att->status->badgeClass()" :label="$att->status->label()" />
                            @else
                                <x-status-badge color="secondary" label="Belum Scan" />
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('rekap.students.qr', $student) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-qr-code me-1" aria-hidden="true"></i> Lihat QR
                            </a>
                        </td>
                    </tr>
                @endforeach
            </x-data-table>
        </x-adminlte-card>
    @endif
@endsection
