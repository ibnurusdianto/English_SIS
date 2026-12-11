@extends('adminlte::auth.auth-master', ['authType' => 'login', 'title' => 'Masuk'])

@section('auth_body')
    <h1 class="h5 text-center fw-semibold mb-3">{{ __('adminlte.sign_in_to_start_session') }}</h1>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <form action="{{ route('login') }}" method="post">
        @csrf

        <div class="mb-3">
            <label for="login_email" class="form-label fw-semibold">
                {{ __('adminlte.email') }} <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                <input type="email"
                       id="login_email"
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

        <div class="mb-3">
            <label for="login_password" class="form-label fw-semibold">
                {{ __('adminlte.password') }} <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>
                <input type="password"
                       id="login_password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan kata sandi"
                       autocomplete="current-password"
                       required>
                <button type="button"
                        class="btn btn-outline-secondary"
                        id="toggleLoginPassword"
                        aria-label="Tampilkan atau sembunyikan kata sandi">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember" @checked(old('remember'))>
                <label class="form-check-label" for="remember">{{ __('adminlte.remember_me') }}</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none">
                    {{ __('adminlte.i_forgot_my_password') }}
                </a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> {{ __('adminlte.sign_in') }}
        </button>
    </form>

    @feature('library_public_catalog')
        <hr class="my-3">
        <div class="text-center">
            <a href="{{ route('public.catalog.index') }}" class="btn btn-outline-primary w-100">
                <i class="bi bi-book-half me-1" aria-hidden="true"></i> Lihat Katalog Perpustakaan Publik
            </a>
        </div>
    @endfeature
@endsection

@push('js')
<script>
document.getElementById('toggleLoginPassword')?.addEventListener('click', function () {
    const input = document.getElementById('login_password');
    const icon = this.querySelector('i');
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    if (icon) {
        icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
    }
});
</script>
@endpush
