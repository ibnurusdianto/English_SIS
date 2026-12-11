@extends('adminlte::page')

@section('title', 'Ubah Course')

@section('content_header')
    <x-page-header
        :title="'Ubah Course: ' . $course->title"
        :breadcrumbs="[['label' => 'Course', 'url' => route('learning.courses.index')], ['label' => $course->title, 'url' => route('learning.courses.show', $course)], ['label' => 'Ubah']]"
        :backUrl="route('learning.courses.show', $course)"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Course" theme="primary" outline>
        <form method="POST" action="{{ route('learning.courses.update', $course) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-8">
                    <x-form-field name="title" label="Judul Course" :value="$course->title" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="sort_order" type="number" label="Urutan" :value="$course->sort_order" min="1" required />
                </div>
                <div class="col-12">
                    <x-form-field name="description" type="textarea" label="Deskripsi" :value="$course->description" rows="3" />
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published" @checked(old('is_published', $course->is_published))>
                        <label class="form-check-label" for="is_published">Publikasikan ke Siswa</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Course</button>
                <a href="{{ route('learning.courses.show', $course) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
