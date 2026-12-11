@extends('adminlte::page')

@section('title', 'Daftarkan Anggota Perpustakaan')

@section('content_header')
    <x-page-header
        title="Daftarkan Anggota Perpustakaan"
        :breadcrumbs="[['label' => 'Anggota', 'url' => route('library.members.index')], ['label' => 'Daftarkan']]"
        :backUrl="route('library.members.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Pendaftaran Anggota" theme="primary" outline>
        <form method="POST" action="{{ route('library.members.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="member_type" id="member_type" type="select" label="Tipe Anggota" required>
                        @foreach ($types as $type)
                            <option value="{{ $type->value }}" @selected(old('member_type', 'siswa') === $type->value)>{{ $type->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-8" id="student-select-box">
                    <x-form-field name="student_id" type="select" label="Pilih Siswa">
                        <option value="">Pilih Siswa</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected((string) old('student_id') === (string) $student->id)>
                                [{{ $student->student_code }}] {{ $student->user->name }} ({{ $student->level->code }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-8 d-none" id="tutor-select-box">
                    <x-form-field name="tutor_id" type="select" label="Pilih Tutor">
                        <option value="">Pilih Tutor</option>
                        @foreach ($tutors as $tutor)
                            <option value="{{ $tutor->id }}" @selected((string) old('tutor_id') === (string) $tutor->id)>
                                [{{ $tutor->employee_code }}] {{ $tutor->user->name }}
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="member_code" label="Nomor Anggota" placeholder="Otomatis jika kosong" />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="joined_at" type="date" label="Tanggal Bergabung" :value="now('Asia/Jakarta')->toDateString()" required />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="max_loans_override" type="number" label="Batas Pinjam" min="1" max="20" :placeholder="'Default: ' . config('library.max_active_loans_per_member')" />
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', true))>
                        <label class="form-check-label" for="is_active">Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Anggota</button>
                <a href="{{ route('library.members.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection

@push('js')
<script>
(function () {
        const typeEl = document.getElementById('member_type');
        const studentBox = document.getElementById('student-select-box');
        const tutorBox = document.getElementById('tutor-select-box');

        function toggleType() {
            const isTutor = typeEl.value === 'tutor';
            studentBox.classList.toggle('d-none', isTutor);
            tutorBox.classList.toggle('d-none', !isTutor);
        }

        typeEl?.addEventListener('change', toggleType);
        toggleType();
    })();
</script>
@endpush
