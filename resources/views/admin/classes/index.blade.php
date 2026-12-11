@extends('adminlte::page')

@section('title', 'Data Kelas')

@section('content_header')
    <x-page-header
        title="Data Kelas"
        subtitle="Kelola kelas bimbel Bahasa Inggris per jenjang"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Kelas']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('admin.reports.classes.excel', request()->query())"
                :pdfUrl="route('admin.reports.classes.pdf', request()->query())"
            />
            <a href="{{ route('admin.classes.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Kelas
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Kelas Bimbel" theme="primary" outline>
        <form method="GET" action="{{ route('admin.classes.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-3">
                <label for="cls_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="cls_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode, nama, tahun...">
            </div>
            <div class="col-6 col-md-2">
                <label for="cls_level" class="form-label form-label-sm">Jenjang</label>
                <select id="cls_level" name="level_id" class="form-select form-select-sm">
                    <option value="">Semua Jenjang</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" @selected((string) ($filters['level_id'] ?? '') === (string) $level->id)>{{ $level->code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="cls_tutor" class="form-label form-label-sm">Tutor</label>
                <select id="cls_tutor" name="tutor_id" class="form-select form-select-sm">
                    <option value="">Semua Tutor</option>
                    @foreach ($tutors as $tutor)
                        <option value="{{ $tutor->id }}" @selected((string) ($filters['tutor_id'] ?? '') === (string) $tutor->id)>{{ $tutor->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="cls_status" class="form-label form-label-sm">Status</label>
                <select id="cls_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Nama Kelas</th>
                    <th scope="col">Jenjang</th>
                    <th scope="col" class="d-none d-lg-table-cell">Tutor Pengampu</th>
                    <th scope="col" class="d-none d-xl-table-cell">Tahun Ajaran</th>
                    <th scope="col" class="d-none d-md-table-cell">Kapasitas</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($classes as $classroom)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $classroom->code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $classroom->name }}</div>
                        <small class="text-muted d-lg-none">{{ $classroom->tutor?->user?->name ?? 'Belum ditentukan' }} ({{ $classroom->active_enrollments_count }}/{{ $classroom->capacity }})</small>
                    </td>
                    <td><span class="badge text-bg-light border">{{ $classroom->level->code }}</span></td>
                    <td class="d-none d-lg-table-cell">{{ $classroom->tutor?->user?->name ?? 'Belum ditentukan' }}</td>
                    <td class="d-none d-xl-table-cell">{{ $classroom->academic_year }}</td>
                    <td class="d-none d-md-table-cell">{{ $classroom->active_enrollments_count }} / {{ $classroom->capacity }}</td>
                    <td><x-status-badge :color="$classroom->status->badgeClass()" :label="$classroom->status->label()" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.classes.show', $classroom) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('admin.classes.edit', $classroom) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <x-confirm-delete :action="route('admin.classes.destroy', $classroom)" confirm="Hapus kelas ini?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        <x-empty-state icon="bi-door-open" title="Belum ada data kelas" :actionUrl="route('admin.classes.create')" actionLabel="Tambah Kelas" />
                    </td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $classes->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
