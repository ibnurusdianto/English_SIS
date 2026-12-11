@extends('adminlte::page')

@section('title', 'Ubah Siswa')

@section('content_header')
    <x-page-header
        title="Ubah Data Siswa"
        :breadcrumbs="[['label' => 'Siswa', 'url' => route('admin.students.index')], ['label' => $student->user->name, 'url' => route('admin.students.show', $student)], ['label' => 'Ubah']]"
        :backUrl="route('admin.students.show', $student)"
    />
@endsection

@section('content')
    <x-flash-messages />

    @php
$primaryGuardian = $student->guardians->first();
@endphp

    <x-adminlte-card title="Edit Siswa: {{ $student->user->name }}" theme="primary" outline>
        <form method="POST" action="{{ route('admin.students.update', $student) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="student_code" label="Kode Siswa" :value="$student->student_code" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="name" label="Nama Lengkap" :value="$student->user->name" autocomplete="name" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="email" type="email" label="Email Login" :value="$student->user->email" autocomplete="email" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password" type="password" label="Kata Sandi Baru" help="Opsional, kosongkan jika tetap." />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="password_confirmation" type="password" label="Konfirmasi Kata Sandi Baru" />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="level_id" type="select" label="Jenjang" required>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected((string) old('level_id', $student->level_id) === (string) $level->id)>
                                {{ $level->code }} - {{ $level->name }}
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="status" type="select" label="Status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $student->status->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="grade_label" label="Kelas Sekolah" :value="$student->grade_label" />
                </div>
                <div class="col-12 col-md-3">
                    <x-form-field name="school_name" label="Asal Sekolah" :value="$student->school_name" />
                </div>
                <div class="col-12 col-md-3">
                    <x-form-field name="joined_at" type="date" label="Tanggal Bergabung" :value="$student->joined_at?->format('Y-m-d')" />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="guardian_id" type="select" label="Orang Tua / Wali">
                        <option value="">Tidak Ada</option>
                        @foreach ($guardians as $guardian)
                            <option value="{{ $guardian->id }}" @selected((string) old('guardian_id', $primaryGuardian?->id) === (string) $guardian->id)>
                                {{ $guardian->user->name }} ({{ $guardian->user->email }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="relationship" type="select" label="Hubungan">
                        @foreach ($relationships as $rel)
                            <option value="{{ $rel->value }}" @selected(old('relationship', $primaryGuardian?->pivot?->relationship ?? 'wali') === $rel->value)>
                                {{ $rel->label() }}
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="avatar" type="file" label="Ganti Foto Profil" accept=".jpg,.jpeg,.png,.webp" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Data Siswa</button>
                <a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
