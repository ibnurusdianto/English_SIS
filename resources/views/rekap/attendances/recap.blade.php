@extends('adminlte::page')

@section('title', 'Rekap Absensi')

@section('content_header')
    <x-page-header
        title="Rekap Absensi Otomatis"
        subtitle="Pantau persentase kehadiran per kelas, siswa, dan rentang tanggal"
        :breadcrumbs="[['label' => 'Rekap'], ['label' => 'Rekap Absensi']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('rekap.attendances.excel', request()->query())"
                :pdfUrl="route('rekap.attendances.pdf', request()->query())"
            />
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Filter Rekap Absensi" theme="primary" outline>
        <form method="GET" action="{{ route('rekap.attendances.recap') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-6 col-md-2">
                <label for="rec_level" class="form-label form-label-sm">Jenjang</label>
                <select id="rec_level" name="level_id" class="form-select form-select-sm">
                    <option value="">Semua Jenjang</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" @selected((string) ($filters['level_id'] ?? '') === (string) $level->id)>{{ $level->code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="rec_class" class="form-label form-label-sm">Kelas</label>
                <select id="rec_class" name="class_id" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $classroom->id)>{{ $classroom->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label for="rec_student" class="form-label form-label-sm">Siswa</label>
                <select id="rec_student" name="student_id" class="form-select form-select-sm">
                    <option value="">Semua Siswa</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected((string) ($filters['student_id'] ?? '') === (string) $student->id)>
                            {{ $student->student_code }} - {{ $student->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="rec_start" class="form-label form-label-sm">Dari Tanggal</label>
                <input type="date" id="rec_start" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2">
                <label for="rec_end" class="form-label form-label-sm">Sampai Tanggal</label>
                <input type="date" id="rec_end" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end mt-2">
                <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
                <a href="{{ route('rekap.attendances.recap') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-md-table-cell">Kode</th>
                    <th scope="col">Siswa</th>
                    <th scope="col" class="d-none d-sm-table-cell">Jenjang</th>
                    <th scope="col">Kelas</th>
                    <th scope="col" class="text-center d-none d-lg-table-cell">Pertemuan</th>
                    <th scope="col" class="text-center">Hadir</th>
                    <th scope="col" class="text-center d-none d-sm-table-cell">Izin</th>
                    <th scope="col" class="text-center d-none d-sm-table-cell">Sakit</th>
                    <th scope="col" class="text-center">Alpa</th>
                    <th scope="col" class="text-center">Kehadiran</th>
                </tr>
            </x-slot:head>
            @forelse ($rows as $row)
                <tr>
                    <td class="d-none d-md-table-cell"><code>{{ $row['student']->student_code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $row['student']->user->name }}</div>
                        <small class="text-muted d-md-none"><code>{{ $row['student']->student_code }}</code></small>
                    </td>
                    <td class="d-none d-sm-table-cell">{{ $row['student']->level->code }}</td>
                    <td>{{ $row['classroom']->name }}</td>
                    <td class="text-center d-none d-lg-table-cell">{{ $row['total'] }}</td>
                    <td class="text-center"><span class="badge text-bg-success">{{ $row['hadir'] }}</span></td>
                    <td class="text-center d-none d-sm-table-cell"><span class="badge text-bg-info">{{ $row['izin'] }}</span></td>
                    <td class="text-center d-none d-sm-table-cell"><span class="badge text-bg-warning">{{ $row['sakit'] }}</span></td>
                    <td class="text-center"><span class="badge text-bg-danger">{{ $row['alpa'] }}</span></td>
                    <td class="text-center fw-bold">{{ number_format($row['percentage'], 1) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10"><x-empty-state icon="bi-calendar-check" title="Belum ada data rekap absensi" message="Belum ada catatan absensi yang cocok dengan filter." /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
