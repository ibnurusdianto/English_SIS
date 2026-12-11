@extends('adminlte::page')

@section('title', 'Kelas Virtual Live')

@section('content_header')
    <x-page-header
        title="Jadwal &amp; Tautan Kelas Virtual Live"
        subtitle="Akses tautan Zoom atau Google Meet untuk setiap sesi pembelajaran daring"
        :breadcrumbs="[['label' => 'Pembelajaran'], ['label' => 'Kelas Virtual Live']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Sesi Virtual" theme="primary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Tanggal &amp; Jam</th>
                    <th scope="col">Kelas &amp; Tutor</th>
                    <th scope="col">Topik / Ruang</th>
                    <th scope="col">Tautan Meeting</th>
                    @if ($canManage)
                        <th scope="col" class="text-end">Atur Tautan</th>
                    @endif
                </tr>
            </x-slot:head>
            @forelse ($sessions as $ses)
                <tr>
                    <td class="text-nowrap">
                        <div class="fw-semibold">{{ $ses->session_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</div>
                        <small class="text-muted">{{ substr($ses->start_time, 0, 5) }} - {{ substr($ses->end_time, 0, 5) }} WIB</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $ses->classroom->name }}</div>
                        <small class="text-muted">{{ $ses->tutor?->user?->name ?? '-' }}</small>
                    </td>
                    <td>
                        <div>{{ $ses->topic ?? 'Pertemuan ke-' . ($ses->meeting_number ?? '-') }}</div>
                        <small class="text-muted">{{ $ses->room ?? $ses->delivery_mode->label() }}</small>
                    </td>
                    <td>
                        @if ($ses->live_meeting_url)
                            <a href="{{ $ses->live_meeting_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-success">
                                <i class="bi bi-camera-video me-1" aria-hidden="true"></i> Gabung Sesi Live
                            </a>
                        @else
                            <span class="text-muted small">Belum diisi</span>
                        @endif
                    </td>
                    @if ($canManage)
                        <td class="text-end" style="min-width: 240px;">
                            <form method="POST" action="{{ route('learning.live-classes.update-link', $ses) }}" class="d-flex gap-1">
                                @csrf
                                @method('PUT')
                                <label for="live_{{ $ses->id }}" class="visually-hidden">URL Meeting {{ $ses->classroom->name }}</label>
                                <input type="url" id="live_{{ $ses->id }}" name="live_meeting_url" value="{{ $ses->live_meeting_url }}" class="form-control form-control-sm" placeholder="https://meet.google.com/...">
                                <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $canManage ? 5 : 4 }}"><x-empty-state icon="bi-camera-video-off" title="Belum ada jadwal sesi live tersedia" /></td>
                </tr>
            @endforelse
        </x-data-table>
        <div class="mt-3">{{ $sessions->links() }}</div>
    </x-adminlte-card>
@endsection
