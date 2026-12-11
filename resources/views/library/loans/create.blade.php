@extends('adminlte::page')

@section('title', 'Catat Peminjaman Buku')

@section('content_header')
    <x-page-header
        title="Catat Peminjaman Buku"
        subtitle="Peminjaman cepat 2 langkah menggunakan scanner kode atau pilihan langsung"
        :breadcrumbs="[['label' => 'Sirkulasi Pinjam', 'url' => route('library.loans.index')], ['label' => 'Catat Peminjaman']]"
        :backUrl="route('library.loans.index')"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-alert theme="info" title="Ketentuan Peminjaman">
        Maksimal pinjaman aktif: <strong>{{ config('library.max_active_loans_per_member') }} buku</strong> |
        Batas durasi peminjaman: <strong>{{ $defaultDurationDays }} hari</strong> |
        Maksimal perpanjangan: <strong>{{ config('library.max_renewals') }}x</strong>.
    </x-adminlte-alert>

    <x-adminlte-card title="Peminjaman Cepat (Scan / Input Kode)" theme="primary" outline>
        <form method="POST" action="{{ route('library.loans.store') }}" id="quickLoanForm">
            @csrf
            <div class="row g-3 mb-3 p-3 bg-body-tertiary rounded border">
                <div class="col-12 col-md-6">
                    <label for="scanMemberCode" class="form-label fw-semibold">Langkah 1: Scan / Ketik Kode Anggota</label>
                    <input type="text" id="scanMemberCode" name="member_code" value="{{ old('member_code', $prefillMemberCode ?? '') }}"
                        class="form-control" placeholder="Contoh: LIB-2026-0001 (Enter untuk lanjut)" autofocus>
                    <small id="memberLookupInfo" class="text-muted d-block mt-1">Ketik kode anggota atau pilih langsung di daftar.</small>
                </div>
                <div class="col-12 col-md-6">
                    <label for="scanBookCode" class="form-label fw-semibold">Langkah 2: Scan / Ketik Kode Buku</label>
                    <input type="text" id="scanBookCode" name="book_code" value="{{ old('book_code', $prefillBookCode ?? '') }}"
                        class="form-control" placeholder="Contoh: BK-001">
                    <small id="bookLookupInfo" class="text-muted d-block mt-1">Ketik kode buku atau gunakan scanner barcode/QR.</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form-field name="member_id" id="memberSelect" type="select" label="Anggota Peminjam" required>
                        <option value="">Pilih Anggota Aktif</option>
                        @foreach ($members as $member)
                            @php($fineSum = (int) ($member->unpaid_fines_sum_amount ?? 0))
                            <option value="{{ $member->id }}" data-code="{{ $member->member_code }}"
                                @selected((string) old('member_id') === (string) $member->id)>
                                [{{ $member->member_code }}] {{ $member->user->name }} (Aktif: {{ $member->active_loans_count }}/{{ $member->maxLoansLimit() }}{{ $fineSum > 0 ? ', Denda: Rp ' . number_format($fineSum, 0, ',', '.') : '' }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-12 col-md-6">
                    <x-form-field name="book_id" id="bookSelect" type="select" label="Buku yang Dipinjam" required>
                        <option value="">Pilih Buku Tersedia</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}" data-code="{{ $book->code }}"
                                @selected((string) old('book_id') === (string) $book->id)>
                                [{{ $book->code }}] {{ $book->title }} (Tersedia: {{ $book->available_stock }})
                            </option>
                        @endforeach
                    </x-form-field>
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="borrowed_at" type="date" label="Tanggal Pinjam" :value="now('Asia/Jakarta')->toDateString()" required />
                </div>
                <div class="col-6 col-md-4">
                    <x-form-field name="due_date" type="date" :label="'Jatuh Tempo (Maks ' . $defaultDurationDays . ' hari)'" :value="now('Asia/Jakarta')->addDays($defaultDurationDays)->toDateString()" />
                </div>
                <div class="col-12 col-md-4">
                    <x-form-field name="notes" label="Catatan" help="Opsional" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i> Simpan Peminjaman
                </button>
                <a href="{{ route('library.loans.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </x-adminlte-card>
@endsection

@push('js')
<script>
(function () {
    const memberInput = document.getElementById('scanMemberCode');
    const memberSelect = document.getElementById('memberSelect');
    const memberInfo = document.getElementById('memberLookupInfo');
    const bookInput = document.getElementById('scanBookCode');
    const bookSelect = document.getElementById('bookSelect');
    const bookInfo = document.getElementById('bookLookupInfo');

    function matchByCode(inputEl, selectEl, infoEl) {
        const val = inputEl.value.trim().toLowerCase();
        if (!val || !selectEl) return false;
        for (const opt of selectEl.options) {
            if ((opt.dataset.code || '').toLowerCase() === val) {
                selectEl.value = opt.value;
                infoEl.textContent = 'Cocok: ' + opt.textContent.trim();
                infoEl.className = 'text-success d-block mt-1 fw-semibold';
                return true;
            }
        }
        infoEl.textContent = 'Kode belum ditemukan di daftar tersedia.';
        infoEl.className = 'text-danger d-block mt-1';
        return false;
    }

    memberInput?.addEventListener('change', () => {
        if (matchByCode(memberInput, memberSelect, memberInfo)) bookInput?.focus();
    });
    memberInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (matchByCode(memberInput, memberSelect, memberInfo)) bookInput?.focus();
        }
    });

    bookInput?.addEventListener('change', () => matchByCode(bookInput, bookSelect, bookInfo));
    bookInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            matchByCode(bookInput, bookSelect, bookInfo);
        }
    });
})();
</script>
@endpush
