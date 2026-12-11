@extends('adminlte::page')

@section('title', 'Tambah Pendaftaran Kelas')

@section('content_header')
    <x-page-header
        title="Daftarkan Siswa ke Kelas"
        :breadcrumbs="[['label' => 'Pendaftaran Kelas', 'url' => route('admin.enrollments.index')], ['label' => 'Tambah']]"
        :backUrl="route('admin.enrollments.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Pendaftaran Kelas" theme="primary" outline>
        <form method="POST" action="{{ route('admin.enrollments.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="student_id" type="select" label="Siswa" required>
                        <option value="">Pilih Siswa</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected((string) old('student_id') === (string) $student->id)>
                                [{{ $student->student_code }}] {{ $student->user->name }} ({{ $student->level->code }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="class_id" type="select" label="Kelas Tujuan" required>
                        <option value="">Pilih Kelas</option>
                        @foreach ($classes as $classroom)
                            <option value="{{ $classroom->id }}" @selected((string) old('class_id') === (string) $classroom->id)>
                                [{{ $classroom->level->code }}] {{ $classroom->name }} ({{ $classroom->active_enrollments_count }}/{{ $classroom->capacity }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="enrolled_at" type="date" label="Tanggal Masuk" :value="now('Asia/Jakarta')->toDateString()" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="status" type="select" label="Status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'active') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="notes" label="Catatan" help="Opsional" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Pendaftaran</button>
                <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
