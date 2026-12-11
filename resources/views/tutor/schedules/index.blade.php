@extends('adminlte::page')

@section('title', 'Jadwal Mengajar')

@section('content_header')
    <x-page-header
        title="Jadwal Mengajar Mingguan"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('tutor.dashboard')], ['label' => 'Jadwal Mengajar']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Kalender Jadwal Mengajar" theme="info" outline class="mb-3">
        <x-weekly-schedule-calendar :events="$calendarEvents" />
    </x-adminlte-card>

    <x-adminlte-card title="Daftar Jadwal Kelas" theme="primary" outline>
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Hari &amp; Jam</th>
                    <th scope="col">Kelas</th>
                    <th scope="col" class="d-none d-sm-table-cell">Jenjang</th>
                    <th scope="col">Mode / Ruang</th>
                </tr>
            </x-slot:head>
            @forelse ($schedules as $schedule)
                <tr>
                    <td>
                        <strong>{{ $schedule->day_of_week->label() }}</strong>
                        <div class="small text-muted">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</div>
                    </td>
                    <td>{{ $schedule->classroom->name }}</td>
                    <td class="d-none d-sm-table-cell">{{ $schedule->classroom->level->code }}</td>
                    <td>
                        <x-status-badge :color="$schedule->delivery_mode->badgeClass()" :label="$schedule->delivery_mode->label()" />
                        <small class="d-block text-muted">{{ $schedule->room ?? '-' }}</small>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4"><x-empty-state icon="bi-calendar" title="Belum ada jadwal mengajar" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
