@extends('adminlte::page')

@section('title', 'Pendaftaran Siswa')

@section('content_header')
    <x-page-header
        title="Pendaftaran Siswa Baru"
        :breadcrumbs="[['label' => 'Siswa', 'url' => route('admin.students.index')], ['label' => 'Daftar Baru']]"
        :backUrl="route('admin.students.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <form method="POST" action="{{ route('admin.students.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <x-adminlte-card title="Data Minimal Siswa &amp; Akun Login" theme="primary" outline>
                    <p class="text-muted small mb-3">
                        Data anak di bawah umur dikumpulkan seminimal mungkin sesuai prinsip privasi.
                    </p>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <x-form-field name="name" label="Nama Lengkap Siswa" autocomplete="name" required />
                        </div>
                        <div class="col-12 col-md-6">
                            <x-form-field name="email" type="email" label="Email Login Siswa" autocomplete="email" required />
                        </div>
                        <div class="col-12 col-md-6">
                            <x-form-field name="password" type="password" label="Kata Sandi" autocomplete="new-password" required />
                        </div>
                        <div class="col-12 col-md-6">
                            <x-form-field name="password_confirmation" type="password" label="Konfirmasi Kata Sandi" autocomplete="new-password" required />
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form-field name="student_code" label="Kode Siswa" placeholder="Otomatis jika kosong" />
                        </div>
                        <div class="col-6 col-md-4">
                            <x-form-field name="level_id" type="select" label="Jenjang" required>
                                <option value="">Pilih Jenjang</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}" @selected((string) old('level_id') === (string) $level->id)>
                                        {{ $level->code }} - {{ $level->name }}
                                    </option>
                                @endforeach
                            </x-form-field>
                        </div>
                        <div class="col-6 col-md-4">
                            <x-form-field name="status" type="select" label="Status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', 'active') === $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </x-form-field>
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form-field name="grade_label" label="Kelas Sekolah" placeholder="Contoh: Kelas 5" />
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form-field name="school_name" label="Asal Sekolah" />
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form-field name="birth_date" type="date" label="Tanggal Lahir" />
                        </div>
                        <div class="col-12 col-md-6">
                            <x-form-field name="joined_at" type="date" label="Tanggal Bergabung" :value="now('Asia/Jakarta')->toDateString()" />
                        </div>
                        <div class="col-12 col-md-6">
                            <x-form-field name="avatar" type="file" label="Foto Profil" accept=".jpg,.jpeg,.png,.webp" help="Opsional, maks 2MB." />
                        </div>
                    </div>
                </x-adminlte-card>
            </div>

            <div class="col-12 col-lg-6">
                <x-adminlte-card title="Penautan Orang Tua / Wali &amp; Kelas Awal" theme="success" outline>
                    <div class="mb-3">
                        <x-form-field name="guardian_mode" id="guardian_mode" type="select" label="Mode Orang Tua / Wali" required>
                            <option value="existing" @selected(old('guardian_mode', 'existing') === 'existing')>Pilih Orang Tua yang Sudah Ada</option>
                            <option value="new" @selected(old('guardian_mode') === 'new')>Buat Akun Orang Tua Baru Sekaligus</option>
                            <option value="none" @selected(old('guardian_mode') === 'none')>Tautkan Nanti</option>
                        </x-form-field>
                    </div>

                    <div id="guardian-existing-fields" class="row g-3 mb-3">
                        <div class="col-12 col-md-8">
                            <x-form-field name="guardian_id" type="select" label="Pilih Orang Tua">
                                <option value="">Pilih Orang Tua</option>
                                @foreach ($guardians as $guardian)
                                    <option value="{{ $guardian->id }}" @selected((string) old('guardian_id') === (string) $guardian->id)>
                                        {{ $guardian->user->name }} ({{ $guardian->user->email }})
                                    </option>
                                @endforeach
                            </x-form-field>
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form-field name="relationship" type="select" label="Hubungan">
                                @foreach ($relationships as $rel)
                                    <option value="{{ $rel->value }}" @selected(old('relationship', 'wali') === $rel->value)>
                                        {{ $rel->label() }}
                                    </option>
                                @endforeach
                            </x-form-field>
                        </div>
                    </div>

                    <div id="guardian-new-fields" class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <x-form-field name="guardian_name" label="Nama Orang Tua / Wali" />
                        </div>
                        <div class="col-12 col-md-6">
                            <x-form-field name="guardian_email" type="email" label="Email Orang Tua" />
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form-field name="guardian_password" type="password" label="Kata Sandi Orang Tua" />
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form-field name="guardian_phone" type="tel" label="No. Telepon" autocomplete="tel" />
                        </div>
                        <div class="col-12 col-md-4">
                            <x-form-field name="guardian_occupation" label="Pekerjaan" />
                        </div>
                    </div>

                    <hr>
                    <div class="mb-3">
                        <x-form-field name="class_id" type="select" label="Daftarkan ke Kelas Awal">
                            <option value="">Belum Didaftarkan ke Kelas</option>
                            @foreach ($classes as $classroom)
                                <option value="{{ $classroom->id }}" @selected((string) old('class_id') === (string) $classroom->id)>
                                    [{{ $classroom->level->code }}] {{ $classroom->name }} ({{ $classroom->academic_year }})
                                </option>
                            @endforeach
                        </x-form-field>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1" aria-hidden="true"></i> Daftarkan Siswa &amp; Buat Akun
                    </button>
                </x-adminlte-card>
            </div>
        </div>
    </form>
@endsection

@push('js')
<script>
(function () {
        const modeSelect = document.getElementById('guardian_mode');
        const existingBox = document.getElementById('guardian-existing-fields');
        const newBox = document.getElementById('guardian-new-fields');

        function toggleGuardianFields() {
            const val = modeSelect.value;
            existingBox.classList.toggle('d-none', val !== 'existing');
            newBox.classList.toggle('d-none', val !== 'new');
        }

        modeSelect?.addEventListener('change', toggleGuardianFields);
        toggleGuardianFields();
    })();
</script>
@endpush
