@extends('adminlte::page')

@section('title', 'Riwayat Pinjaman Saya')

@section('content_header')
    <x-page-header
        title="Riwayat Peminjaman Saya"
        :breadcrumbs="[['label' => 'Katalog', 'url' => route('library.catalog')], ['label' => 'Riwayat Pinjaman']]"
        :backUrl="route('library.catalog')"
        backLabel="Kembali ke Katalog"
    />
@endsection

@section('content')
    @if ($member === null)
        <x-adminlte-card title="Status Keanggotaan" theme="warning" outline>
            <x-empty-state
                icon="bi-person-exclamation"
                title="Belum Terdaftar sebagai Anggota"
                message="Akun Anda belum didaftarkan sebagai anggota perpustakaan. Hubungi admin perpustakaan."
            />
        </x-adminlte-card>
    @else
        @feature('library_fines')
            @if (($unpaidFinesTotal ?? 0) > 0)
                <x-adminlte-alert theme="danger" title="Perhatian Denda Perpustakaan">
                    Anda memiliki total denda belum lunas sebesar <strong>Rp {{ number_format($unpaidFinesTotal, 0, ',', '.') }}</strong>.
                </x-adminlte-alert>
            @endif
        @endfeature

        <x-adminlte-card :title="'Nomor Anggota: ' . $member->member_code" theme="primary" outline>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                        <th scope="col">Judul Buku</th>
                        <th scope="col">Tanggal Pinjam</th>
                        <th scope="col" class="d-none d-md-table-cell">Jatuh Tempo</th>
                        <th scope="col" class="d-none d-lg-table-cell">Tanggal Kembali</th>
                        <th scope="col">Status</th>
                        @feature('library_fines')
                            <th scope="col">Denda</th>
                        @endfeature
                    </tr>
                </x-slot:head>
                @forelse ($loans as $loan)
                    <tr>
                        <td class="d-none d-sm-table-cell"><code>{{ $loan->loan_code }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $loan->book?->title ?? '-' }}</div>
                            <small class="text-muted d-sm-none"><code>{{ $loan->loan_code }}</code></small>
                        </td>
                        <td>{{ $loan->borrowed_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                        <td class="d-none d-md-table-cell">{{ $loan->due_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                        <td class="d-none d-lg-table-cell">{{ $loan->returned_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') ?? '-' }}</td>
                        <td><x-status-badge :color="$loan->status->badgeClass()" :label="$loan->status->label()" /></td>
                        @feature('library_fines')
                            <td>
                                @if ($loan->fine)
                                    <div class="fw-semibold">Rp {{ number_format($loan->fine->amount, 0, ',', '.') }}</div>
                                    <x-status-badge :color="$loan->fine->status->badgeColor()" :label="$loan->fine->status->label()" />
                                @else
                                    -
                                @endif
                            </td>
                        @endfeature
                    </tr>
                @empty
                    <tr>
                        <td colspan="7"><x-empty-state icon="bi-clock-history" title="Belum ada riwayat peminjaman" /></td>
                    </tr>
                @endforelse
                <x-slot:footer>{{ $loans->links() }}</x-slot:footer>
            </x-data-table>
        </x-adminlte-card>
    @endif
@endsection
