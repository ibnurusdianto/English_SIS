@extends('adminlte::page')

@section('title', 'Rapor Perkembangan Anak')

@section('content_header')
    <x-page-header
        title="Rapor Perkembangan Anak"
        subtitle="Ringkasan capaian kehadiran, nilai akademik, dan skor per skill anak Anda"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('orangtua.dashboard')], ['label' => 'Rapor Anak']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Rapor Terbit Anak" theme="success" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Anak</th>
                    <th scope="col">Periode / Tahun</th>
                    <th scope="col">Hadir &amp; Rata Nilai</th>
                    <th scope="col" class="d-none d-lg-table-cell">Skor 4 Skill</th>
                    <th scope="col" class="text-end">Unduh PDF</th>
                </tr>
            </x-slot:head>
            @forelse ($reportCards as $rc)
                <tr>
                    <td class="fw-semibold">{{ $rc->student->user->name }} ({{ $rc->student->level->code }})</td>
                    <td>{{ $rc->period_label }} ({{ $rc->academic_year }})</td>
                    <td>Hadir {{ number_format((float) $rc->attendance_rate, 1) }}% | Nilai {{ number_format((float) $rc->average_grade, 1) }}</td>
                    <td class="d-none d-lg-table-cell small">
                        L:{{ (int) $rc->listening_score }} | S:{{ (int) $rc->speaking_score }} | R:{{ (int) $rc->reading_score }} | W:{{ (int) $rc->writing_score }}
                    </td>
                    <td class="text-end">
                        <a href="{{ route('rekap.report-cards.pdf', $rc) }}" class="btn btn-sm btn-outline-danger" data-no-loading="true">
                            <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Unduh Rapor
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"><x-empty-state icon="bi-file-earmark-text" title="Belum ada rapor yang diterbitkan" /></td>
                </tr>
            @endforelse
        </x-data-table>
        @if ($reportCards instanceof \Illuminate\Contracts\Pagination\Paginator)
            <div class="mt-3">{{ $reportCards->links() }}</div>
        @endif
    </x-adminlte-card>
@endsection
