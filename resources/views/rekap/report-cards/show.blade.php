@extends('adminlte::page')

@section('title', 'Detail Rapor ' . $reportCard->student->user->name)

@section('content_header')
    <x-page-header
        :title="'Rapor ' . $reportCard->student->user->name"
        :subtitle="$reportCard->period_label . ' (' . $reportCard->academic_year . ')'"
        :breadcrumbs="[['label' => 'Rapor', 'url' => route('rekap.report-cards.index')], ['label' => 'Detail Rapor']]"
        :backUrl="route('rekap.report-cards.index')"
    >
        <x-slot:actions>
            <a href="{{ route('rekap.report-cards.pdf', $reportCard) }}" class="btn btn-danger btn-sm" data-no-loading="true">
                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Unduh PDF Rapor
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <x-adminlte-card title="Rekapitulasi Capaian" theme="primary" outline class="h-100">
                <dl class="row mb-0">
                    <dt class="col-6">Siswa</dt>
                    <dd class="col-6">{{ $reportCard->student->user->name }}</dd>
                    <dt class="col-6">Jenjang / Kelas</dt>
                    <dd class="col-6">{{ $reportCard->student->level->code }} / {{ $reportCard->classroom?->name ?? 'Lintas Kelas' }}</dd>
                    <dt class="col-6">Tingkat Kehadiran</dt>
                    <dd class="col-6 fw-bold">{{ number_format((float) $reportCard->attendance_rate, 1) }}%</dd>
                    <dt class="col-6">Rata-Rata Nilai Akademik</dt>
                    <dd class="col-6 fw-bold">{{ number_format((float) $reportCard->average_grade, 1) }}</dd>
                    <dt class="col-6">Listening / Speaking</dt>
                    <dd class="col-6">{{ number_format((float) $reportCard->listening_score, 1) }} / {{ number_format((float) $reportCard->speaking_score, 1) }}</dd>
                    <dt class="col-6">Reading / Writing</dt>
                    <dd class="col-6">{{ number_format((float) $reportCard->reading_score, 1) }} / {{ number_format((float) $reportCard->writing_score, 1) }}</dd>
                    <dt class="col-6">Status</dt>
                    <dd class="col-6">
                        <x-status-badge :color="$reportCard->status === 'published' ? 'success' : 'secondary'" :label="$reportCard->status === 'published' ? 'Diterbitkan' : 'Draf'" />
                    </dd>
                </dl>
                @if ($canManage && $reportCard->status !== 'published')
                    <form method="POST" action="{{ route('rekap.report-cards.publish', $reportCard) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">Terbitkan Rapor Sekarang</button>
                    </form>
                @endif
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-7">
            <x-adminlte-card title="Komentar &amp; Catatan Tutor" theme="info" outline class="h-100">
                @if ($canManage)
                    <form method="POST" action="{{ route('rekap.report-cards.update', $reportCard) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-2 mb-3">
                            <div class="col-12 col-sm-6">
                                <x-form-field name="period_label" label="Periode" :value="$reportCard->period_label" required />
                            </div>
                            <div class="col-12 col-sm-6">
                                <x-form-field name="academic_year" label="Tahun Ajaran" :value="$reportCard->academic_year" required />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="upd_comment" class="form-label">Komentar Tutor</label>
                            <textarea id="upd_comment" name="tutor_comment" rows="5" class="form-control">{{ old('tutor_comment', $reportCard->tutor_comment) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan Catatan</button>
                    </form>
                @else
                    <p class="mb-0">{{ $reportCard->tutor_comment ?? 'Belum ada catatan tambahan.' }}</p>
                @endif
            </x-adminlte-card>
        </div>
    </div>
@endsection
