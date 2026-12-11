@extends('adminlte::page')

@section('title', 'Log Aktivitas Sistem')

@section('content_header')
    <x-page-header
        title="Log Aktivitas Pengguna"
        subtitle="Catatan aktivitas operasional sistem menggunakan Activity Log"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Log Aktivitas']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Riwayat Aktivitas" theme="primary" outline>
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="log_search" class="form-label form-label-sm">Cari Deskripsi</label>
                <input type="text" id="log_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari aktivitas...">
            </div>
            <div class="col-6 col-md-3">
                <label for="log_user" class="form-label form-label-sm">Pengguna</label>
                <select id="log_user" name="causer_id" class="form-select form-select-sm">
                    <option value="">Semua Pengguna</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected((int) ($filters['causer_id'] ?? 0) === $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="log_date" class="form-label form-label-sm">Tanggal</label>
                <input type="date" id="log_date" name="date" value="{{ $filters['date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Waktu (WIB)</th>
                    <th scope="col">Pengguna</th>
                    <th scope="col">Deskripsi Aktivitas</th>
                    <th scope="col" class="d-none d-lg-table-cell">Properti</th>
                </tr>
            </x-slot:head>
            @forelse ($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ $log->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</td>
                    <td>{{ $log->causer?->name ?? 'Sistem' }}</td>
                    <td>{{ $log->description }}</td>
                    <td class="d-none d-lg-table-cell">
                        @if ($log->properties && $log->properties->isNotEmpty())
                            <code class="small text-break">{{ json_encode($log->properties->toArray(), JSON_UNESCAPED_UNICODE) }}</code>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4"><x-empty-state icon="bi-journal-x" title="Belum ada catatan aktivitas" message="Aktivitas sistem akan muncul di sini saat pengguna melakukan transaksi." /></td>
                </tr>
            @endforelse
        </x-data-table>

        <div class="mt-3">{{ $logs->links() }}</div>
    </x-adminlte-card>
@endsection
