@extends('adminlte::page')

@section('title', 'Dashboard Orang Tua')

@section('content_header')
    <x-page-header
        title="Dashboard Orang Tua / Wali"
        subtitle="Pantau kehadiran, nilai, dan pengingat belajar anak"
    />
@endsection

@section('content')
    <x-flash-messages />

    @feature('library_due_reminders')
        @if (($dueReminders ?? collect())->isNotEmpty())
            <x-adminlte-alert theme="warning" title="Pengingat Buku Perpustakaan Anak">
                <ul class="mb-0 ps-3">
                    @foreach ($dueReminders as $notif)
                        <li class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span>{{ $notif->data['message'] ?? 'Pengingat pengembalian buku perpustakaan anak.' }}</span>
                            <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-dark btn-sm">Tandai Dibaca</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </x-adminlte-alert>
        @endif
    @endfeature

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box
                :title="(string) $children->count()"
                text="Anak Terdaftar"
                icon="bi bi-person-hearts"
                theme="primary"
                :url="route('orangtua.children.index')"
                urlText="Lihat detail anak"
            />
        </div>
    </div>

    <div class="row g-3">
        @forelse ($children as $child)
            <div class="col-12 col-lg-6">
                <x-adminlte-card :title="$child->user->name . ' (' . $child->student_code . ')'" theme="success" outline>
                    <p class="mb-2 d-flex align-items-center flex-wrap gap-2">
                        <span><strong>Jenjang:</strong> {{ $child->level->code }} ({{ $child->grade_label ?? '-' }})</span>
                        <x-status-badge :color="$child->status->badgeClass()" :label="$child->status->label()" />
                    </p>
                    <p class="mb-2"><strong>Kelas Aktif:</strong></p>
                    <ul class="mb-3">
                        @forelse ($child->enrollments as $enrollment)
                            <li>{{ $enrollment->classroom->name }} (Tutor: {{ $enrollment->classroom->tutor?->user?->name ?? '-' }})</li>
                        @empty
                            <li class="text-muted">Belum terdaftar di kelas aktif.</li>
                        @endforelse
                    </ul>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('orangtua.children.show', $child) }}" class="btn btn-sm btn-outline-primary">
                            Lihat Ringkasan Anak
                        </a>
                        <a href="{{ route('orangtua.children.rekap', $child) }}" class="btn btn-sm btn-outline-success">
                            Jadwal, Absensi &amp; Nilai
                        </a>
                    </div>
                </x-adminlte-card>
            </div>
        @empty
            <div class="col-12">
                <x-adminlte-card title="Informasi Akun" theme="warning" outline>
                    <x-empty-state
                        icon="bi-person-exclamation"
                        title="Belum Ada Anak Tertaut"
                        message="Akun Anda belum ditautkan ke data siswa. Silakan hubungi admin bimbel."
                    />
                </x-adminlte-card>
            </div>
        @endforelse
    </div>
@endsection
