@extends('adminlte::page')

@section('title', 'Ubah Jenjang')

@section('content_header')
    <x-page-header
        title="Ubah Jenjang"
        :breadcrumbs="[['label' => 'Jenjang', 'url' => route('admin.levels.index')], ['label' => 'Ubah']]"
        :backUrl="route('admin.levels.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Jenjang: {{ $level->code }}" theme="primary" outline>
        <form method="POST" action="{{ route('admin.levels.update', $level) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-3">
                    <x-form-field name="code" label="Kode Jenjang" :value="$level->code" required />
                </div>
                <div class="col-12 col-md-5">
                    <x-form-field name="name" label="Nama Jenjang" :value="$level->name" required />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="sort_order" type="number" label="Urutan" :value="$level->sort_order" min="1" required />
                </div>
                <div class="col-6 col-md-2 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $level->is_active))>
                        <label class="form-check-label" for="is_active">Aktif</label>
                    </div>
                </div>
                <div class="col-12">
                    <x-form-field name="description" type="textarea" label="Deskripsi" :value="$level->description" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Jenjang</button>
                <a href="{{ route('admin.levels.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
