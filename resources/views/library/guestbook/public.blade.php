@extends('layouts.public')

@section('title', 'Buku Tamu Perpustakaan')
@section('meta_description', 'Isi buku tamu kunjungan perpustakaan Bimbel English.')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-7 col-lg-6">
            <div class="bg-white rounded-3 shadow-sm p-4">
                <h1 class="h4 fw-bold mb-1">Buku Tamu Perpustakaan</h1>
                <p class="text-muted mb-3">Silakan isi data kunjunganmu sebelum membaca atau meminjam buku.</p>

                <x-flash-messages />

                <form method="POST" action="{{ route('library.guestbook.store') }}">
                    @csrf
                    <input type="hidden" name="is_public" value="1">
                    <div class="d-none" aria-hidden="true">
                        <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <x-form-field name="name" id="gb_name" label="Nama Lengkap" autocomplete="name" required />
                    </div>
                    <div class="mb-3">
                        <x-form-field name="affiliation" id="gb_affiliation" label="Kelas / Asal" placeholder="Contoh: Kelas SD-A / Wali Murid" required />
                    </div>
                    <div class="mb-3">
                        <x-form-field name="purpose" id="gb_purpose" label="Tujuan Kunjungan" placeholder="Membaca buku / Mengembalikan buku / Belajar" required />
                    </div>
                    <div class="mb-3">
                        <label for="gb_captcha" class="form-label fw-medium">
                            Verifikasi: {{ $captchaQuestion }} <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input type="number" id="gb_captcha" inputmode="numeric" name="captcha_answer" class="form-control public-tap-target @error('captcha_answer') is-invalid @enderror" required>
                        @error('captcha_answer')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 public-tap-target fw-semibold">
                        <i class="bi bi-check-circle me-1" aria-hidden="true"></i> Catat Kunjungan Saya
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
