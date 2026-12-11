@extends('adminlte::page')

@section('title', 'Susun Rapor Periodik')

@section('content_header')
    <x-page-header
        title="Susun Rapor Siswa"
        subtitle="Nilai kehadiran, rata-rata nilai, dan 4 skor skill Bahasa Inggris dihitung otomatis dari rekap aktif"
        :breadcrumbs="[['label' => 'Rapor', 'url' => route('rekap.report-cards.index')], ['label' => 'Buat Rapor']]"
        :backUrl="route('rekap.report-cards.index')"
    />
@endsection

@section('content')
    <x-adminlte-card title="Data Rapor Periodik" theme="primary" outline>
        <form method="POST" action="{{ route('rekap.report-cards.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="rc_student" class="form-label">Siswa <span class="text-danger">*</span></label>
                    <select id="rc_student" name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->id }}" @selected((int) old('student_id') === $s->id)>{{ $s->student_code }} - {{ $s->user->name }} ({{ $s->level->code }})</option>
                        @endforeach
                    </select>
                    @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="rc_classroom" class="form-label">Kelas Acuan (Opsional)</label>
                    <select id="rc_classroom" name="classroom_id" class="form-select">
                        <option value="">-- Semua Kelas Siswa --</option>
                        @foreach ($classes as $cls)
                            <option value="{{ $cls->id }}" @selected((int) old('classroom_id') === $cls->id)>{{ $cls->name }} ({{ $cls->level->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="period_label" label="Label Periode" placeholder="Contoh: Tengah Semester Ganjil" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="academic_year" label="Tahun Ajaran" value="2026/2027" required />
                </div>
                <div class="col-12">
                    <label for="rc_comment" class="form-label">Komentar &amp; Evaluasi Tutor</label>
                    <textarea id="rc_comment" name="tutor_comment" rows="4" class="form-control">{{ old('tutor_comment') }}</textarea>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="rc_publish" name="publish" value="1" checked>
                        <label class="form-check-label" for="rc_publish">Langsung terbitkan agar dapat dilihat siswa &amp; orang tua</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Generate Rapor</button>
                <a href="{{ route('rekap.report-cards.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
