@extends('adminlte::page')

@section('title', 'Detail Kelas')

@section('content_header')
    <x-page-header
        :title="'Detail Kelas: ' . $classroom->name"
        :breadcrumbs="[['label' => 'Kelas Saya', 'url' => route('siswa.classes.index')], ['label' => $classroom->name]]"
        :backUrl="route('siswa.classes.index')"
    />
@endsection

@section('content')
    <x-adminlte-card title="Informasi Kelas" theme="primary" outline>
        <table class="table table-sm mb-0">
            <tr><th scope="row">Kode Kelas</th><td><code>{{ $classroom->code }}</code></td></tr>
            <tr><th scope="row">Nama Kelas</th><td>{{ $classroom->name }}</td></tr>
            <tr><th scope="row">Jenjang</th><td>{{ $classroom->level->code }} - {{ $classroom->level->name }}</td></tr>
            <tr><th scope="row">Tutor Pengampu</th><td>{{ $classroom->tutor?->user?->name ?? 'Belum ditentukan' }}</td></tr>
            <tr><th scope="row">Tahun Ajaran</th><td>{{ $classroom->academic_year }}</td></tr>
            <tr><th scope="row">Deskripsi</th><td>{{ $classroom->description ?? '-' }}</td></tr>
        </table>
    </x-adminlte-card>
@endsection
