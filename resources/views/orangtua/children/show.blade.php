@extends('adminlte::page')

@section('title', 'Detail Anak')

@section('content_header')
    <x-page-header
        :title="'Ringkasan Anak: ' . $student->user->name"
        :breadcrumbs="[['label' => 'Ringkasan Anak', 'url' => route('orangtua.children.index')], ['label' => $student->user->name]]"
        :backUrl="route('orangtua.children.index')"
    >
        <x-slot:actions>
            <a href="{{ route('orangtua.children.rekap', $student) }}" class="btn btn-success btn-sm">
                <i class="bi bi-graph-up me-1" aria-hidden="true"></i> Jadwal, Absensi &amp; Nilai
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Identitas Siswa" theme="primary" outline>
                <table class="table table-sm mb-0">
                    <tr><th scope="row">Kode Siswa</th><td><code>{{ $student->student_code }}</code></td></tr>
                    <tr><th scope="row">Nama</th><td>{{ $student->user->name }}</td></tr>
                    <tr><th scope="row">Jenjang</th><td>{{ $student->level->code }} - {{ $student->level->name }}</td></tr>
                    <tr><th scope="row">Kelas Sekolah</th><td>{{ $student->grade_label ?? '-' }}</td></tr>
                    <tr><th scope="row">Status</th><td><x-status-badge :color="$student->status->badgeClass()" :label="$student->status->label()" /></td></tr>
                </table>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Kelas yang Diikuti" theme="success" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                            <th scope="col">Nama Kelas</th>
                            <th scope="col" class="d-none d-md-table-cell">Tutor</th>
                            <th scope="col">Status</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($student->enrollments as $enrollment)
                        <tr>
                            <td class="d-none d-sm-table-cell"><code>{{ $enrollment->classroom->code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $enrollment->classroom->name }}</div>
                                <small class="text-muted d-md-none">{{ $enrollment->classroom->tutor?->user?->name ?? '-' }}</small>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $enrollment->classroom->tutor?->user?->name ?? '-' }}</td>
                            <td><x-status-badge :color="$enrollment->status->badgeClass()" :label="$enrollment->status->label()" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"><x-empty-state title="Belum ada kelas terdaftar" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
