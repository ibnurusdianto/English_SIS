@extends('adminlte::page')

@section('title', 'Profil Saya')

@section('content_header')
    <x-page-header
        title="Profil Akun"
        subtitle="Kelola nama, email, foto profil, dan kata sandi akun Anda"
        :breadcrumbs="[['label' => 'Profil Saya']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <x-adminlte-card title="Informasi Profil & Foto" theme="primary" outline>
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img
                            src="{{ $user->profile_photo_url ?? asset('vendor/adminlte/img/user2-160x160.jpg') }}"
                            alt="Foto {{ $user->name }}"
                            class="rounded-circle object-fit-cover border"
                            width="72"
                            height="72"
                        >
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="small text-muted">{{ $user->primaryRoleLabel() }}</div>
                            @if ($user->avatar_path)
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" id="remove_avatar" name="remove_avatar" value="1">
                                    <label class="form-check-label small" for="remove_avatar">Hapus foto saat ini</label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="profile_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="profile_name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="profile_email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" id="profile_email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="profile_avatar" class="form-label">Unggah Foto Baru (JPG/PNG/WEBP, maks. 2 MB)</label>
                        <input type="file" id="profile_avatar" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-control @error('avatar') is-invalid @enderror">
                        @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-6">
            <x-adminlte-card title="Ubah Kata Sandi" theme="warning" outline>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">Kata Sandi Baru <span class="text-danger">*</span></label>
                        <input type="password" id="new_password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required>
                        <div class="form-text">Minimal 8 karakter.</div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                        <input type="password" id="new_password_confirmation" name="password_confirmation" class="form-control" minlength="8" required>
                    </div>

                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="bi bi-key me-1" aria-hidden="true"></i> Perbarui Kata Sandi
                    </button>
                </form>
            </x-adminlte-card>
        </div>
    </div>
@endsection
