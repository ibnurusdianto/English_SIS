@extends('adminlte::page')

@section('title', 'Tambah Pengguna')

@section('content_header')
    <x-page-header
        title="Tambah Pengguna"
        :breadcrumbs="[['label' => 'Pengguna', 'url' => route('admin.users.index')], ['label' => 'Tambah']]"
        :backUrl="route('admin.users.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Pengguna Baru" theme="primary" outline>
        <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="name" label="Nama Lengkap" autocomplete="name" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="email" type="email" label="Email" autocomplete="email" placeholder="nama@contoh.com" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="role" type="select" label="Peran (Role)" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password" type="password" label="Kata Sandi" autocomplete="new-password" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" autocomplete="new-password" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="avatar" type="file" label="Foto Profil" accept=".jpg,.jpeg,.png,.webp" help="Opsional. Format JPG/PNG/WebP maksimal 2MB." />
                </div>
                <div class="col-12 col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', true))>
                        <label class="form-check-label" for="is_active">Akun Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
