@extends('adminlte::page')

@section('title', 'Ubah Jadwal')

@section('content_header')
    <x-page-header
        title="Ubah Jadwal Belajar"
        :breadcrumbs="[['label' => 'Jadwal', 'url' => route('admin.schedules.index')], ['label' => 'Ubah']]"
        :backUrl="route('admin.schedules.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Edit Jadwal: {{ $schedule->classroom->name }}" theme="primary" outline>
        <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="class_id" type="select" label="Kelas" required>
                        @foreach ($classes as $classroom)
                            <option value="{{ $classroom->id }}" @selected((string) old('class_id', $schedule->class_id) === (string) $classroom->id)>
                                [{{ $classroom->level->code }}] {{ $classroom->name }}
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="tutor_id" type="select" label="Tutor Pengajar">
                        <option value="">Ikuti Tutor Kelas</option>
                        @foreach ($tutors as $tutor)
                            <option value="{{ $tutor->id }}" @selected((string) old('tutor_id', $schedule->tutor_id) === (string) $tutor->id)>{{ $tutor->user->name }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="day_of_week" type="select" label="Hari" required>
                        @foreach ($days as $day)
                            <option value="{{ $day->value }}" @selected((string) old('day_of_week', $schedule->day_of_week->value) === (string) $day->value)>{{ $day->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="start_time" type="time" label="Jam Mulai" :value="substr($schedule->start_time, 0, 5)" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="end_time" type="time" label="Jam Selesai" :value="substr($schedule->end_time, 0, 5)" required />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="delivery_mode" type="select" label="Mode Pertemuan" required>
                        @foreach ($modes as $mode)
                            <option value="{{ $mode->value }}" @selected(old('delivery_mode', $schedule->delivery_mode->value) === $mode->value)>{{ $mode->label() }}</option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="room" label="Ruang / Online" :value="$schedule->room" />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="meeting_count" type="number" label="Target Pertemuan" :value="$schedule->meeting_count" min="1" max="100" required />
                </div>
                <div class="col-12 col-md-8">
                    <x-form-field name="notes" label="Catatan" :value="$schedule->notes" />
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $schedule->is_active))>
                        <label class="form-check-label" for="is_active">Jadwal Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Jadwal</button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection
