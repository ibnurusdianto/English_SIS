@extends('adminlte::page')

@section('title', 'Tambah Buku')

@section('content_header')
    <x-page-header
        title="Tambah Buku Perpustakaan"
        :breadcrumbs="[['label' => 'Data Buku', 'url' => route('library.books.index')], ['label' => 'Tambah']]"
        :backUrl="route('library.books.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Buku Baru" theme="primary" outline>
        <form method="POST" action="{{ route('library.books.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-3">
                    <x-form-field name="code" label="Kode Buku" placeholder="BK-001" required />
                </div>
                <div class="col-12 col-md-5">
                    <x-form-field name="title" label="Judul Buku" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="author" label="Pengarang" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="category" label="Kategori" placeholder="Grammar / Storybook / TOEFL" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="isbn" label="ISBN" />
                </div>
                <div class="col-8 col-md-4">
                    <x-form-field name="publisher" label="Penerbit" />
                </div>
                <div class="col-4 col-md-2">
                    <x-form-field name="published_year" type="number" label="Tahun" min="1900" max="2100" />
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="reading_level" label="Level Bacaan" placeholder="SD / SMP / SMA" />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="total_stock" type="number" label="Total Stok" value="1" min="1" required />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="price" type="number" label="Harga Buku (Rp)" value="50000" min="0" />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="location" label="Lokasi Rak" placeholder="Rak A-01" />
                </div>
                <div class="col-12 col-md-3">
                    <x-form-field name="cover" type="file" label="Sampul Buku" accept=".jpg,.jpeg,.png,.webp" help="Opsional" />
                </div>
                <div class="col-12">
                    <x-form-field name="description" type="textarea" label="Deskripsi" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Buku</button>
                <a href="{{ route('library.books.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
