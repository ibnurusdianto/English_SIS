@extends('adminlte::page')

@section('title', 'Course & Materi Pembelajaran')

@section('content_header')
    <x-page-header
        title="Course &amp; Manajemen Konten"
        subtitle="Kelola modul, materi, bank soal, kuis, dan tugas per kelas"
        :breadcrumbs="[['label' => 'Pembelajaran'], ['label' => 'Course']]"
    >
        <x-slot:actions>
            <a href="{{ route('learning.courses.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Course
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Course" theme="primary" outline>
        <form method="GET" action="{{ route('learning.courses.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="crs_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="crs_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari judul course...">
            </div>
            <div class="col-6 col-md-3">
                <label for="crs_class" class="form-label form-label-sm">Kelas</label>
                <select id="crs_class" name="class_id" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $classroom->id)>
                            [{{ $classroom->level->code }}] {{ $classroom->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="crs_pub" class="form-label form-label-sm">Publikasi</label>
                <select id="crs_pub" name="is_published" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(($filters['is_published'] ?? '') === '1')>Dipublikasikan</option>
                    <option value="0" @selected(($filters['is_published'] ?? '') === '0')>Draft</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('learning.courses.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Judul Course</th>
                    <th scope="col">Kelas &amp; Jenjang</th>
                    <th scope="col" class="d-none d-md-table-cell">Modul</th>
                    <th scope="col" class="d-none d-md-table-cell">Kuis</th>
                    <th scope="col" class="d-none d-lg-table-cell">Tugas</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($courses as $course)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $course->title }}</div>
                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($course->description, 70) }}</small>
                    </td>
                    <td>
                        <div>{{ $course->classroom->name }}</div>
                        <small class="text-muted">{{ $course->classroom->level->code }}</small>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $course->modules_count }}</td>
                    <td class="d-none d-md-table-cell">{{ $course->quizzes_count }}</td>
                    <td class="d-none d-lg-table-cell">{{ $course->assignments_count }}</td>
                    <td>
                        <x-status-badge :color="$course->is_published ? 'success' : 'secondary'" :label="$course->is_published ? 'Publik' : 'Draft'" />
                    </td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('learning.courses.show', $course) }}" class="btn btn-sm btn-primary">Kelola Konten</a>
                            <a href="{{ route('learning.courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                            <x-confirm-delete :action="route('learning.courses.destroy', $course)" confirm="Hapus course beserta semua modul, materi, kuis, dan tugas?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state icon="bi-journal-code" title="Belum ada course" :actionUrl="route('learning.courses.create')" actionLabel="Tambah Course" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $courses->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
