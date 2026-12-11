@extends('adminlte::page')

@section('title', 'Ubah Anggota Perpustakaan')

@section('content_header')
    <x-page-header
        :title="'Ubah Anggota: ' . $member->user->name"
        :breadcrumbs="[['label' => 'Anggota', 'url' => route('library.members.index')], [$member->user->name, 'url' => route('library.members.show', $member)], ['label' => 'Ubah']]"
        :backUrl="route('library.members.show', $member)"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Keanggotaan" theme="primary" outline>
        <form method="POST" action="{{ route('library.members.update', $member) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="member_code" label="Nomor Anggota" :value="$member->member_code" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="joined_at" type="date" label="Tanggal Bergabung" :value="$member->joined_at->format('Y-m-d')" required />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="max_loans_override" type="number" label="Batas Pinjam" :value="$member->max_loans_override" min="1" max="20" />
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $member->is_active))>
                        <label class="form-check-label" for="is_active">Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Anggota</button>
                <a href="{{ route('library.members.show', $member) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
