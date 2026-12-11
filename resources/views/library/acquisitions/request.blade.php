@extends('adminlte::page')

@section('title', 'Usulan Pengadaan Buku')

@section('content_header')
    <x-page-header
        title="Usulan Pengadaan Buku Baru"
        subtitle="Usulkan buku Bahasa Inggris yang ingin ditambahkan ke perpustakaan"
        :breadcrumbs="[['label' => 'Katalog', 'url' => route('library.catalog')], ['label' => 'Usulan Buku']]"
        :backUrl="route('library.catalog')"
        backLabel="Kembali ke Katalog"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Form Usulan Buku" theme="primary" outline>
                <form method="POST" action="{{ route('library.acquisitions.store') }}">
                    @csrf
                    <div class="mb-2"><x-form-field name="title" label="Judul Buku yang Diusulkan" required /></div>
                    <div class="mb-2"><x-form-field name="author" label="Pengarang" required /></div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><x-form-field name="category" label="Kategori" value="Storybook" required /></div>
                        <div class="col-6">
                            <x-form-field name="reading_level" type="select" label="Jenjang" required>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="Umum">Umum</option>
                            </x-form-field>
                        </div>
                    </div>
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="estimated_price" value="50000">
                    <div class="mb-3">
                        <x-form-field name="reason" type="textarea" label="Alasan Usulan" rows="3" placeholder="Jelaskan mengapa buku ini bermanfaat untuk belajar Bahasa Inggris" />
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Kirim Usulan</button>
                </form>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Riwayat Usulan Saya" theme="info" outline>
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Judul Buku</th>
                            <th scope="col" class="d-none d-sm-table-cell">Jenjang</th>
                            <th scope="col" class="d-none d-md-table-cell">Tanggal</th>
                            <th scope="col">Status</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($myRequests as $req)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $req->title }}</div>
                                <small class="text-muted">{{ $req->author }}</small>
                            </td>
                            <td class="d-none d-sm-table-cell">{{ $req->reading_level }}</td>
                            <td class="d-none d-md-table-cell">{{ $req->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                            <td><x-status-badge :color="$req->status->badgeColor()" :label="$req->status->label()" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"><x-empty-state title="Anda belum mengajukan usulan buku" /></td>
                        </tr>
                    @endforelse
                    <x-slot:footer>{{ $myRequests->links() }}</x-slot:footer>
                </x-data-table>
            </x-adminlte-card>
        </div>
    </div>
@endsection
