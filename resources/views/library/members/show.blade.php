@extends('adminlte::page')

@section('title', 'Detail Anggota Perpustakaan')

@section('content_header')
    <x-page-header
        :title="'Anggota: ' . $member->user->name"
        :breadcrumbs="[['label' => 'Anggota', 'url' => route('library.members.index')], [$member->user->name]]"
        :backUrl="route('library.members.index')"
    >
        <x-slot:actions>
            @feature('library_member_cards')
                <a href="{{ route('library.members.card', $member) }}" class="btn btn-danger btn-sm" data-no-loading="true">
                    <i class="bi bi-credit-card-2-front me-1" aria-hidden="true"></i> Cetak Kartu PDF
                </a>
            @endfeature
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <x-adminlte-card title="Kartu Info Anggota" theme="primary" outline>
                <table class="table table-sm mb-0">
                    <tr><th scope="row">No. Anggota</th><td><code>{{ $member->member_code }}</code></td></tr>
                    <tr><th scope="row">Nama</th><td>{{ $member->user->name }}</td></tr>
                    <tr><th scope="row">Tipe</th><td>{{ $member->member_type->label() }}</td></tr>
                    <tr><th scope="row">Bergabung</th><td>{{ $member->joined_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td></tr>
                    <tr><th scope="row">Batas Pinjaman</th><td>{{ $member->maxLoansLimit() }} buku</td></tr>
                    <tr><th scope="row">Status</th><td><x-status-badge :color="$member->is_active ? 'success' : 'secondary'" :label="$member->is_active ? 'Aktif' : 'Nonaktif'" /></td></tr>
                    @feature('library_fines')
                        <tr>
                            <th scope="row">Denda Belum Lunas</th>
                            <td class="fw-bold text-{{ $unpaidFinesTotal > 0 ? 'danger' : 'success' }}">
                                Rp {{ number_format($unpaidFinesTotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endfeature
                </table>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-8">
            <x-adminlte-card title="Riwayat Peminjaman Anggota" theme="info" outline class="mb-3">
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                            <th scope="col">Judul Buku</th>
                            <th scope="col">Pinjam</th>
                            <th scope="col" class="d-none d-md-table-cell">Jatuh Tempo</th>
                            <th scope="col" class="d-none d-lg-table-cell">Kembali</th>
                            <th scope="col">Status</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($member->loans as $loan)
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-empty-state title="Belum ada riwayat peminjaman" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>

            @feature('library_fines')
                <x-adminlte-card title="Riwayat Denda Anggota" theme="danger" outline>
                    <x-data-table>
                        <x-slot:head>
                            <tr>
                                <th scope="col">Kode Pinjam</th>
                                <th scope="col">Telat</th>
                                <th scope="col">Nominal</th>
                                <th scope="col">Status</th>
                            </tr>
                        </x-slot:head>
                        @forelse ($member->fines as $fine)
                            <tr>
                                <td><code>{{ $fine->loan?->loan_code ?? '-' }}</code></td>
                                <td>{{ $fine->days_late }} hari</td>
                                <td class="fw-semibold">Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                                <td><x-status-badge :color="$fine->status->badgeColor()" :label="$fine->status->label()" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"><x-empty-state title="Tidak ada riwayat denda" /></td>
                            </tr>
                        @endforelse
                    </x-data-table>
                </x-adminlte-card>
            @endfeature
        </div>
    </div>
@endsection
