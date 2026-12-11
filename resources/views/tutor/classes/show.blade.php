@extends('adminlte::page')

@section('title', 'Detail Kelas Tutor')

@section('content_header')
    <x-page-header
        :title="'Kelas: ' . $classroom->name"
        :breadcrumbs="[['label' => 'Kelas Diampu', 'url' => route('tutor.classes.index')], ['label' => $classroom->name]]"
        :backUrl="route('tutor.classes.index')"
    />
@endsection

@section('content')
    <x-adminlte-card title="Peserta Didik ({{ $classroom->level->code }} - {{ $classroom->academic_year }})" theme="primary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode Siswa</th>
                    <th scope="col">Nama Siswa</th>
                    <th scope="col">Jenjang</th>
                    <th scope="col">Status Pendaftaran</th>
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
                    <td><x-status-badge :color="$enrollment->status->badgeClass()" :label="$enrollment->status->label()" /></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4"><x-empty-state title="Belum ada siswa terdaftar" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
