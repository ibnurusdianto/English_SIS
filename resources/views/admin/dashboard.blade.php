@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
    <x-page-header
        title="Dashboard Admin"
        subtitle="Ringkasan operasional bimbel Bahasa Inggris"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-adminlte-small-box
                :title="(string) $activeStudentsCount"
                text="Siswa Aktif"
                icon="bi bi-mortarboard-fill"
                theme="primary"
                :url="route('admin.students.index')"
                urlText="Lihat siswa"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-adminlte-small-box
                :title="(string) $activeClassesCount"
                text="Kelas Aktif"
                icon="bi bi-door-open-fill"
                theme="success"
                :url="route('admin.classes.index')"
                urlText="Lihat kelas"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-adminlte-small-box
                :title="number_format($averageAttendanceRate, 1) . '%'"
                text="Rata-rata Kehadiran"
                icon="bi bi-calendar-check-fill"
                theme="warning"
                :url="route('rekap.attendances.recap')"
                urlText="Lihat rekap"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-adminlte-small-box
                :title="'Rp ' . number_format($monthlyPaymentsTotal, 0, ',', '.')"
                text="Pembayaran Bulan Ini"
                icon="bi bi-cash-stack"
                theme="info"
                :url="route('admin.reports.index')"
                urlText="Lihat laporan"
            />
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-6">
            <x-adminlte-card title="Sebaran Siswa Aktif per Jenjang" theme="primary" outline>
                <x-adminlte-chart
                    id="chart-students-level"
                    type="bar"
                    :series="$levelChartSeries"
                    :categories="$levelChartCategories"
                    height="260px"
                />
            </x-adminlte-card>
        </div>
        <div class="col-12 col-lg-6">
            <x-adminlte-card title="Tren Pendaftaran Siswa (6 Bulan Terakhir)" theme="success" outline>
                <x-adminlte-chart
                    id="chart-registration-trend"
                    type="area"
                    :series="$trendSeries"
                    :categories="$trendCategories"
                    height="260px"
                />
            </x-adminlte-card>
        </div>
    </div>

    <x-adminlte-card title="Pendaftaran Siswa Terbaru" theme="secondary" outline>
        <x-data-table :bordered="false">
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Siswa</th>
                    <th scope="col">Jenjang</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="d-none d-md-table-cell">Tanggal Daftar</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($recentStudents as $student)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $student->student_code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $student->user->name }}</div>
                        <small class="text-muted d-sm-none"><code>{{ $student->student_code }}</code></small>
                    </td>
                    <td><span class="badge text-bg-light border">{{ $student->level->code }}</span></td>
                    <td>
                        <x-status-badge :color="$student->status->badgeClass()" :label="$student->status->label()" />
                    </td>
                    <td class="d-none d-md-table-cell">{{ $student->joined_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') ?? '-' }}</td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state
                            icon="bi-mortarboard"
                            title="Belum ada pendaftaran siswa"
                            message="Mulai daftarkan siswa pertama untuk melihat data di sini."
                            :actionUrl="route('admin.students.create')"
                            actionLabel="Daftarkan Siswa"
                        />
                    </td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
