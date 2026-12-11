@extends('adminlte::page')

@section('title', 'Rekap Akademik Anak')

@section('content_header')
    <x-page-header
        :title="'Rekap Jadwal, Absensi & Nilai: ' . $student->user->name"
        :breadcrumbs="[['label' => 'Ringkasan Anak', 'url' => route('orangtua.children.index')], ['label' => $student->user->name, 'url' => route('orangtua.children.show', $student)], ['label' => 'Rekap']]"
        :backUrl="route('orangtua.children.show', $student)"
    />
@endsection

@section('content')
    <x-adminlte-card title="Kalender Jadwal Belajar Anak" theme="info" outline class="mb-3">
        <x-weekly-schedule-calendar :events="$calendarEvents" />
    </x-adminlte-card>

    <x-adminlte-card title="Rekap Kehadiran Anak" theme="success" outline class="mb-3">
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Kelas</th>
                    <th scope="col" class="text-center d-none d-md-table-cell">Total</th>
                    <th scope="col" class="text-center">Hadir</th>
                    <th scope="col" class="text-center d-none d-sm-table-cell">Izin</th>
                    <th scope="col" class="text-center d-none d-sm-table-cell">Sakit</th>
                    <th scope="col" class="text-center">Alpa</th>
                    <th scope="col" class="text-center">Persentase</th>
                </tr>
            </x-slot:head>
            @forelse ($attendanceRecap as $row)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $row['classroom']->name }}</div>
                        <small class="text-muted d-md-none">Total {{ $row['total'] }} pertemuan</small>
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
                    <td colspan="7"><x-empty-state title="Belum ada catatan kehadiran" /></td>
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

    @if (isset($radar))
        <x-adminlte-card title="Profil Skor Skill Bahasa Inggris (Radar)" theme="primary" outline class="mb-3">
            <x-adminlte-chart
                id="orangtua-child-skill-radar"
                type="radar"
                :series="$radar['series']"
                :categories="$radar['labels']"
                :options="['scales' => ['r' => ['min' => 0, 'max' => 100]]]"
                height="280px"
            />
        </x-adminlte-card>
    @endif

    <x-adminlte-card title="Rincian Nilai Anak" theme="secondary" outline>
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

    @feature('guardian_portal_extended')
        @feature('periodic_report_cards')
            <x-adminlte-card title="Rapor Perkembangan Anak" theme="success" outline class="mt-3">
                <x-data-table>
                    <x-slot:head>
                        <tr>
                            <th scope="col">Periode</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Hadir &amp; Rata Nilai</th>
                            <th scope="col" class="text-end">Unduh PDF</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($reportCards as $rc)
                        <tr>
                            <td>{{ $rc->period_label }} ({{ $rc->academic_year }})</td>
                            <td>{{ $rc->classroom?->name ?? 'Lintas Kelas' }}</td>
                            <td>Hadir {{ number_format((float) $rc->attendance_rate, 1) }}% | Rata {{ number_format((float) $rc->average_grade, 1) }}</td>
                            <td class="text-end">
                                <a href="{{ route('rekap.report-cards.pdf', $rc) }}" class="btn btn-sm btn-outline-danger" data-no-loading="true">PDF Rapor</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"><x-empty-state title="Belum ada rapor terbit" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        @endfeature

        @feature('billing_payments')
            <x-adminlte-card title="Tagihan &amp; Kuitansi Pembayaran Anak" theme="primary" outline class="mt-3">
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
                    @forelse ($invoices as $inv)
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
                    @empty
                        <tr>
                            <td colspan="5"><x-empty-state title="Belum ada catatan tagihan" /></td>
                        </tr>
                    @endforelse
                </x-data-table>
            </x-adminlte-card>
        @endfeature
    @endfeature
@endsection
