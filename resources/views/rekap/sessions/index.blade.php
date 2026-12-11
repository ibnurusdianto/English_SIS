@extends('adminlte::page')

@section('title', 'Sesi Pertemuan & Absensi')

@section('content_header')
    <x-page-header
        title="Sesi Pertemuan &amp; Absensi"
        subtitle="Kelola sesi pertemuan dan isi absensi per kelas"
        :breadcrumbs="[['label' => 'Rekap'], ['label' => 'Sesi & Absensi']]"
    >
        <x-slot:actions>
            <a href="{{ route('rekap.sessions.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Buat Sesi Manual
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Buat Sesi Otomatis dari Jadwal" theme="info" outline class="mb-3">
        <form method="POST" action="{{ route('rekap.sessions.generate') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-12 col-md-5">
                <label for="gen_schedule" class="form-label form-label-sm">Pilih Jadwal <span class="text-danger">*</span></label>
                <select id="gen_schedule" name="schedule_id" class="form-select form-select-sm" required>
                    <option value="">Pilih Jadwal Kelas</option>
                    @foreach ($schedules as $schedule)
                        <option value="{{ $schedule->id }}">
                            {{ $schedule->classroom->name }} - {{ $schedule->day_of_week->label() }} ({{ substr($schedule->start_time, 0, 5) }}-{{ substr($schedule->end_time, 0, 5) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="gen_start" class="form-label form-label-sm">Dari Tanggal</label>
                <input type="date" id="gen_start" name="start_date" value="{{ now('Asia/Jakarta')->toDateString() }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-6 col-md-2">
                <label for="gen_end" class="form-label form-label-sm">Sampai Tanggal</label>
                <input type="date" id="gen_end" name="end_date" value="{{ now('Asia/Jakarta')->addDays(28)->toDateString() }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-12 col-md-3">
                <button type="submit" class="btn btn-info btn-sm w-100 text-white">
                    <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i> Buat Sesi Otomatis
                </button>
            </div>
        </form>
    </x-adminlte-card>

    <x-adminlte-card title="Daftar Sesi Pertemuan" theme="primary" outline>
        <form method="GET" action="{{ route('rekap.sessions.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-3">
                <label for="ses_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="ses_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari topik atau kelas...">
            </div>
            <div class="col-6 col-md-3">
                <label for="ses_class" class="form-label form-label-sm">Kelas</label>
                <select id="ses_class" name="class_id" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $classroom->id)>{{ $classroom->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="ses_status" class="form-label form-label-sm">Status</label>
                <select id="ses_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="ses_date" class="form-label form-label-sm">Mulai Tanggal</label>
                <input type="date" id="ses_date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('rekap.sessions.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Tanggal &amp; Jam</th>
                    <th scope="col">Kelas</th>
                    <th scope="col" class="d-none d-lg-table-cell">Pertemuan</th>
                    <th scope="col" class="d-none d-md-table-cell">Topik</th>
                    <th scope="col" class="d-none d-xl-table-cell">Tutor</th>
                    <th scope="col" class="d-none d-md-table-cell">Absensi</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($sessions as $session)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $session->session_date->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</div>
                        <small class="text-muted">{{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $session->classroom->name }}</div>
                        <small class="text-muted">{{ $session->classroom->level->code }} | {{ $session->room ?? '-' }}</small>
                    </td>
                    <td class="d-none d-lg-table-cell">Ke-{{ $session->meeting_number ?? '-' }}</td>
                    <td class="d-none d-md-table-cell">{{ $session->topic ?? '-' }}</td>
                    <td class="d-none d-xl-table-cell">{{ $session->tutor?->user?->name ?? '-' }}</td>
                    <td class="d-none d-md-table-cell"><span class="badge text-bg-light border">{{ $session->attendances_count }} tercatat</span></td>
                    <td><x-status-badge :color="$session->status->badgeClass()" :label="$session->status->label()" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('rekap.sessions.attendance', $session) }}" class="btn btn-sm btn-success">Isi Absensi</a>
                            <a href="{{ route('rekap.sessions.edit', $session) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @role('admin')
                                <x-confirm-delete :action="route('rekap.sessions.destroy', $session)" confirm="Hapus sesi pertemuan ini?" />
                            @endrole
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"><x-empty-state icon="bi-calendar2-x" title="Belum ada sesi pertemuan" :actionUrl="route('rekap.sessions.create')" actionLabel="Buat Sesi Manual" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $sessions->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
