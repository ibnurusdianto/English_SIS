@extends('adminlte::page')

@section('title', 'Kelas Saya')

@php
$isElementary = auth()->user()?->student?->level?->code === 'SD';
@endphp

@section('content_header')
    <x-page-header
        :title="$isElementary ? 'Kelas Belajar Kamu' : 'Kelas Saya'"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('siswa.dashboard')], ['label' => 'Kelas Saya']]"
    />
@endsection

@section('content')
    <x-adminlte-card :title="$isElementary ? 'Daftar Kelas Kamu' : 'Daftar Kelas Diikuti'" theme="primary" outline>
        <form method="GET" action="{{ route('siswa.classes.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-8">
                <label for="sis_cls_search" class="form-label form-label-sm">Cari Kelas</label>
                <input type="text" id="sis_cls_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama atau kode kelas...">
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="{{ route('siswa.classes.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode Kelas</th>
                    <th scope="col">Nama Kelas</th>
                    <th scope="col">Jenjang</th>
                    <th scope="col" class="d-none d-md-table-cell">Tutor</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($enrollments as $enrollment)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $enrollment->classroom->code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $enrollment->classroom->name }}</div>
                        <small class="text-muted d-md-none">{{ $enrollment->classroom->tutor?->user?->name ?? '-' }}</small>
                    </td>
                    <td>{{ $enrollment->classroom->level->code }}</td>
                    <td class="d-none d-md-table-cell">{{ $enrollment->classroom->tutor?->user?->name ?? '-' }}</td>
                    <td><x-status-badge :color="$enrollment->status->badgeClass()" :label="$enrollment->status->label()" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('siswa.classes.show', $enrollment->classroom) }}" class="btn btn-sm btn-outline-info">Detail</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><x-empty-state title="Belum ada kelas ditemukan" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $enrollments->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
