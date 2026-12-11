@extends('adminlte::page')

@section('title', 'Data Orang Tua')

@section('content_header')
    <x-page-header
        title="Data Orang Tua / Wali"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Orang Tua']]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.guardians.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Orang Tua
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Orang Tua / Wali" theme="primary" outline>
        <form method="GET" action="{{ route('admin.guardians.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-9">
                <label for="guard_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="guard_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama, email, atau nomor telepon...">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="{{ route('admin.guardians.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col" class="d-none d-md-table-cell">Telepon</th>
                    <th scope="col" class="d-none d-lg-table-cell">Pekerjaan</th>
                    <th scope="col">Anak</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($guardians as $guardian)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $guardian->user->name }}</div>
                        <small class="text-muted text-break">{{ $guardian->user->email }}</small>
                        <div class="small text-muted d-md-none">{{ $guardian->phone ?? '-' }}</div>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $guardian->phone ?? '-' }}</td>
                    <td class="d-none d-lg-table-cell">{{ $guardian->occupation ?? '-' }}</td>
                    <td>{{ $guardian->students_count }}</td>
                    <td>
                        <x-status-badge :color="$guardian->user->is_active ? 'success' : 'secondary'" :label="$guardian->user->is_active ? 'Aktif' : 'Nonaktif'" />
                    </td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.guardians.edit', $guardian) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <x-confirm-delete :action="route('admin.guardians.destroy', $guardian)" confirm="Hapus data orang tua ini?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state icon="bi-person-hearts" title="Belum ada data orang tua" :actionUrl="route('admin.guardians.create')" actionLabel="Tambah Orang Tua" />
                    </td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $guardians->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
