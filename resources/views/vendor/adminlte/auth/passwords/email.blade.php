@extends('adminlte::auth.auth-master', ['authType' => 'login', 'title' => 'Lupa Kata Sandi'])

@section('auth_body')
    <h1 class="h5 text-center fw-semibold mb-2">Lupa Kata Sandi</h1>
    <p class="text-muted small text-center mb-3">{{ __('adminlte.you_forgot_password') }}</p>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <form action="{{ route('password.email') }}" method="post">
        @csrf

        <div class="mb-3">
            <label for="reset_request_email" class="form-label fw-semibold">
                {{ __('adminlte.email') }} <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                <input type="email"
                       id="reset_request_email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@contoh.com"
                       autocomplete="email"
                       inputmode="email"
                       required
                       autofocus>
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold mb-3">
            {{ __('adminlte.request_new_password') }}
        </button>
    </form>

    <div class="text-center">
        <a href="{{ route('login') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Halaman Masuk
        </a>
    </div>
@endsection
