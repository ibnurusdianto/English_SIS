@extends('adminlte::page')

@section('title', 'Detail Siswa')

@section('content_header')
    <x-page-header
        :title="'Detail Siswa: ' . $student->user->name"
        :breadcrumbs="[['label' => 'Siswa', 'url' => route('admin.students.index')], ['label' => $student->user->name]]"
        :backUrl="route('admin.students.index')"
    >
        <x-slot:actions>
            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1" aria-hidden="true"></i> Ubah
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Profil Siswa" theme="primary" outline>
                <table class="table table-sm mb-0">
                    <tr><th scope="row">Kode Siswa</th><td><code>{{ $student->student_code }}</code></td></tr>
                    @feature('qr_rfid_attendance')
                        <tr>
                            <th scope="row">Token QR / RFID</th>
                            <td>
                                <code>{{ $student->qr_token ?? '-' }}</code> / <code>{{ $student->rfid_code ?? '-' }}</code>
                                <a href="{{ route('rekap.students.qr', $student) }}" target="_blank" class="btn btn-outline-primary btn-sm ms-2">
                                    <i class="bi bi-qr-code me-1" aria-hidden="true"></i> Lihat QR
                                </a>
                            </td>
                        </tr>
                    @endfeature
                    <tr><th scope="row">Nama Lengkap</th><td>{{ $student->user->name }}</td></tr>
                    <tr><th scope="row">Email</th><td class="text-break">{{ $student->user->email }}</td></tr>
                    <tr><th scope="row">Jenjang</th><td>{{ $student->level->code }} - {{ $student->level->name }}</td></tr>
                    <tr><th scope="row">Kelas Sekolah</th><td>{{ $student->grade_label ?? '-' }}</td></tr>
                    <tr><th scope="row">Asal Sekolah</th><td>{{ $student->school_name ?? '-' }}</td></tr>
                    <tr><th scope="row">Status</th><td><x-status-badge :color="$student->status->badgeClass()" :label="$student->status->label()" /></td></tr>
                    <tr><th scope="row">Bergabung</th><td>{{ $student->joined_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') ?? '-' }}</td></tr>
                </table>
            </x-adminlte-card>

            <x-adminlte-card title="Orang Tua / Wali Tertaut" theme="info" outline class="mt-3">
                @forelse ($student->guardians as $guardian)
                    <div class="border-bottom pb-2 mb-2">
                        <div class="fw-semibold">{{ $guardian->user->name }}</div>
                        <small class="text-muted text-break">{{ $guardian->user->email }} | Telp: {{ $guardian->phone ?? '-' }} | Hubungan: {{ ucfirst($guardian->pivot->relationship) }}</small>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada orang tua/wali yang ditautkan.</p>
                @endforelse
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Riwayat Pendaftaran Kelas" theme="success" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                            <th scope="col">Nama Kelas</th>
                            <th scope="col" class="d-none d-md-table-cell">Tutor</th>
                            <th scope="col" class="d-none d-md-table-cell">Tanggal Masuk</th>
                            <th scope="col">Status</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($student->enrollments as $enrollment)
                        <tr>
                            <td class="d-none d-sm-table-cell"><code>{{ $enrollment->classroom->code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $enrollment->classroom->name }}</div>
                                <small class="text-muted d-md-none">{{ $enrollment->enrolled_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</small>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $enrollment->classroom->tutor?->user?->name ?? '-' }}</td>
                            <td class="d-none d-md-table-cell">{{ $enrollment->enrolled_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                            <td><x-status-badge :color="$enrollment->status->badgeClass()" :label="$enrollment->status->label()" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state title="Belum ada pendaftaran kelas" message="Siswa ini belum terdaftar di kelas mana pun." /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
