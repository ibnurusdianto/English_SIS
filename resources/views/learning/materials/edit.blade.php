@extends('adminlte::page')

@section('title', 'Ubah Materi')

@section('content_header')
    <x-page-header
        :title="'Ubah Materi: ' . $material->title"
        :breadcrumbs="[['label' => 'Course', 'url' => route('learning.courses.show', $material->module->course_id)], ['label' => 'Ubah Materi']]"
        :backUrl="route('learning.courses.show', $material->module->course_id)"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Materi" theme="primary" outline>
        <form method="POST" action="{{ route('learning.materials.update', $material) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-5">
                    <x-form-field name="title" label="Judul Materi" :value="$material->title" required />
                </div>
                <div class="col-12 col-md-3">
                    <x-form-field name="type" type="select" label="Tipe" required>
                        @foreach ($materialTypes as $type)
                            <option value="{{ $type->value }}" @selected(old('type', $material->type->value) === $type->value)>{{ $type->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="sort_order" type="number" label="Urutan" :value="$material->sort_order" min="1" />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="duration_minutes" type="number" label="Durasi (Menit)" :value="$material->duration_minutes" min="1" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="external_url" type="url" label="Tautan Eksternal" :value="$material->external_url" />
                </div>
                @feature('rich_media_uploads')
                    <div class="col-12 col-md-6">
                        <x-form-field name="video_url" type="url" label="Tautan Video YouTube (Unlisted)" :value="$material->video_url" placeholder="https://www.youtube.com/watch?v=..." />
                    </div>
                @endfeature
                <div class="col-12 col-md-3">
                    <x-form-field name="attachment" type="file" label="Ganti Lampiran" />
                </div>
                <div class="col-12 col-md-3">
                    <x-form-field name="audio" type="file" label="Ganti Audio Listening" accept=".mp3,.wav,.ogg,.m4a,.aac" />
                </div>
                <div class="col-12">
                    <x-adminlte-editor
                        id="edit-material-content"
                        name="content"
                        label="Konten Teks (Rich Editor)"
                        :value="old('content', $material->content)"
                    />
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published" @checked(old('is_published', $material->is_published))>
                        <label class="form-check-label" for="is_published">Publikasikan Materi</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Materi</button>
                <a href="{{ route('learning.courses.show', $material->module->course_id) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
