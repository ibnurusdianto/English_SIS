@extends('adminlte::page')

@section('title', 'Manajemen Pengguna')

@section('content_header')
    <x-page-header
        title="Manajemen Pengguna"
        subtitle="Kelola akun admin, tutor, siswa, dan orang tua"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Pengguna']]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Pengguna
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Pengguna" theme="primary" outline>
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="user_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="user_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama atau email...">
            </div>
            <div class="col-6 col-md-3">
                <label for="user_role" class="form-label form-label-sm">Peran</label>
                <select id="user_role" name="role" class="form-select form-select-sm">
                    <option value="">Semua Peran</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(($filters['role'] ?? '') === $role->value)>{{ $role->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="user_active" class="form-label form-label-sm">Status</label>
                <select id="user_active" name="is_active" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(($filters['is_active'] ?? '') === '1')>Aktif</option>
                    <option value="0" @selected(($filters['is_active'] ?? '') === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Pengguna</th>
                    <th scope="col" class="d-none d-md-table-cell">Email</th>
                    <th scope="col">Peran</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if ($user->profile_photo_url)
                                <img src="{{ $user->profile_photo_url }}" alt="Foto {{ $user->name }}" class="rounded-circle object-fit-cover" width="36" height="36" loading="lazy">
                            @endif
                            <div class="min-w-0">
                                <div class="fw-semibold text-break">{{ $user->name }}</div>
                                <small class="text-muted d-md-none text-break">{{ $user->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="d-none d-md-table-cell text-break">{{ $user->email }}</td>
                    <td><x-status-badge color="info" :label="$user->primaryRoleLabel()" icon="bi-person-badge" /></td>
                    <td>
                        <x-status-badge :color="$user->is_active ? 'success' : 'secondary'" :label="$user->is_active ? 'Aktif' : 'Nonaktif'" />
                    </td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @if (auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <x-confirm-delete
                                    :action="route('admin.users.destroy', $user)"
                                    confirm="Yakin ingin menghapus pengguna ini?"
                                />
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <x-empty-state
                            icon="bi-people"
                            title="Tidak ada pengguna ditemukan"
                            message="Coba ubah filter atau tambahkan akun pengguna baru."
                            :actionUrl="route('admin.users.create')"
                            actionLabel="Tambah Pengguna"
                        />
                    </td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $users->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
