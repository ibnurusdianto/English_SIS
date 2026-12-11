@extends('adminlte::page')

@section('title', 'Dashboard Tutor')

@section('content_header')
    <x-page-header
        title="Dashboard Tutor"
        subtitle="Ringkasan kelas yang diampu dan jadwal mengajar hari ini"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box
                :title="(string) $totalClasses"
                text="Kelas Diampu"
                icon="bi bi-easel-fill"
                theme="primary"
                :url="route('tutor.classes.index')"
                urlText="Lihat kelas"
            />
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box
                :title="(string) $totalStudents"
                text="Total Siswa Aktif"
                icon="bi bi-people-fill"
                theme="success"
                :url="route('tutor.classes.index')"
                urlText="Lihat daftar"
            />
        </div>
        <div class="col-12 col-md-4">
            <x-adminlte-small-box
                :title="(string) $todaySchedules->count()"
                text="Jadwal Hari Ini"
                icon="bi bi-calendar-event-fill"
                theme="info"
                :url="route('tutor.schedules.index')"
                urlText="Lihat jadwal mingguan"
            />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Kelas yang Diampu" theme="primary" outline>
                <x-data-table :bordered="false">
                    <x-slot:head>
                        <tr>
                            <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                            <th scope="col">Nama Kelas</th>
                            <th scope="col">Jenjang</th>
                            <th scope="col">Siswa</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($classes as $classroom)
                        <tr>
                            <td class="d-none d-sm-table-cell"><code>{{ $classroom->code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $classroom->name }}</div>
                                <small class="text-muted d-sm-none"><code>{{ $classroom->code }}</code></small>
                            </td>
                            <td><span class="badge text-bg-light border">{{ $classroom->level->code }}</span></td>
                            <td>{{ $classroom->active_enrollments_count }} / {{ $classroom->capacity }}</td>
                            <td class="text-end">
                                <div class="table-actions">
                                    <a href="{{ route('tutor.classes.show', $classroom) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <x-empty-state icon="bi-easel" title="Belum ada kelas aktif" message="Admin belum menugaskan kelas aktif untuk Anda." />
                            </td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Jadwal Mengajar Hari Ini" theme="info" outline>
                @forelse ($todaySchedules as $schedule)
                    <div class="border-bottom pb-2 mb-2">
                        <div class="fw-semibold">{{ $schedule->class_name }}</div>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1" aria-hidden="true"></i>
                            {{ substr((string) $schedule->start_time, 0, 5) }} - {{ substr((string) $schedule->end_time, 0, 5) }} WIB
                            @if (!empty($schedule->room))
                                • {{ $schedule->room }}
                            @endif
                        </small>
                    </div>
                @empty
                    <x-empty-state
                        icon="bi-calendar-check"
                        title="Tidak ada kelas hari ini"
                        message="Lihat jadwal lengkap Anda pada halaman Jadwal Mengajar Mingguan."
                        :actionUrl="route('tutor.schedules.index')"
                        actionLabel="Lihat Jadwal Mingguan"
                    />
                @endforelse
            </x-adminlte-card>
        </div>
    </div>
@endsection
