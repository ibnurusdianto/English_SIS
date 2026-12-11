@extends('adminlte::page')

@section('title', 'Data Jenjang')

@section('content_header')
    <x-page-header
        title="Data Jenjang (SD / SMP / SMA)"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Jenjang']]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.levels.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Jenjang
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Jenjang" theme="primary" outline>
        <form method="GET" action="{{ route('admin.levels.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-6">
                <label for="lvl_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="lvl_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode atau nama jenjang...">
            </div>
            <div class="col-6 col-md-3">
                <label for="lvl_active" class="form-label form-label-sm">Status</label>
                <select id="lvl_active" name="is_active" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(($filters['is_active'] ?? '') === '1')>Aktif</option>
                    <option value="0" @selected(($filters['is_active'] ?? '') === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.levels.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Urutan</th>
                    <th scope="col">Kode</th>
                    <th scope="col">Nama Jenjang</th>
                    <th scope="col" class="d-none d-md-table-cell">Kelas</th>
                    <th scope="col" class="d-none d-md-table-cell">Siswa</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($levels as $level)
                <tr>
                    <td class="d-none d-sm-table-cell">{{ $level->sort_order }}</td>
                    <td><code>{{ $level->code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $level->name }}</div>
                        <small class="text-muted d-md-none">{{ $level->classes_count }} kelas • {{ $level->students_count }} siswa</small>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $level->classes_count }}</td>
                    <td class="d-none d-md-table-cell">{{ $level->students_count }}</td>
                    <td>
                        <x-status-badge :color="$level->is_active ? 'success' : 'secondary'" :label="$level->is_active ? 'Aktif' : 'Nonaktif'" />
                    </td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.levels.edit', $level) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <x-confirm-delete :action="route('admin.levels.destroy', $level)" confirm="Hapus jenjang ini?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state title="Belum ada data jenjang" :actionUrl="route('admin.levels.create')" actionLabel="Tambah Jenjang" />
                    </td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $levels->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
