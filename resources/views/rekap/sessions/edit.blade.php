@extends('adminlte::page')

@section('title', 'Ubah Sesi Pertemuan')

@section('content_header')
    <x-page-header
        :title="'Ubah Sesi: ' . $session->classroom->name"
        :breadcrumbs="[['label' => 'Sesi & Absensi', 'url' => route('rekap.sessions.index')], ['label' => 'Ubah']]"
        :backUrl="route('rekap.sessions.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Sesi Pertemuan" theme="primary" outline>
        <form method="POST" action="{{ route('rekap.sessions.update', $session) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form-field name="tutor_id" type="select" label="Tutor">
                        <option value="">Ikuti Tutor Kelas</option>
                        @foreach ($tutors as $tutor)
                            <option value="{{ $tutor->id }}" @selected((string) old('tutor_id', $session->tutor_id) === (string) $tutor->id)>{{ $tutor->user->name }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="meeting_number" type="number" label="Pertemuan Ke-" :value="$session->meeting_number" min="1" />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="session_date" type="date" label="Tanggal" :value="$session->session_date->format('Y-m-d')" required />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="start_time" type="time" label="Mulai" :value="substr($session->start_time, 0, 5)" required />
                </div>
                <div class="col-6 col-md-2">
                    <x-form-field name="end_time" type="time" label="Selesai" :value="substr($session->end_time, 0, 5)" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="delivery_mode" type="select" label="Mode" required>
                        @foreach ($modes as $mode)
                            <option value="{{ $mode->value }}" @selected(old('delivery_mode', $session->delivery_mode->value) === $mode->value)>{{ $mode->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="room" label="Ruang" :value="$session->room" />
                </div>
                @feature('live_virtual_links')
                    <div class="col-12 col-md-8">
                        <x-form-field name="live_meeting_url" type="url" label="Tautan Kelas Virtual (Zoom / Meet)" :value="$session->live_meeting_url" placeholder="https://meet.google.com/..." />
                    </div>
                @endfeature
                <div class="col-6 col-md-4">
                    <x-form-field name="status" type="select" label="Status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $session->status->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12">
                    <x-form-field name="topic" label="Topik" :value="$session->topic" />
                </div>
                <div class="col-12">
                    <x-form-field name="notes" type="textarea" label="Catatan" :value="$session->notes" rows="2" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Sesi</button>
                <a href="{{ route('rekap.sessions.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
