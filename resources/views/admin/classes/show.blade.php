@extends('adminlte::page')

@section('title', 'Detail Kelas')

@section('content_header')
    <x-page-header
        :title="'Detail Kelas: ' . $classroom->name"
        :breadcrumbs="[['label' => 'Kelas', 'url' => route('admin.classes.index')], ['label' => $classroom->name]]"
        :backUrl="route('admin.classes.index')"
    >
        <x-slot:actions>
            <a href="{{ route('admin.classes.edit', $classroom) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1" aria-hidden="true"></i> Ubah
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <x-adminlte-card title="Informasi Kelas" theme="primary" outline>
                <table class="table table-sm mb-0">
                    <tr><th scope="row">Kode</th><td><code>{{ $classroom->code }}</code></td></tr>
                    <tr><th scope="row">Nama</th><td>{{ $classroom->name }}</td></tr>
                    <tr><th scope="row">Jenjang</th><td>{{ $classroom->level->code }} - {{ $classroom->level->name }}</td></tr>
                    <tr><th scope="row">Tutor</th><td>{{ $classroom->tutor?->user?->name ?? 'Belum ditentukan' }}</td></tr>
                    <tr><th scope="row">Tahun Ajaran</th><td>{{ $classroom->academic_year }}</td></tr>
                    <tr><th scope="row">Kapasitas</th><td>{{ $classroom->capacity }} siswa</td></tr>
                    <tr><th scope="row">Status</th><td><x-status-badge :color="$classroom->status->badgeClass()" :label="$classroom->status->label()" /></td></tr>
                </table>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-8">
            <x-adminlte-card title="Siswa Terdaftar" theme="success" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col" class="d-none d-sm-table-cell">Kode Siswa</th>
                            <th scope="col">Nama Siswa</th>
                            <th scope="col">Jenjang</th>
                            <th scope="col" class="d-none d-md-table-cell">Tanggal Masuk</th>
                            <th scope="col">Status</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($classroom->enrollments as $enrollment)
                        <tr>
                            <td class="d-none d-sm-table-cell"><code>{{ $enrollment->student->student_code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $enrollment->student->user->name }}</div>
                                <small class="text-muted d-sm-none"><code>{{ $enrollment->student->student_code }}</code></small>
                            </td>
                            <td>{{ $enrollment->student->level->code }}</td>
                            <td class="d-none d-md-table-cell">{{ $enrollment->enrolled_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                            <td><x-status-badge :color="$enrollment->status->badgeClass()" :label="$enrollment->status->label()" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state title="Belum ada siswa di kelas ini" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
