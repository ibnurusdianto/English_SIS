@extends('adminlte::page')

@section('title', 'Tambah Orang Tua')

@section('content_header')
    <x-page-header
        title="Tambah Orang Tua / Wali"
        :breadcrumbs="[['label' => 'Orang Tua', 'url' => route('admin.guardians.index')], ['label' => 'Tambah']]"
        :backUrl="route('admin.guardians.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Orang Tua Baru" theme="primary" outline>
        <form method="POST" action="{{ route('admin.guardians.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="name" label="Nama Lengkap" autocomplete="name" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="email" type="email" label="Email Login" autocomplete="email" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="password" type="password" label="Kata Sandi" autocomplete="new-password" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" autocomplete="new-password" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="phone" type="tel" label="Nomor Telepon" autocomplete="tel" placeholder="08..." />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="occupation" label="Pekerjaan" />
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', true))>
                        <label class="form-check-label" for="is_active">Akun Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Orang Tua</button>
                <a href="{{ route('admin.guardians.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
