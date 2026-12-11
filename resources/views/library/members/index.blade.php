@extends('adminlte::page')

@section('title', 'Anggota Perpustakaan')

@section('content_header')
    <x-page-header
        title="Anggota Perpustakaan"
        subtitle="Kelola keanggotaan siswa dan tutor serta cetak kartu anggota"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Anggota']]"
    >
        <x-slot:actions>
            <x-export-buttons
                :excelUrl="route('library.reports.members.excel', request()->query())"
                :pdfUrl="route('library.reports.members.pdf', request()->query())"
            />
            @feature('student_excel_import')
                <a href="{{ route('admin.imports.index') }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i> Import Excel
                </a>
            @endfeature
            <a href="{{ route('library.members.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Daftarkan Anggota
            </a>
        </x-slot:actions>
    </x-page-header>
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Anggota Perpustakaan" theme="primary" outline>
        <form method="GET" action="{{ route('library.members.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-5">
                <label for="mem_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="mem_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nomor anggota, nama, email...">
            </div>
            <div class="col-6 col-md-3">
                <label for="mem_type" class="form-label form-label-sm">Tipe</label>
                <select id="mem_type" name="member_type" class="form-select form-select-sm">
                    <option value="">Semua Tipe</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(($filters['member_type'] ?? '') === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="mem_active" class="form-label form-label-sm">Status</label>
                <select id="mem_active" name="is_active" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(($filters['is_active'] ?? '') === '1')>Aktif</option>
                    <option value="0" @selected(($filters['is_active'] ?? '') === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('library.members.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        @feature('library_member_cards')
            <form method="POST" action="{{ route('library.members.cards-batch') }}" id="batchCardForm" class="mb-3" data-no-loading="true">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-credit-card-2-front me-1" aria-hidden="true"></i> Cetak Kartu Terpilih (PDF)
                </button>
            </form>
        @endfeature

        <x-data-table>
            <x-slot:head>
                <tr>
                    @feature('library_member_cards')
                        <th scope="col" style="width: 36px;">
                            <input type="checkbox" id="checkAllMembers" class="form-check-input" aria-label="Pilih semua anggota">
                        </th>
                    @endfeature
                    <th scope="col" class="d-none d-sm-table-cell">No. Anggota</th>
                    <th scope="col">Nama</th>
                    <th scope="col" class="d-none d-md-table-cell">Tipe</th>
                    <th scope="col">Pinjaman</th>
                    <th scope="col" class="d-none d-lg-table-cell">Total Riwayat</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($members as $member)
                <tr>
                    @feature('library_member_cards')
                        <td>
                            <input type="checkbox" form="batchCardForm" name="member_ids[]" value="{{ $member->id }}" class="form-check-input member-checkbox" aria-label="Pilih {{ $member->user->name }}">
                        </td>
                    @endfeature
                    <td class="d-none d-sm-table-cell"><code>{{ $member->member_code }}</code></td>
                    <td>
                        <div class="fw-semibold">{{ $member->user->name }}</div>
                        <small class="text-muted text-break">{{ $member->user->email }}</small>
                        <div class="small text-muted d-sm-none"><code>{{ $member->member_code }}</code></div>
                    </td>
                    <td class="d-none d-md-table-cell"><x-status-badge :color="$member->member_type->badgeClass()" :label="$member->member_type->label()" /></td>
                    <td>{{ $member->active_loans_count }} / {{ $member->maxLoansLimit() }}</td>
                    <td class="d-none d-lg-table-cell">{{ $member->loans_count }}</td>
                    <td><x-status-badge :color="$member->is_active ? 'success' : 'secondary'" :label="$member->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            <a href="{{ route('library.members.show', $member) }}" class="btn btn-sm btn-outline-info">Riwayat</a>
                            @feature('library_member_cards')
                                <a href="{{ route('library.members.card', $member) }}" class="btn btn-sm btn-outline-danger" data-no-loading="true">Kartu</a>
                            @endfeature
                            <a href="{{ route('library.members.edit', $member) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <x-confirm-delete :action="route('library.members.destroy', $member)" confirm="Hapus anggota ini?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"><x-empty-state icon="bi-person-vcard" title="Belum ada anggota perpustakaan" :actionUrl="route('library.members.create')" actionLabel="Daftarkan Anggota" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $members->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection

@push('js')
<script>
document.getElementById('checkAllMembers')?.addEventListener('change', function () {
    document.querySelectorAll('.member-checkbox').forEach((cb) => {
        cb.checked = this.checked;
    });
});
</script>
@endpush
