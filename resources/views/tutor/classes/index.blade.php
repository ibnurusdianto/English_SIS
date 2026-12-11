@extends('adminlte::page')

@section('title', 'Kelas Diampu')

@section('content_header')
    <x-page-header
        title="Kelas yang Saya Ampu"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('tutor.dashboard')], ['label' => 'Kelas Diampu']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Kelas" theme="primary" outline>
        <form method="GET" action="{{ route('tutor.classes.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-6">
                <label for="tut_cls_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="tut_cls_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode atau nama kelas...">
            </div>
            <div class="col-6 col-md-3">
                <label for="tut_cls_status" class="form-label form-label-sm">Status</label>
                <select id="tut_cls_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option>
                    <option value="archived" @selected(($filters['status'] ?? '') === 'archived')>Arsip</option>
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('tutor.classes.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Nama Kelas</th>
                    <th scope="col">Jenjang</th>
                    <th scope="col" class="d-none d-md-table-cell">Tahun Ajaran</th>
                    <th scope="col">Siswa</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($classes as $classroom)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $classroom->code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $classroom->name }}</div>
                        <small class="text-muted d-md-none">{{ $classroom->academic_year }}</small>
                    </td>
                    <td><span class="badge text-bg-light border">{{ $classroom->level->code }}</span></td>
                    <td class="d-none d-md-table-cell">{{ $classroom->academic_year }}</td>
                    <td>{{ $classroom->active_enrollments_count }} / {{ $classroom->capacity }}</td>
                    <td><x-status-badge :color="$classroom->status->badgeClass()" :label="$classroom->status->label()" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('tutor.classes.show', $classroom) }}" class="btn btn-sm btn-outline-info">Lihat Siswa</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state icon="bi-easel" title="Belum ada kelas ditemukan" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $classes->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
