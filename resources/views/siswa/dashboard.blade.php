@extends('adminlte::page')

@section('title', 'Dashboard Siswa')

@php
$isElementary = ($student->level?->code ?? '') === 'SD';
@endphp

@section('content_header')
    <x-page-header
        :title="$isElementary ? 'Halo, ' . $student->user->name : 'Dashboard Siswa'"
        :subtitle="$isElementary ? 'Pilih kegiatan belajarmu hari ini dengan mudah.' : 'Ringkasan kelas, progres belajar, dan pengingat jadwal'"
    />
@endsection

@section('content')
    <x-flash-messages />

    @feature('library_due_reminders')
        @if (($dueReminders ?? collect())->isNotEmpty())
            <x-adminlte-alert theme="warning" title="Pengingat Perpustakaan">
                <ul class="mb-0 ps-3">
                    @foreach ($dueReminders as $notif)
                        <li class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span>{{ $notif->data['message'] ?? 'Anda memiliki pengingat pengembalian buku.' }}</span>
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

    @if ($isElementary)
        <div class="sd-friendly-ui">
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="card sd-hero-card border-primary h-100 shadow-sm">
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <div class="text-primary mb-2"><i class="bi bi-headphones display-4" aria-hidden="true"></i></div>
                            <h2 class="h4 fw-bold">Belajar &amp; Kuis</h2>
                            <p class="text-muted mb-3">Progresmu sudah <strong>{{ $progressPercent }}%</strong>.</p>
                            <a href="{{ route('siswa.learning.index') }}" class="btn btn-primary mt-auto">
                                Mulai Belajar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card sd-hero-card border-success h-100 shadow-sm">
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <div class="text-success mb-2"><i class="bi bi-calendar2-week display-4" aria-hidden="true"></i></div>
                            <h2 class="h4 fw-bold">Jadwal &amp; Nilai</h2>
                            <p class="text-muted mb-3">Kamu ikut <strong>{{ $enrollments->count() }} kelas</strong> aktif.</p>
                            <a href="{{ route('siswa.rekap.index') }}" class="btn btn-success mt-auto">
                                Lihat Jadwal &amp; Nilai
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card sd-hero-card border-warning h-100 shadow-sm">
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <div class="text-warning mb-2"><i class="bi bi-book-half display-4" aria-hidden="true"></i></div>
                            <h2 class="h4 fw-bold">Perpustakaan</h2>
                            <p class="text-muted mb-3">Cari buku cerita Bahasa Inggris pilihanmu.</p>
                            <a href="{{ route('library.catalog') }}" class="btn btn-warning text-dark mt-auto">
                                Cari Buku Cerita
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <x-adminlte-card title="Kelas Belajar Kamu" theme="primary" outline>
                <div class="row g-3">
                    @forelse ($enrollments as $enrollment)
                        <div class="col-12 col-md-6">
                            <div class="border rounded-4 p-3 h-100 d-flex justify-content-between align-items-center gap-2 bg-body-tertiary">
                                <div>
                                    <div class="fs-5 fw-bold">{{ $enrollment->classroom->name }}</div>
                                    <div class="text-muted small">Kakak Tutor: {{ $enrollment->classroom->tutor?->user?->name ?? 'Belum ditentukan' }}</div>
                                </div>
                                <a href="{{ route('siswa.classes.show', $enrollment->classroom) }}" class="btn btn-outline-primary">
                                    Buka
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <x-empty-state icon="bi-emoji-smile" title="Belum ada kelas aktif" message="Minta admin atau orang tua mendaftarkan kelasmu ya." />
                        </div>
                    @endforelse
                </div>
            </x-adminlte-card>
        </div>
    @else
        <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6 col-md-4">
                <x-adminlte-small-box
                    :title="(string) $enrollments->count()"
                    text="Kelas Aktif Diikuti"
                    icon="bi bi-book-fill"
                    theme="primary"
                    :url="route('siswa.classes.index')"
                    urlText="Lihat kelas"
                />
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <x-adminlte-small-box
                    :title="$progressPercent . '%'"
                    text="Progres Pembelajaran"
                    icon="bi bi-graph-up-arrow"
                    theme="success"
                    :url="route('siswa.learning.index')"
                    urlText="Lanjut belajar"
                />
            </div>
            <div class="col-12 col-md-4">
                <x-adminlte-small-box
                    :title="$student->level->code"
                    :text="$student->grade_label ?? $student->level->name"
                    icon="bi bi-award-fill"
                    theme="info"
                />
            </div>
        </div>

        <x-adminlte-card title="Kelas &amp; Jadwal Belajar Saya" theme="primary" outline>
            <x-data-table :bordered="false">
                <x-slot:head>
                    <tr>
                        <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                        <th scope="col">Nama Kelas</th>
                        <th scope="col">Jenjang</th>
                        <th scope="col" class="d-none d-md-table-cell">Tutor</th>
                        <th scope="col" class="d-none d-lg-table-cell">Tahun Ajaran</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </x-slot:head>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td class="d-none d-sm-table-cell"><code>{{ $enrollment->classroom->code }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $enrollment->classroom->name }}</div>
                            <small class="text-muted d-md-none">{{ $enrollment->classroom->tutor?->user?->name ?? 'Belum ditentukan' }}</small>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $enrollment->classroom->level->code }}</span></td>
                        <td class="d-none d-md-table-cell">{{ $enrollment->classroom->tutor?->user?->name ?? 'Belum ditentukan' }}</td>
                        <td class="d-none d-lg-table-cell">{{ $enrollment->classroom->academic_year }}</td>
                        <td class="text-end">
                            <div class="table-actions">
                                <a href="{{ route('siswa.classes.show', $enrollment->classroom) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"><x-empty-state icon="bi-book" title="Belum ada kelas aktif" message="Anda belum terdaftar di kelas aktif mana pun." /></td>
                    </tr>
                @endforelse
            </x-data-table>
        </x-adminlte-card>
    @endif
@endsection
