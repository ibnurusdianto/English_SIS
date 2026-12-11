@extends('adminlte::page')

@section('title', 'Backup Otomatis')

@section('content_header')
    <x-page-header
        title="Backup Database &amp; File"
        subtitle="Cadangkan database dan lampiran secara berkala"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Backup Otomatis']]"
    >
        <x-slot:actions>
            <form method="POST" action="{{ route('admin.backups.run') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-cloud-arrow-up me-1" aria-hidden="true"></i> Jalankan Backup Sekarang
                </button>
            </form>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-alert theme="info" title="Jadwal Backup Otomatis">
        Backup otomatis dijalankan setiap hari pukul <strong>01:30 WIB</strong> (<code>backup:run</code>) dengan retensi <strong>{{ $retentionDays }} hari</strong> pada pukul <strong>01:00 WIB</strong> (<code>backup:clean</code>).
    </x-adminlte-alert>

    <x-adminlte-card title="Daftar Arsip Backup" theme="primary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Nama File</th>
                    <th scope="col">Ukuran</th>
                    <th scope="col" class="d-none d-md-table-cell">Tanggal Dibuat (WIB)</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($backups as $backup)
                <tr>
                    <td class="text-break">
                        <code>{{ $backup['name'] }}</code>
                        <div class="small text-muted d-md-none">
                            {{ $backup['last_modified']->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }} WIB
                        </div>
                    </td>
                    <td>{{ number_format($backup['size_kb'], 2, ',', '.') }} KB</td>
                    <td class="d-none d-md-table-cell">{{ $backup['last_modified']->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i:s') }}</td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.backups.download', $backup['name']) }}" class="btn btn-sm btn-outline-success" data-no-loading="true">
                                <i class="bi bi-download me-1" aria-hidden="true"></i> Unduh
                            </a>
                            <x-confirm-delete
                                :action="route('admin.backups.destroy', $backup['name'])"
                                confirm="Hapus file arsip backup ini?"
                            />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <x-empty-state
                            icon="bi-cloud-slash"
                            title="Belum ada arsip backup tersimpan"
                            message="Klik tombol Jalankan Backup Sekarang di atas untuk membuat cadangan pertama."
                        />
                    </td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
