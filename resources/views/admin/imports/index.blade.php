@extends('adminlte::page')

@section('title', 'Import Data Excel')

@section('content_header')
    <x-page-header
        title="Import Data dari Excel"
        subtitle="Unggah data siswa atau anggota perpustakaan secara massal dengan validasi per baris"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Import Excel']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Unduh Template Excel" theme="info" outline class="h-100">
                <p class="small text-muted">
                    Gunakan template di bawah ini agar nama kolom sesuai. Baris yang tidak valid akan dilewati dan ditampilkan pada laporan error.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.imports.template', 'students') }}" class="btn btn-outline-success" data-no-loading="true">
                        <i class="bi bi-file-earmark-excel me-1" aria-hidden="true"></i> Unduh Template Import Siswa (.xlsx)
                    </a>
                    <a href="{{ route('admin.imports.template', 'members') }}" class="btn btn-outline-primary" data-no-loading="true">
                        <i class="bi bi-file-earmark-excel me-1" aria-hidden="true"></i> Unduh Template Import Anggota Perpustakaan (.xlsx)
                    </a>
                </div>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Unggah Berkas Excel / CSV" theme="primary" outline class="h-100">
                <form method="POST" action="{{ route('admin.imports.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="import_type" class="form-label">Jenis Data <span class="text-danger">*</span></label>
                        <select id="import_type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="students" @selected(old('type') === 'students')>Data Siswa (+ Akun &amp; Tautan Orang Tua)</option>
                            <option value="members" @selected(old('type') === 'members')>Data Anggota Perpustakaan</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="import_file" class="form-label">File Excel / CSV (maks. 5 MB) <span class="text-danger">*</span></label>
                        <input type="file" id="import_file" name="file" accept=".xlsx,.xls,.csv" class="form-control @error('file') is-invalid @enderror" required>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1" aria-hidden="true"></i> Proses Import
                    </button>
                </form>
            </x-adminlte-card>
        </div>
    </div>

    @if (! empty($importReport))
        <x-adminlte-card title="Hasil Validasi & Import Baris" theme="{{ $importReport['skipped'] > 0 ? 'warning' : 'success' }}" outline class="mt-3">
            <div class="d-flex flex-wrap gap-3 mb-3">
                <span class="badge text-bg-success fs-6">Berhasil diimpor: {{ $importReport['imported'] }}</span>
                <span class="badge text-bg-danger fs-6">Dilewati (error): {{ $importReport['skipped'] }}</span>
            </div>

            @if (! empty($importReport['errors']))
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col" style="width: 110px;">Baris Excel</th>
                            <th scope="col">Pesan Kesalahan</th>
                        </tr>
                    </x-slot:head>
                    @foreach ($importReport['errors'] as $err)
                        <tr>
                            <td><span class="badge text-bg-danger">Baris {{ $err['row'] }}</span></td>
                            <td>
                                <ul class="mb-0 ps-3 small text-danger">
                                    @foreach ($err['messages'] as $msg)
                                        <li>{{ $msg }}</li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>
            @endif
        </x-adminlte-card>
    @endif
@endsection
