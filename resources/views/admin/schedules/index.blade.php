@extends('adminlte::page')

@section('title', 'Jadwal Belajar')

@section('content_header')
    <x-page-header
        title="Jadwal Belajar Mingguan"
        subtitle="Kelola jadwal kelas sekaligus deteksi bentrok ruang &amp; tutor"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Jadwal']]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Jadwal
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Kalender Mingguan" theme="info" outline class="mb-3">
        <x-weekly-schedule-calendar :events="$calendarEvents" />
    </x-adminlte-card>

    <x-adminlte-card title="Daftar Jadwal &amp; Deteksi Bentrok" theme="primary" outline>
        <form method="GET" action="{{ route('admin.schedules.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-3">
                <label for="sch_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="sch_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kelas atau ruang...">
            </div>
            <div class="col-6 col-md-3">
                <label for="sch_class" class="form-label form-label-sm">Kelas</label>
                <select id="sch_class" name="class_id" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $classroom->id)>{{ $classroom->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="sch_tutor" class="form-label form-label-sm">Tutor</label>
                <select id="sch_tutor" name="tutor_id" class="form-select form-select-sm">
                    <option value="">Semua Tutor</option>
                    @foreach ($tutors as $tutor)
                        <option value="{{ $tutor->id }}" @selected((string) ($filters['tutor_id'] ?? '') === (string) $tutor->id)>{{ $tutor->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="sch_day" class="form-label form-label-sm">Hari</label>
                <select id="sch_day" name="day_of_week" class="form-select form-select-sm">
                    <option value="">Semua Hari</option>
                    @foreach ($days as $day)
                        <option value="{{ $day->value }}" @selected((string) ($filters['day_of_week'] ?? '') === (string) $day->value)>{{ $day->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Hari &amp; Jam</th>
                    <th scope="col">Kelas</th>
                    <th scope="col" class="d-none d-md-table-cell">Tutor</th>
                    <th scope="col" class="d-none d-md-table-cell">Mode / Ruang</th>
                    <th scope="col" class="d-none d-lg-table-cell">Pertemuan</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($schedules as $schedule)
                <tr>
                    <td>
                        <strong>{{ $schedule->day_of_week->label() }}</strong>
                        <div class="small text-muted">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $schedule->classroom->name }}</div>
                        <small class="text-muted">{{ $schedule->classroom->level->code }}</small>
                        <div class="small text-muted d-md-none">{{ $schedule->room ?? '-' }}</div>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $schedule->tutor?->user?->name ?? $schedule->classroom->tutor?->user?->name ?? '-' }}</td>
                    <td class="d-none d-md-table-cell">
                        <x-status-badge :color="$schedule->delivery_mode->badgeClass()" :label="$schedule->delivery_mode->label()" />
                        <small class="d-block text-muted">{{ $schedule->room ?? '-' }}</small>
                    </td>
                    <td class="d-none d-lg-table-cell">{{ $schedule->meeting_count }}x</td>
                    <td><x-status-badge :color="$schedule->is_active ? 'success' : 'secondary'" :label="$schedule->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <x-confirm-delete :action="route('admin.schedules.destroy', $schedule)" confirm="Hapus jadwal ini?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state icon="bi-calendar-x" title="Belum ada jadwal belajar" :actionUrl="route('admin.schedules.create')" actionLabel="Tambah Jadwal" />
                    </td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $schedules->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
