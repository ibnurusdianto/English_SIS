@extends('adminlte::page')

@section('title', 'Data Siswa')

@section('content_header')
    <x-page-header
        title="Data Siswa"
        subtitle="Kelola profil siswa jenjang SD, SMP, dan SMA"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Siswa']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('admin.reports.students.excel', request()->query())"
                :pdfUrl="route('admin.reports.students.pdf', request()->query())"
            />
            @feature('student_excel_import')
                <a href="{{ route('admin.imports.index') }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i> Import Excel
                </a>
            @endfeature
            <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Daftarkan Siswa
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Siswa Bimbel" theme="primary" outline>
        <form method="GET" action="{{ route('admin.students.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="stu_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="stu_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode, nama, email, sekolah...">
            </div>
            <div class="col-6 col-md-3">
                <label for="stu_level" class="form-label form-label-sm">Jenjang</label>
                <select id="stu_level" name="level_id" class="form-select form-select-sm">
                    <option value="">Semua Jenjang</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" @selected((string) ($filters['level_id'] ?? '') === (string) $level->id)>
                            {{ $level->code }} - {{ $level->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="stu_status" class="form-label form-label-sm">Status</label>
                <select id="stu_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Nama Siswa</th>
                    <th scope="col">Jenjang</th>
                    <th scope="col" class="d-none d-lg-table-cell">Orang Tua / Wali</th>
                    <th scope="col" class="d-none d-md-table-cell">Kelas</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($students as $student)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $student->student_code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $student->user->name }}</div>
                        <small class="text-muted text-break">{{ $student->user->email }}</small>
                        <div class="small text-muted d-sm-none"><code>{{ $student->student_code }}</code></div>
                    </td>
                    <td>
                        <span class="badge text-bg-light border">{{ $student->level->code }}</span>
                        <small class="d-block text-muted">{{ $student->grade_label ?? '-' }}</small>
                    </td>
                    <td class="d-none d-lg-table-cell">
                        @forelse ($student->guardians as $guardian)
                            <span class="badge text-bg-secondary">{{ $guardian->user->name }}</span>
                        @empty
                            <span class="text-muted small">Belum ditautkan</span>
                        @endforelse
                    </td>
                    <td class="d-none d-md-table-cell">{{ $student->enrollments_count }}</td>
                    <td><x-status-badge :color="$student->status->badgeClass()" :label="$student->status->label()" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <x-confirm-delete :action="route('admin.students.destroy', $student)" confirm="Hapus siswa ini beserta akun loginnya?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state icon="bi-mortarboard" title="Belum ada data siswa" :actionUrl="route('admin.students.create')" actionLabel="Daftarkan Siswa" />
                    </td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $students->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
