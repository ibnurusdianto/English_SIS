@extends('adminlte::page')

@section('title', 'Data Tutor')

@section('content_header')
    <x-page-header
        title="Data Tutor"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Tutor']]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.tutors.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Tutor
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Tutor Pengampu" theme="primary" outline>
        <form method="GET" action="{{ route('admin.tutors.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-6">
                <label for="tutor_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="tutor_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode, nama, email, atau spesialisasi...">
            </div>
            <div class="col-6 col-md-3">
                <label for="tutor_status" class="form-label form-label-sm">Status</label>
                <select id="tutor_status" name="is_active" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(($filters['is_active'] ?? '') === '1')>Aktif</option>
                    <option value="0" @selected(($filters['is_active'] ?? '') === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.tutors.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Nama Tutor</th>
                    <th scope="col" class="d-none d-lg-table-cell">Telepon</th>
                    <th scope="col" class="d-none d-md-table-cell">Spesialisasi</th>
                    <th scope="col">Kelas</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($tutors as $tutor)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $tutor->employee_code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $tutor->user->name }}</div>
                        <small class="text-muted text-break">{{ $tutor->user->email }}</small>
                        <div class="small text-muted d-md-none">{{ $tutor->specialization ?? '-' }}</div>
                    </td>
                    <td class="d-none d-lg-table-cell">{{ $tutor->phone ?? '-' }}</td>
                    <td class="d-none d-md-table-cell">{{ $tutor->specialization ?? '-' }}</td>
                    <td>{{ $tutor->classes_count }}</td>
                    <td>
                        <x-status-badge :color="$tutor->is_active ? 'success' : 'secondary'" :label="$tutor->is_active ? 'Aktif' : 'Nonaktif'" />
                    </td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.tutors.edit', $tutor) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <x-confirm-delete :action="route('admin.tutors.destroy', $tutor)" confirm="Hapus tutor ini beserta akun loginnya?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state icon="bi-person-workspace" title="Belum ada data tutor" :actionUrl="route('admin.tutors.create')" actionLabel="Tambah Tutor" />
                    </td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $tutors->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
