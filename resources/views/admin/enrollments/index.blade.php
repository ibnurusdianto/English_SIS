@extends('adminlte::page')

@section('title', 'Pendaftaran Kelas')

@section('content_header')
    <x-page-header
        title="Pendaftaran Kelas"
        subtitle="Kelola keanggotaan siswa pada setiap kelas"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Pendaftaran Kelas']]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Daftarkan Siswa ke Kelas
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Pendaftaran Kelas Siswa" theme="primary" outline>
        <form method="GET" action="{{ route('admin.enrollments.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="enr_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="enr_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama/kode siswa atau kelas...">
            </div>
            <div class="col-6 col-md-3">
                <label for="enr_class" class="form-label form-label-sm">Kelas</label>
                <select id="enr_class" name="class_id" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $classroom->id)>{{ $classroom->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="enr_status" class="form-label form-label-sm">Status</label>
                <select id="enr_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Siswa</th>
                    <th scope="col" class="d-none d-sm-table-cell">Jenjang</th>
                    <th scope="col">Kelas</th>
                    <th scope="col" class="d-none d-md-table-cell">Tanggal Daftar</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($enrollments as $enrollment)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $enrollment->student->user->name }}</div>
                        <small class="text-muted"><code>{{ $enrollment->student->student_code }}</code></small>
                    </td>
                    <td class="d-none d-sm-table-cell"><span class="badge text-bg-light border">{{ $enrollment->student->level->code }}</span></td>
                    <td>{{ $enrollment->classroom->name }}</td>
                    <td class="d-none d-md-table-cell">{{ $enrollment->enrolled_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}" class="d-flex gap-1 align-items-center">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-select form-select-sm" aria-label="Status pendaftaran {{ $enrollment->student->user->name }}">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected($enrollment->status === $status)>{{ $status->label() }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                        </form>
                    </td>
                    <td class="text-end">
                        <div class="table-actions">
                            <x-confirm-delete :action="route('admin.enrollments.destroy', $enrollment)" confirm="Hapus pendaftaran kelas ini?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state icon="bi-journal-check" title="Belum ada pendaftaran kelas" :actionUrl="route('admin.enrollments.create')" actionLabel="Daftarkan Siswa" />
                    </td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $enrollments->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
