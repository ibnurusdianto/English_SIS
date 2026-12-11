@extends('adminlte::page')

@section('title', 'Ubah Kelas')

@section('content_header')
    <x-page-header
        title="Ubah Kelas"
        :breadcrumbs="[['label' => 'Kelas', 'url' => route('admin.classes.index')], ['label' => $classroom->name, 'url' => route('admin.classes.show', $classroom)], ['label' => 'Ubah']]"
        :backUrl="route('admin.classes.show', $classroom)"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Kelas: {{ $classroom->name }}" theme="primary" outline>
        <form method="POST" action="{{ route('admin.classes.update', $classroom) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="code" label="Kode Kelas" :value="$classroom->code" required />
                </div>
                <div class="col-12 col-md-8">
                    <x-form-field name="name" label="Nama Kelas" :value="$classroom->name" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="level_id" type="select" label="Jenjang" required>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected((string) old('level_id', $classroom->level_id) === (string) $level->id)>
                                {{ $level->code }} - {{ $level->name }}
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="tutor_id" type="select" label="Tutor Pengampu">
                        <option value="">Belum Ditentukan</option>
                        @foreach ($tutors as $tutor)
                            <option value="{{ $tutor->id }}" @selected((string) old('tutor_id', $classroom->tutor_id) === (string) $tutor->id)>
                                {{ $tutor->user->name }} ({{ $tutor->employee_code }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="academic_year" label="Tahun Ajaran" :value="$classroom->academic_year" required />
                </div>
                <div class="col-6">
                    <x-form-field name="capacity" type="number" label="Kapasitas Maksimal" :value="$classroom->capacity" min="1" max="100" required />
                </div>
                <div class="col-6">
                    <x-form-field name="status" type="select" label="Status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $classroom->status->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12">
                    <x-form-field name="description" type="textarea" label="Deskripsi" :value="$classroom->description" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Kelas</button>
                <a href="{{ route('admin.classes.show', $classroom) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
