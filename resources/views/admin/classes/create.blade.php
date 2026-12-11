@extends('adminlte::page')

@section('title', 'Tambah Kelas')

@section('content_header')
    <x-page-header
        title="Tambah Kelas"
        :breadcrumbs="[['label' => 'Kelas', 'url' => route('admin.classes.index')], ['label' => 'Tambah']]"
        :backUrl="route('admin.classes.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Kelas Baru" theme="primary" outline>
        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="code" label="Kode Kelas" placeholder="ENG-SD-1A" required />
                </div>
                <div class="col-12 col-md-8">
                    <x-form-field name="name" label="Nama Kelas" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="level_id" type="select" label="Jenjang" required>
                        <option value="">Pilih Jenjang</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected((string) old('level_id') === (string) $level->id)>
                                {{ $level->code }} - {{ $level->name }}
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="tutor_id" type="select" label="Tutor Pengampu">
                        <option value="">Belum Ditentukan</option>
                        @foreach ($tutors as $tutor)
                            <option value="{{ $tutor->id }}" @selected((string) old('tutor_id') === (string) $tutor->id)>
                                {{ $tutor->user->name }} ({{ $tutor->employee_code }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="academic_year" label="Tahun Ajaran" value="2026/2027" required />
                </div>
                <div class="col-6">
                    <x-form-field name="capacity" type="number" label="Kapasitas Maksimal" value="15" min="1" max="100" required />
                </div>
                <div class="col-6">
                    <x-form-field name="status" type="select" label="Status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'active') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12">
                    <x-form-field name="description" type="textarea" label="Deskripsi" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Kelas</button>
                <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
