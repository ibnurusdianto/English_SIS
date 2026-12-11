@extends('adminlte::page')

@section('title', 'Pengaturan Fitur')

@section('content_header')
    <x-page-header
        title="Status Feature Flag Aplikasi"
        subtitle="Pantau modul opsional yang aktif pada sistem"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Status Fitur']]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.settings.library') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-sliders me-1" aria-hidden="true"></i> Pengaturan Perpustakaan
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-adminlte-alert theme="info" title="Cara Mengubah Feature Flag">
        Konfigurasi di bawah dibaca secara read-only dari <code>config/features.php</code> dan <code>.env</code>.
        Untuk mengaktifkan atau menonaktifkan fitur, ubah variabel <code>FEATURE_*</code> di file <code>.env</code>
        lalu jalankan perintah <code>php artisan config:clear</code>.
        Semua tabel database tetap dimigrasi meskipun fitur dimatikan; flag hanya mengontrol akses route (HTTP 404), menu sidebar, dan tombol UI.
    </x-adminlte-alert>

    <x-adminlte-card title="Daftar Feature Flag" theme="primary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Nama Fitur / Modul</th>
                    <th scope="col" class="d-none d-md-table-cell">Key Config</th>
                    <th scope="col" class="d-none d-lg-table-cell">Variabel .env</th>
                    <th scope="col">Status</th>
                </tr>
            </x-slot:head>
            @foreach ($features as $key => $enabled)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ str_replace('_', ' ', ucfirst($key)) }}</div>
                        <small class="text-muted d-md-none"><code>FEATURE_{{ strtoupper($key) }}</code></small>
                    </td>
                    <td class="d-none d-md-table-cell"><code>{{ $key }}</code></td>
                    <td class="d-none d-lg-table-cell"><code>FEATURE_{{ strtoupper($key) }}</code></td>
                    <td>
                        <x-status-badge :color="$enabled ? 'success' : 'secondary'" :label="$enabled ? 'Aktif (true)' : 'Nonaktif (false)'" />
                    </td>
                </tr>
            @endforeach
        </x-data-table>
    </x-adminlte-card>
@endsection
