@extends('adminlte::page')

@section('title', 'Ubah Buku')

@section('content_header')
    <x-page-header
        :title="'Ubah Buku: ' . $book->title"
        :breadcrumbs="[['label' => 'Data Buku', 'url' => route('library.books.index')], [$book->title, 'url' => route('library.books.show', $book)], ['label' => 'Ubah']]"
        :backUrl="route('library.books.show', $book)"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Data Buku" theme="primary" outline>
        <form method="POST" action="{{ route('library.books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-3">
                    <x-form-field name="code" label="Kode Buku" :value="$book->code" required />
                </div>
                <div class="col-12 col-md-5">
                    <x-form-field name="title" label="Judul Buku" :value="$book->title" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="author" label="Pengarang" :value="$book->author" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="category" label="Kategori" :value="$book->category" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="isbn" label="ISBN" :value="$book->isbn" />
                </div>
                <div class="col-8 col-md-4">
                    <x-form-field name="publisher" label="Penerbit" :value="$book->publisher" />
                </div>
                <div class="col-4 col-md-2">
                    <x-form-field name="published_year" type="number" label="Tahun" :value="$book->published_year" min="1900" max="2100" />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="reading_level" label="Level Bacaan" :value="$book->reading_level" />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="total_stock" type="number" label="Total Stok" :value="$book->total_stock" min="0" required />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="price" type="number" label="Harga Buku (Rp)" :value="$book->price ?? 50000" min="0" />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="status" type="select" label="Status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $book->status->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="location" label="Lokasi Rak" :value="$book->location" />
                </div>
                <div class="col-12 col-md-2">
                    <x-form-field name="cover" type="file" label="Ganti Sampul" accept=".jpg,.jpeg,.png,.webp" />
                </div>
                <div class="col-12">
                    <x-form-field name="description" type="textarea" label="Deskripsi" :value="$book->description" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Buku</button>
                <a href="{{ route('library.books.show', $book) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
