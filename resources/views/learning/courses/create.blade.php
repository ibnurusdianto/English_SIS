@extends('adminlte::page')

@section('title', 'Tambah Course')

@section('content_header')
    <x-page-header
        title="Tambah Course Pembelajaran"
        :breadcrumbs="[['label' => 'Course', 'url' => route('learning.courses.index')], ['label' => 'Tambah']]"
        :backUrl="route('learning.courses.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Course Baru" theme="primary" outline>
        <form method="POST" action="{{ route('learning.courses.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="class_id" type="select" label="Kelas" required>
                        <option value="">Pilih Kelas</option>
                        @foreach ($classes as $classroom)
                            <option value="{{ $classroom->id }}" @selected((string) old('class_id') === (string) $classroom->id)>
                                [{{ $classroom->level->code }}] {{ $classroom->name }}
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="title" label="Judul Course" required />
                </div>
                <div class="col-12 col-md-2">
                    <x-form-field name="sort_order" type="number" label="Urutan" value="1" min="1" required />
                </div>
                <div class="col-12">
                    <x-form-field name="description" type="textarea" label="Deskripsi" rows="3" />
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published" @checked(old('is_published', true))>
                        <label class="form-check-label" for="is_published">Publikasikan ke Siswa</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan &amp; Kelola Modul</button>
                <a href="{{ route('learning.courses.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
