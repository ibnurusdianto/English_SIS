@extends('adminlte::page')

@section('title', 'Pengingat Jatuh Tempo')

@section('content_header')
    <x-page-header
        title="Pengingat Jatuh Tempo &amp; Terlambat"
        subtitle="Pantau buku jatuh tempo hari ini/terlambat dan kirim pengingat manual"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Pengingat Jatuh Tempo']]"
    >
        <x-slot:actions>
            <form method="POST" action="{{ route('library.reminders.run') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-bell-fill me-1" aria-hidden="true"></i> Jalankan Pengingat Sekarang
                </button>
            </form>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Jatuh Tempo Hari Ini atau Sudah Terlambat" theme="warning" outline class="mb-4">
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode Pinjam</th>
                    <th scope="col">Anggota</th>
                    <th scope="col">Buku</th>
                    <th scope="col">Jatuh Tempo</th>
                    <th scope="col" class="d-none d-md-table-cell">Pengingat Terakhir</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($loans as $loan)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $loan->loan_code }}</code></td>
                    <td>
                        <div>{{ $loan->member->user->name }}</div>
                        <small class="text-muted">{{ $loan->member->member_code }}</small>
                    </td>
                    <td>{{ $loan->book?->title ?? '-' }}</td>
                    <td>
                        <x-status-badge
                            :color="$loan->due_date->lessThan(now('Asia/Jakarta')->startOfDay()) ? 'danger' : 'warning'"
                            :label="$loan->due_date->timezone('Asia/Jakarta')->translatedFormat('d M Y')"
                        />
                    </td>
                    <td class="d-none d-md-table-cell">{{ $loan->reminder_sent_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') ?? 'Belum pernah' }}</td>
                    <td class="text-end">
                        <div class="table-actions">
                            <form method="POST" action="{{ route('library.reminders.send', $loan) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-send me-1" aria-hidden="true"></i> Kirim Ulang
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><x-empty-state icon="bi-bell-slash" title="Tidak ada pinjaman jatuh tempo" message="Semua pinjaman masih dalam batas waktu pengembalian." /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $loans->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>

    <x-adminlte-card title="Riwayat Pengiriman Pengingat Terakhir" theme="info" outline>
        <x-data-table compact>
            <x-slot:head>
                <tr>
                    <th scope="col">Waktu</th>
                    <th scope="col" class="d-none d-sm-table-cell">Kode Pinjam</th>
                    <th scope="col">Anggota</th>
                    <th scope="col">Tipe</th>
                    <th scope="col" class="d-none d-md-table-cell">Channel</th>
                </tr>
            </x-slot:head>
            @forelse ($logs as $log)
                <tr>
                    <td>{{ $log->sent_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</td>
                    <td class="d-none d-sm-table-cell"><code>{{ $log->loan?->loan_code ?? '-' }}</code></td>
                    <td>{{ $log->member?->user?->name ?? '-' }}</td>
                    <td><x-status-badge :color="$log->reminder_type === 'overdue' ? 'danger' : 'info'" :label="$log->reminder_type" /></td>
                    <td class="d-none d-md-table-cell">{{ $log->channel }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"><x-empty-state title="Belum ada log pengingat" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
