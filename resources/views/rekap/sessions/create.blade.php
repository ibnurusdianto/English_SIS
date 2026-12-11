@extends('adminlte::page')

@section('title', 'Buat Sesi Manual')

@section('content_header')
    <x-page-header
        title="Buat Sesi Pertemuan Manual"
        :breadcrumbs="[['label' => 'Sesi & Absensi', 'url' => route('rekap.sessions.index')], ['label' => 'Buat Sesi']]"
        :backUrl="route('rekap.sessions.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Form Sesi Pertemuan" theme="primary" outline>
        <form method="POST" action="{{ route('rekap.sessions.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="class_id" type="select" label="Kelas" required>
                        <option value="">Pilih Kelas</option>
                        @foreach ($classes as $classroom)
                            <option value="{{ $classroom->id }}" @selected((string) old('class_id') === (string) $classroom->id)>
                                [{{ $classroom->level->code }}] {{ $classroom->name }}
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="tutor_id" type="select" label="Tutor Pengajar" help="Opsional, kosongkan untuk ikut tutor kelas.">
                        <option value="">Ikuti Tutor Kelas</option>
                        @foreach ($tutors as $tutor)
                            <option value="{{ $tutor->id }}" @selected((string) old('tutor_id') === (string) $tutor->id)>{{ $tutor->user->name }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="meeting_number" type="number" label="Pertemuan Ke-" placeholder="Otomatis" min="1" />
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="session_date" type="date" label="Tanggal Sesi" :value="now('Asia/Jakarta')->toDateString()" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="start_time" type="time" label="Jam Mulai" value="15:00" required />
                </div>
                <div class="col-6 col-md-3">
                    <x-form-field name="end_time" type="time" label="Jam Selesai" value="16:30" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="delivery_mode" type="select" label="Mode" required>
                        @foreach ($modes as $mode)
                            <option value="{{ $mode->value }}" @selected(old('delivery_mode', 'offline') === $mode->value)>{{ $mode->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="room" label="Ruang / Online" />
                </div>
                @feature('live_virtual_links')
                    <div class="col-12 col-md-8">
                        <x-form-field name="live_meeting_url" type="url" label="Tautan Kelas Virtual (Zoom / Meet)" placeholder="https://meet.google.com/..." />
                    </div>
                @endfeature
                <div class="col-6 col-md-4">
                    <x-form-field name="status" type="select" label="Status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'scheduled') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12">
                    <x-form-field name="topic" label="Topik Pembelajaran" placeholder="Contoh: Simple Present Tense & Daily Routines" />
                </div>
                <div class="col-12">
                    <x-form-field name="notes" type="textarea" label="Catatan Pertemuan" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan &amp; Isi Absensi</button>
                <a href="{{ route('rekap.sessions.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
