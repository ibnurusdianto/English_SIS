@extends('adminlte::page')

@section('title', 'Laporan Master')

@section('content_header')
    <x-page-header
        title="Laporan Master Data Siswa &amp; Kelas"
        subtitle="Filter dan ekspor data ke Excel atau PDF"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Laporan Master']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Filter Laporan" theme="secondary" outline class="mb-3">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4 col-lg-3">
                <label for="rep_search" class="form-label form-label-sm">Pencarian</label>
                <input type="text" id="rep_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Kata kunci...">
            </div>
            <div class="col-6 col-md-2">
                <label for="rep_level" class="form-label form-label-sm">Jenjang</label>
                <select id="rep_level" name="level_id" class="form-select form-select-sm">
                    <option value="">Semua Jenjang</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" @selected((string) ($filters['level_id'] ?? '') === (string) $level->id)>{{ $level->code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="rep_tutor" class="form-label form-label-sm">Tutor</label>
                <select id="rep_tutor" name="tutor_id" class="form-select form-select-sm">
                    <option value="">Semua Tutor</option>
                    @foreach ($tutors as $tutor)
                        <option value="{{ $tutor->id }}" @selected((string) ($filters['tutor_id'] ?? '') === (string) $tutor->id)>{{ $tutor->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label for="rep_status" class="form-label form-label-sm">Status</label>
                <select id="rep_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($studentStatuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Terapkan</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </x-adminlte-card>

    <div class="row g-3">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 class="card-title h5 mb-0">Laporan Siswa</h2>
                    <x-export-buttons
                        :excelUrl="route('admin.reports.students.excel', request()->query())"
                        :pdfUrl="route('admin.reports.students.pdf', request()->query())"
                    />
                </div>
                <div class="card-body">
                    <x-data-table compact>
                        <x-slot:head>
                            <tr>
                                <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Jenjang</th>
                                <th scope="col" class="d-none d-md-table-cell">Orang Tua / Wali</th>
                                <th scope="col">Status</th>
                            </tr>
                        </x-slot:head>
                        @forelse ($students as $student)
                            <tr>
                                <td class="d-none d-sm-table-cell"><code>{{ $student->student_code }}</code></td>
                                <td>
                                    <div class="fw-semibold">{{ $student->user->name }}</div>
                                    <small class="text-muted d-sm-none"><code>{{ $student->student_code }}</code></small>
                                </td>
                                <td>{{ $student->level->code }}</td>
                                <td class="d-none d-md-table-cell">{{ $student->guardians->map(fn ($g) => $g->user->name)->implode(', ') ?: '-' }}</td>
                                <td><x-status-badge :color="$student->status->badgeClass()" :label="$student->status->label()" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="Tidak ada data siswa" message="Ubah filter untuk menampilkan laporan siswa." /></td></tr>
                        @endforelse
                        <x-slot:footer>{{ $students->links() }}</x-slot:footer>
                    </x-data-table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card card-outline card-success">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 class="card-title h5 mb-0">Laporan Kelas</h2>
                    <x-export-buttons
                        :excelUrl="route('admin.reports.classes.excel', request()->query())"
                        :pdfUrl="route('admin.reports.classes.pdf', request()->query())"
                    />
                </div>
                <div class="card-body">
                    <x-data-table compact>
                        <x-slot:head>
                            <tr>
                                <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                                <th scope="col">Nama Kelas</th>
                                <th scope="col">Jenjang</th>
                                <th scope="col" class="d-none d-md-table-cell">Tutor</th>
                                <th scope="col">Kapasitas</th>
                                <th scope="col">Status</th>
                            </tr>
                        </x-slot:head>
                        @forelse ($classes as $classroom)
                            <tr>
                                <td class="d-none d-sm-table-cell"><code>{{ $classroom->code }}</code></td>
                                <td>
                                    <div class="fw-semibold">{{ $classroom->name }}</div>
                                    <small class="text-muted d-md-none">{{ $classroom->tutor?->user?->name ?? '-' }}</small>
                                </td>
                                <td>{{ $classroom->level->code }}</td>
                                <td class="d-none d-md-table-cell">{{ $classroom->tutor?->user?->name ?? '-' }}</td>
                                <td>{{ $classroom->active_enrollments_count }} / {{ $classroom->capacity }}</td>
                                <td><x-status-badge :color="$classroom->status->badgeClass()" :label="$classroom->status->label()" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-empty-state title="Tidak ada data kelas" message="Ubah filter untuk menampilkan laporan kelas." /></td></tr>
                        @endforelse
                        <x-slot:footer>{{ $classes->links() }}</x-slot:footer>
                    </x-data-table>
                </div>
            </div>
        </div>
    </div>
@endsection
