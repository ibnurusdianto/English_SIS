@extends('adminlte::page')

@section('title', 'Tambah Tutor')

@section('content_header')
    <x-page-header
        title="Tambah Tutor"
        :breadcrumbs="[['label' => 'Tutor', 'url' => route('admin.tutors.index')], ['label' => 'Tambah']]"
        :backUrl="route('admin.tutors.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Tutor Baru" theme="primary" outline>
        <form method="POST" action="{{ route('admin.tutors.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="employee_code" label="Kode Tutor" placeholder="TUT-001" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="name" label="Nama Lengkap" autocomplete="name" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="email" type="email" label="Email Login" autocomplete="email" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password" type="password" label="Kata Sandi" autocomplete="new-password" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" autocomplete="new-password" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="phone" type="tel" label="Nomor Telepon" autocomplete="tel" placeholder="08..." />
                </div>
                <div class="col-12 col-md-8">
                    <x-form-field name="specialization" label="Spesialisasi" placeholder="Speaking, Grammar, TOEFL Junior" />
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', true))>
                        <label class="form-check-label" for="is_active">Tutor Aktif</label>
                    </div>
                </div>
                <div class="col-12">
                    <x-form-field name="bio" type="textarea" label="Bio Singkat" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Tutor</button>
                <a href="{{ route('admin.tutors.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
