@extends('adminlte::page')

@section('title', 'Rapor Perkembangan Periodik')

@section('content_header')
    <x-page-header
        title="Rapor Perkembangan Siswa"
        subtitle="Kelola rapor periodik kehadiran, rata-rata nilai, skor skill Bahasa Inggris, dan catatan tutor"
        :breadcrumbs="[['label' => 'Rekap'], ['label' => 'Rapor Periodik']]"
    >
        <x-slot:actions>
            <a href="{{ route('rekap.report-cards.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Susun Rapor Baru
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Rapor Periodik" theme="primary" outline>
        <form method="GET" action="{{ route('rekap.report-cards.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="rc_search" class="form-label form-label-sm">Cari Siswa / Periode</label>
                <input type="text" id="rc_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
                <label for="rc_class" class="form-label form-label-sm">Kelas</label>
                <select id="rc_class" name="classroom_id" class="form-select form-select-sm">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $cls)
                        <option value="{{ $cls->id }}" @selected((int) ($filters['classroom_id'] ?? 0) === $cls->id)>{{ $cls->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="rc_status" class="form-label form-label-sm">Status</label>
                <select id="rc_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draf</option>
                    <option value="published" @selected(($filters['status'] ?? '') === 'published')>Diterbitkan</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="{{ route('rekap.report-cards.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Siswa</th>
                    <th scope="col">Periode / Tahun Ajaran</th>
                    <th scope="col" class="d-none d-md-table-cell">Kehadiran &amp; Nilai</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($reportCards as $rc)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $rc->student->user->name }}</div>
                        <small class="text-muted">{{ $rc->student->level->code }} • {{ $rc->classroom?->name ?? 'Lintas Kelas' }}</small>
                    </td>
                    <td>
                        <div>{{ $rc->period_label }}</div>
                        <small class="text-muted">{{ $rc->academic_year }}</small>
                    </td>
                    <td class="d-none d-md-table-cell small">
                        Hadir: <strong>{{ number_format((float) $rc->attendance_rate, 1) }}%</strong> |
                        Rata Nilai: <strong>{{ number_format((float) $rc->average_grade, 1) }}</strong>
                    </td>
                    <td>
                        <x-status-badge
                            :color="$rc->status === 'published' ? 'success' : 'secondary'"
                            :label="$rc->status === 'published' ? 'Diterbitkan' : 'Draf'"
                        />
                    </td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('rekap.report-cards.show', $rc) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                            <a href="{{ route('rekap.report-cards.pdf', $rc) }}" class="btn btn-sm btn-outline-danger" data-no-loading="true">PDF</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"><x-empty-state icon="bi-file-earmark-text" title="Belum ada rapor periodik" :actionUrl="route('rekap.report-cards.create')" actionLabel="Susun Rapor" /></td>
                </tr>
            @endforelse
        </x-data-table>
        <div class="mt-3">{{ $reportCards->links() }}</div>
    </x-adminlte-card>
@endsection
