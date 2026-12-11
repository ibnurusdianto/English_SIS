@extends('adminlte::page')

@section('title', 'Input & Rekap Nilai')

@section('content_header')
    <x-page-header
        title="Komponen &amp; Rekap Nilai"
        subtitle="Kelola komponen penilaian dan pantau statistik capaian siswa"
        :breadcrumbs="[['label' => 'Rekap'], ['label' => 'Nilai']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('rekap.grades.excel', request()->only(['class_id']))"
                :pdfUrl="route('rekap.grades.pdf', request()->only(['class_id']))"
            />
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Tambah Komponen Nilai Baru" theme="success" outline>
                <form method="POST" action="{{ route('rekap.grades.components.store') }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-12">
                            <x-form-field name="class_id" type="select" label="Kelas" required>
                                <option value="">Pilih Kelas</option>
                                @foreach ($classes as $classroom)
                                    <option value="{{ $classroom->id }}">[{{ $classroom->level->code }}] {{ $classroom->name }}</option>
                                @endforeach
                            </x-form-field>
                        </div>
                        <div class="col-12 col-md-7">
                            <x-form-field name="name" label="Nama Komponen" placeholder="Contoh: Tugas 1 / UTS" required />
                        </div>
                        <div class="col-12 col-md-5">
                            <x-form-field name="category" type="select" label="Kategori" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                @endforeach
                            </x-form-field>
                        </div>
                        <div class="col-4">
                            <x-form-field name="max_score" type="number" step="0.01" label="Skor Maks" value="100" min="1" required />
                        </div>
                        <div class="col-4">
                            <x-form-field name="weight" type="number" step="0.01" label="Bobot (%)" value="20" min="0" max="100" required />
                        </div>
                        <div class="col-4">
                            <x-form-field name="sort_order" type="number" label="Urutan" value="1" min="1" required />
                        </div>
                        <div class="col-12">
                            <x-form-field name="assessed_at" type="date" label="Tanggal Penilaian" :value="now('Asia/Jakarta')->toDateString()" help="Opsional" />
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm mt-3 w-100">Simpan Komponen &amp; Input Nilai</button>
                </form>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Statistik &amp; Tren Nilai Per Siswa" theme="info" outline>
                <p class="text-muted small">Pilih siswa untuk melihat rata-rata, nilai minimum, maksimum, dan grafik tren nilai:</p>
                <div class="row g-2">
                    @forelse ($students as $student)
                        <div class="col-12 col-sm-6">
                            <a href="{{ route('rekap.grades.student-stats', $student) }}" class="btn btn-outline-info btn-sm w-100 text-start text-truncate">
                                <code>{{ $student->student_code }}</code> - {{ $student->user->name }}
                            </a>
                        </div>
                    @empty
                        <div class="col-12"><x-empty-state title="Belum ada siswa tersedia" /></div>
                    @endforelse
                </div>
            </x-adminlte-card>
        </div>
    </div>

    <x-adminlte-card title="Daftar Komponen Nilai" theme="primary" outline>
        <form method="GET" action="{{ route('rekap.grades.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="grd_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="grd_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari komponen...">
            </div>
            <div class="col-6 col-md-3">
                <label for="grd_class" class="form-label form-label-sm">Kelas</label>
                <select id="grd_class" name="class_id" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $classroom->id)>{{ $classroom->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="grd_cat" class="form-label form-label-sm">Kategori</label>
                <select id="grd_cat" name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->value }}" @selected(($filters['category'] ?? '') === $category->value)>{{ $category->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('rekap.grades.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Kelas</th>
                    <th scope="col">Komponen</th>
                    <th scope="col" class="d-none d-sm-table-cell">Kategori</th>
                    <th scope="col" class="d-none d-md-table-cell">Skor Maks</th>
                    <th scope="col" class="d-none d-md-table-cell">Bobot</th>
                    <th scope="col" class="d-none d-sm-table-cell">Jumlah Nilai</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($components as $component)
                <tr>
                    <td>{{ $component->classroom->name }}</td>
                    <td>
                        <div class="fw-semibold">{{ $component->name }}</div>
                        <small class="text-muted d-sm-none">{{ $component->category->label() }} ({{ $component->grades_count }} siswa)</small>
                    </td>
                    <td class="d-none d-sm-table-cell"><x-status-badge :color="$component->category->badgeClass()" :label="$component->category->label()" /></td>
                    <td class="d-none d-md-table-cell">{{ number_format((float) $component->max_score, 0) }}</td>
                    <td class="d-none d-md-table-cell">{{ number_format((float) $component->weight, 0) }}%</td>
                    <td class="d-none d-sm-table-cell">{{ $component->grades_count }} siswa</td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('rekap.grades.scores', $component) }}" class="btn btn-sm btn-primary">Input Nilai</a>
                            <x-confirm-delete :action="route('rekap.grades.components.destroy', $component)" confirm="Hapus komponen dan semua nilainya?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state icon="bi-clipboard-data" title="Belum ada komponen nilai" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $components->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
