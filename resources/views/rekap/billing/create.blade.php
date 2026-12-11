@extends('adminlte::page')

@section('title', 'Buat Tagihan Baru')

@section('content_header')
    <x-page-header
        title="Buat Invoice Tagihan"
        :breadcrumbs="[['label' => 'Tagihan', 'url' => route('rekap.billing.index')], ['label' => 'Buat Tagihan']]"
        :backUrl="route('rekap.billing.index')"
    />
@endsection

@section('content')
    <x-adminlte-card title="Formulir Tagihan Siswa" theme="primary" outline>
        <form method="POST" action="{{ route('rekap.billing.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="inv_student" class="form-label">Siswa <span class="text-danger">*</span></label>
                    <select id="inv_student" name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->id }}" @selected((int) old('student_id') === $s->id)>{{ $s->student_code }} - {{ $s->user->name }} ({{ $s->level->code }})</option>
                        @endforeach
                    </select>
                    @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="inv_class" class="form-label">Kelas Terkait (Opsional)</label>
                    <select id="inv_class" name="classroom_id" class="form-select">
                        <option value="">-- Umum --</option>
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" @selected((int) old('classroom_id') === $c->id)>{{ $c->name }} ({{ $c->level->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label for="inv_bill_type" class="form-label">Jenis Tagihan <span class="text-danger">*</span></label>
                    <select id="inv_bill_type" name="bill_type" class="form-select" required>
                        @foreach ($billTypes as $bt)
                            <option value="{{ $bt->value }}" @selected(old('bill_type', 'spp') === $bt->value)>{{ $bt->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-5">
                    <x-form-field name="title" label="Judul Tagihan" placeholder="Contoh: SPP Bulan Januari 2027" required />
                </div>
                <div class="col-12 col-md-3">
                    <x-form-field name="billing_period" label="Periode" placeholder="Contoh: Jan 2027" />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="amount" type="number" label="Nominal Tagihan (Rp)" min="1000" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="due_date" type="date" label="Tanggal Jatuh Tempo" :value="now('Asia/Jakarta')->addDays(7)->toDateString()" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="notes" label="Catatan (Opsional)" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Tagihan</button>
                <a href="{{ route('rekap.billing.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
