@extends('adminlte::auth.auth-master', ['authType' => 'login', 'title' => 'Atur Ulang Kata Sandi'])

@section('auth_body')
    <h1 class="h5 text-center fw-semibold mb-2">Atur Ulang Kata Sandi</h1>
    <p class="text-muted small text-center mb-3">{{ __('adminlte.recover_password_now') }}</p>

    <form action="{{ route('password.update') }}" method="post">
        @csrf
        <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

        <div class="mb-3">
            <label for="reset_email" class="form-label fw-semibold">
                {{ __('adminlte.email') }} <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input type="email"
                   id="reset_email"
                   name="email"
                   value="{{ old('email', $email ?? '') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   autocomplete="email"
                   required
                   autofocus>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="reset_password" class="form-label fw-semibold">
                Kata Sandi Baru <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input type="password"
                   id="reset_password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   autocomplete="new-password"
                   required>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="reset_password_confirmation" class="form-label fw-semibold">
                {{ __('adminlte.confirm_password') }} <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input type="password"
                   id="reset_password_confirmation"
                   name="password_confirmation"
                   class="form-control"
                   autocomplete="new-password"
                   required>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold">
            {{ __('adminlte.change_password') }}
        </button>
    </form>
@endsection
