@extends('adminlte::page')

@section('title', 'Tambah Jadwal')

@section('content_header')
    <x-page-header
        title="Tambah Jadwal Belajar"
        :breadcrumbs="[['label' => 'Jadwal', 'url' => route('admin.schedules.index')], ['label' => 'Tambah']]"
        :backUrl="route('admin.schedules.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Jadwal (Otomatis Cek Bentrok Tutor &amp; Ruang)" theme="primary" outline>
        <form method="POST" action="{{ route('admin.schedules.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="class_id" type="select" label="Kelas" required>
                        <option value="">Pilih Kelas</option>
                        @foreach ($classes as $classroom)
                            <option value="{{ $classroom->id }}" @selected((string) old('class_id') === (string) $classroom->id)>
                                [{{ $classroom->level->code }}] {{ $classroom->name }} (Tutor: {{ $classroom->tutor?->user?->name ?? '-' }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="tutor_id" type="select" label="Tutor Pengajar" help="Kosongkan untuk mengikuti tutor kelas.">
                        <option value="">Ikuti Tutor Kelas</option>
                        @foreach ($tutors as $tutor)
                            <option value="{{ $tutor->id }}" @selected((string) old('tutor_id') === (string) $tutor->id)>{{ $tutor->user->name }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="day_of_week" type="select" label="Hari" required>
                        @foreach ($days as $day)
                            <option value="{{ $day->value }}" @selected((string) old('day_of_week') === (string) $day->value)>{{ $day->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="start_time" type="time" label="Jam Mulai" value="15:00" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="end_time" type="time" label="Jam Selesai" value="16:30" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="delivery_mode" type="select" label="Mode Pertemuan" required>
                        @foreach ($modes as $mode)
                            <option value="{{ $mode->value }}" @selected(old('delivery_mode', 'offline') === $mode->value)>{{ $mode->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="room" label="Ruang / Keterangan Online" placeholder="Ruang A1 / Zoom Room 1" />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="meeting_count" type="number" label="Target Pertemuan" value="12" min="1" max="100" required />
                </div>
                <div class="col-12 col-md-8">
                    <x-form-field name="notes" label="Catatan" help="Opsional" />
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', true))>
                        <label class="form-check-label" for="is_active">Jadwal Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
