@extends('adminlte::page')

@section('title', 'Jadwal, Absensi & Nilai Saya')

@section('content_header')
    <x-page-header
        title="Jadwal, Absensi &amp; Nilai Saya"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('siswa.dashboard')], ['label' => 'Jadwal & Nilai']]"
    />
@endsection

@section('content')
    @feature('live_virtual_links')
        @if (($liveSessions ?? collect())->isNotEmpty())
            <x-adminlte-card title="Tautan Kelas Virtual Live Mendatang" theme="primary" outline class="mb-3">
                <div class="list-group list-group-flush">
                    @foreach ($liveSessions as $ls)
                        <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="fw-semibold">{{ $ls->classroom->name }} &mdash; {{ $ls->topic ?? 'Sesi Pertemuan' }}</div>
                                <small class="text-muted">{{ $ls->session_date->translatedFormat('d M Y') }} ({{ substr($ls->start_time, 0, 5) }} WIB)</small>
                            </div>
                            <a href="{{ $ls->live_meeting_url }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                                <i class="bi bi-camera-video me-1" aria-hidden="true"></i> Gabung Sesi
                            </a>
                        </div>
                    @endforeach
                </div>
            </x-adminlte-card>
        @endif
    @endfeature

    <x-adminlte-card title="Kalender Jadwal Mingguan" theme="info" outline class="mb-3">
        <x-weekly-schedule-calendar :events="$calendarEvents" />
    </x-adminlte-card>

    <x-adminlte-card title="Rekap Kehadiran Saya" theme="success" outline class="mb-3">
        <form method="GET" action="{{ route('siswa.rekap.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-6 col-md-4">
                <label for="sis_rek_start" class="form-label form-label-sm">Dari Tanggal</label>
                <input type="date" id="sis_rek_start" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-4">
                <label for="sis_rek_end" class="form-label form-label-sm">Sampai Tanggal</label>
                <input type="date" id="sis_rek_end" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter Tanggal</button>
                <a href="{{ route('siswa.rekap.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Kelas</th>
                    <th scope="col" class="text-center d-none d-md-table-cell">Total</th>
                    <th scope="col" class="text-center">Hadir</th>
                    <th scope="col" class="text-center d-none d-sm-table-cell">Izin</th>
                    <th scope="col" class="text-center d-none d-sm-table-cell">Sakit</th>
                    <th scope="col" class="text-center">Alpa</th>
                    <th scope="col" class="text-center">Kehadiran</th>
                </tr>
            </x-slot:head>
            @forelse ($attendanceRecap as $row)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $row['classroom']->name }}</div>
                        <small class="text-muted d-md-none">Total {{ $row['total'] }} sesi</small>
                    </td>
                    <td class="text-center d-none d-md-table-cell">{{ $row['total'] }}</td>
                    <td class="text-center">{{ $row['hadir'] }}</td>
                    <td class="text-center d-none d-sm-table-cell">{{ $row['izin'] }}</td>
                    <td class="text-center d-none d-sm-table-cell">{{ $row['sakit'] }}</td>
                    <td class="text-center">{{ $row['alpa'] }}</td>
                    <td class="text-center fw-bold">{{ number_format($row['percentage'], 1) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state title="Belum ada catatan absensi" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box :title="number_format($gradeStats['average'], 1) . '%'" text="Rata-rata Nilai" icon="bi bi-calculator" theme="primary" />
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <x-adminlte-small-box :title="number_format($gradeStats['min'], 1) . '%'" text="Nilai Terendah" icon="bi bi-arrow-down-circle" theme="warning" />
        </div>
        <div class="col-12 col-md-4">
            <x-adminlte-small-box :title="number_format($gradeStats['max'], 1) . '%'" text="Nilai Tertinggi" icon="bi bi-arrow-up-circle" theme="success" />
        </div>
    </div>

    @if ($gradeStats['count'] > 0)
        <x-adminlte-card title="Tren Nilai Saya" theme="primary" outline class="mb-3">
            <x-adminlte-chart
                id="siswa-grade-trend"
                type="line"
                :series="$gradeStats['trendSeries']"
                :categories="$gradeStats['trendLabels']"
                height="240px"
            />
        </x-adminlte-card>
    @endif

    <x-adminlte-card title="Daftar Nilai" theme="secondary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-md-table-cell">Kelas</th>
                    <th scope="col">Komponen</th>
                    <th scope="col" class="d-none d-sm-table-cell">Kategori</th>
                    <th scope="col">Skor</th>
                    <th scope="col">Persentase</th>
                    <th scope="col" class="d-none d-lg-table-cell">Catatan</th>
                </tr>
            </x-slot:head>
            @forelse ($gradeStats['grades'] as $grade)
                @php
$max = (float) $grade->component->max_score;
                    $pct = $max > 0 ? round(((float) $grade->score / $max) * 100, 1) : 0;
@endphp
                <tr>
                    <td class="d-none d-md-table-cell">{{ $grade->component->classroom->name }}</td>
                    <td>
                        <div class="fw-semibold">{{ $grade->component->name }}</div>
                        <small class="text-muted d-md-none">{{ $grade->component->classroom->name }}</small>
                    </td>
                    <td class="d-none d-sm-table-cell">{{ $grade->component->category->label() }}</td>
                    <td>{{ number_format((float) $grade->score, 1) }} / {{ number_format($max, 0) }}</td>
                    <td class="fw-bold">{{ number_format($pct, 1) }}%</td>
                    <td class="d-none d-lg-table-cell">{{ $grade->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><x-empty-state title="Belum ada nilai yang tercatat" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>

    @feature('periodic_report_cards')
        @if (($reportCards ?? collect())->isNotEmpty())
            <x-adminlte-card title="Rapor Perkembangan Periodik" theme="success" outline class="mt-3">
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Periode / Tahun Ajaran</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Kehadiran &amp; Nilai</th>
                            <th scope="col" class="text-end">Unduh PDF</th>
                        </tr>
                    </x-slot:head>
                    @foreach ($reportCards as $rc)
                        <tr>
                            <td>{{ $rc->period_label }} ({{ $rc->academic_year }})</td>
                            <td>{{ $rc->classroom?->name ?? 'Lintas Kelas' }}</td>
                            <td>Hadir {{ number_format((float) $rc->attendance_rate, 1) }}% | Rata {{ number_format((float) $rc->average_grade, 1) }}</td>
                            <td class="text-end">
                                <a href="{{ route('rekap.report-cards.pdf', $rc) }}" class="btn btn-sm btn-outline-danger" data-no-loading="true">PDF Rapor</a>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>
            </x-adminlte-card>
        @endif
    @endfeature

    @feature('billing_payments')
        @if (($invoices ?? collect())->isNotEmpty())
            <x-adminlte-card title="Tagihan &amp; Pembayaran" theme="primary" outline class="mt-3">
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">No. Invoice</th>
                            <th scope="col">Tagihan</th>
                            <th scope="col">Nominal</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Kuitansi</th>
                        </tr>
                    </x-slot:head>
                    @foreach ($invoices as $inv)
                        <tr>
                            <td><code>{{ $inv->invoice_number }}</code></td>
                            <td>{{ $inv->title }}</td>
                            <td>Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                            <td><x-status-badge :color="$inv->status->badgeClass()" :label="$inv->status->label()" /></td>
                            <td class="text-end">
                                @forelse ($inv->payments as $pay)
                                    <a href="{{ route('rekap.billing.receipt', $pay) }}" class="btn btn-sm btn-outline-danger" data-no-loading="true">{{ $pay->receipt_number }}</a>
                                @empty
                                    <span class="text-muted small">-</span>
                                @endforelse
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>
            </x-adminlte-card>
        @endif
    @endfeature
@endsection
