@extends('adminlte::page')

@section('title', 'Ubah Tutor')

@section('content_header')
    <x-page-header
        title="Ubah Tutor"
        :breadcrumbs="[['label' => 'Tutor', 'url' => route('admin.tutors.index')], ['label' => 'Ubah']]"
        :backUrl="route('admin.tutors.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Tutor: {{ $tutor->user->name }}" theme="primary" outline>
        <form method="POST" action="{{ route('admin.tutors.update', $tutor) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="employee_code" label="Kode Tutor" :value="$tutor->employee_code" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="name" label="Nama Lengkap" :value="$tutor->user->name" autocomplete="name" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="email" type="email" label="Email Login" :value="$tutor->user->email" autocomplete="email" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password" type="password" label="Kata Sandi Baru" autocomplete="new-password" help="Opsional, kosongkan jika tetap." />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password_confirmation" type="password" label="Konfirmasi Kata Sandi Baru" autocomplete="new-password" />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="phone" type="tel" label="Nomor Telepon" :value="$tutor->phone" autocomplete="tel" />
                </div>
                <div class="col-12 col-md-8">
                    <x-form-field name="specialization" label="Spesialisasi" :value="$tutor->specialization" />
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $tutor->is_active))>
                        <label class="form-check-label" for="is_active">Tutor Aktif</label>
                    </div>
                </div>
                <div class="col-12">
                    <x-form-field name="bio" type="textarea" label="Bio Singkat" :value="$tutor->bio" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Tutor</button>
                <a href="{{ route('admin.tutors.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
