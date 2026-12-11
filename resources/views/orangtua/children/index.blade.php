@extends('adminlte::page')

@section('title', 'Ringkasan Anak')

@section('content_header')
    <x-page-header
        title="Data &amp; Ringkasan Anak"
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('orangtua.dashboard')], ['label' => 'Ringkasan Anak']]"
    />
@endsection

@section('content')
    <x-adminlte-card title="Anak yang Ditautkan" theme="primary" outline>
        <form method="GET" action="{{ route('orangtua.children.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-9">
                <label for="ch_search" class="form-label form-label-sm">Cari Anak</label>
                <input type="text" id="ch_search" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama atau kode siswa...">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                <a href="{{ route('orangtua.children.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col" class="d-none d-sm-table-cell">Kode</th>
                    <th scope="col">Nama Anak</th>
                    <th scope="col">Jenjang</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="d-none d-md-table-cell">Kelas Aktif</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($children as $child)
                <tr>
                    <td class="d-none d-sm-table-cell"><code>{{ $child->student_code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $child->user->name }}</div>
                        <small class="text-muted d-sm-none"><code>{{ $child->student_code }}</code></small>
                    </td>
                    <td>{{ $child->level->code }}</td>
                    <td><x-status-badge :color="$child->status->badgeClass()" :label="$child->status->label()" /></td>
                    <td class="d-none d-md-table-cell">{{ $child->enrollments->count() }}</td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('orangtua.children.show', $child) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('orangtua.children.rekap', $child) }}" class="btn btn-sm btn-outline-success">Rekap</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><x-empty-state icon="bi-person-hearts" title="Tidak ada data anak ditemukan" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $children->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
