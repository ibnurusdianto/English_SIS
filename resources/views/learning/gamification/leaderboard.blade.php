@extends('adminlte::page')

@section('title', 'Leaderboard Kelas (SMP / SMA)')

@section('content_header')
    <x-page-header
        title="Leaderboard Pembelajaran SMP &amp; SMA"
        subtitle="Peringkat poin pembelajaran untuk siswa jenjang SMP dan SMA (tidak ditampilkan bagi jenjang SD)"
        :breadcrumbs="[['label' => 'Gamifikasi', 'url' => route('learning.gamification.index')], ['label' => 'Leaderboard']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Papan Peringkat" theme="warning" outline>
        <form method="GET" action="{{ route('learning.gamification.leaderboard') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-6">
                <label for="lb_level" class="form-label form-label-sm">Filter Jenjang (SMP/SMA)</label>
                <select id="lb_level" name="level_id" class="form-select form-select-sm">
                    <option value="">SMP &amp; SMA</option>
                    @foreach ($levels as $lvl)
                        <option value="{{ $lvl->id }}" @selected($selectedLevelId === $lvl->id)>{{ $lvl->code }} - {{ $lvl->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('learning.gamification.leaderboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" style="width: 80px;">Peringkat</th>
                    <th scope="col">Nama Siswa</th>
                    <th scope="col">Jenjang</th>
                    <th scope="col">Level</th>
                    <th scope="col">Total Poin</th>
                </tr>
            </x-slot:head>
            @forelse ($leaders as $row)
                <tr class="{{ $currentStudentId === $row->student_id ? 'table-primary fw-bold' : '' }}">
                    <td>#{{ $loop->iteration }}</td>
                    <td>{{ $row->student->user->name }}</td>
                    <td><span class="badge text-bg-light border">{{ $row->student->level->code }}</span></td>
                    <td>Level {{ $row->level_number }}</td>
                    <td class="fw-bold">{{ $row->total_points }} pts</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5"><x-empty-state icon="bi-award" title="Belum ada data peringkat tersedia" /></td>
                </tr>
            @endforelse
        </x-data-table>
    </x-adminlte-card>
@endsection
