@extends('adminlte::page')

@section('title', 'Ubah Pengguna')

@section('content_header')
    <x-page-header
        title="Ubah Pengguna"
        :breadcrumbs="[['label' => 'Pengguna', 'url' => route('admin.users.index')], ['label' => 'Ubah']]"
        :backUrl="route('admin.users.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Pengguna: {{ $user->name }}" theme="primary" outline>
        <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="name" label="Nama Lengkap" :value="$user->name" autocomplete="name" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="email" type="email" label="Email" :value="$user->email" autocomplete="email" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="role" type="select" label="Peran (Role)" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected(old('role', $user->roles->first()?->name) === $role->value)>{{ $role->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password" type="password" label="Kata Sandi Baru" autocomplete="new-password" help="Kosongkan jika tidak ingin mengubah." />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password_confirmation" type="password" label="Konfirmasi Kata Sandi Baru" autocomplete="new-password" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="avatar" type="file" label="Ganti Foto Profil" accept=".jpg,.jpeg,.png,.webp" help="Opsional, format JPG/PNG/WebP maksimal 2MB." />
                </div>
                <div class="col-12 col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $user->is_active))>
                        <label class="form-check-label" for="is_active">Akun Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Pengguna</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
