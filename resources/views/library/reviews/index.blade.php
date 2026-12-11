@extends('adminlte::page')

@section('title', 'Moderasi Ulasan Buku')

@section('content_header')
    <x-page-header
        title="Moderasi Ulasan &amp; Rating Buku"
        subtitle="Setujui atau tolak ulasan sebelum tampil di katalog publik"
        :breadcrumbs="[['label' => 'Perpustakaan'], ['label' => 'Moderasi Ulasan']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Daftar Ulasan Pembaca" theme="primary" outline>
        <form method="GET" action="{{ route('library.reviews.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-12 col-md-5">
                <label for="rev_search" class="form-label form-label-sm">Cari</label>
                <input type="text" id="rev_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari buku, pengulas, atau isi ulasan...">
            </div>
            <div class="col-6 col-md-3">
                <label for="rev_status" class="form-label form-label-sm">Status</label>
                <select id="rev_status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('library.reviews.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th scope="col">Buku</th>
                    <th scope="col" class="d-none d-md-table-cell">Pengulas</th>
                    <th scope="col">Rating</th>
                    <th scope="col" class="d-none d-lg-table-cell">Komentar</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($reviews as $review)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $review->book?->title ?? '-' }}</div>
                        <small class="text-muted"><code>{{ $review->book?->code }}</code></small>
                        <div class="small text-muted d-md-none">Oleh: {{ $review->user?->name ?? '-' }}</div>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $review->user?->name ?? '-' }}</td>
                    <td class="text-warning-emphasis fw-bold">{{ $review->rating }} / 5</td>
                    <td class="d-none d-lg-table-cell">{{ $review->comment ?? '-' }}</td>
                    <td><x-status-badge :color="$review->status->badgeColor()" :label="$review->status->label()" /></td>
                    <td class="text-end">
                        <div class="table-actions">
                            @if ($review->status !== \App\Enums\ReviewStatus::Approved)
                                <form method="POST" action="{{ route('library.reviews.approve', $review) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                </form>
                            @endif
                            @if ($review->status !== \App\Enums\ReviewStatus::Rejected)
                                <form method="POST" action="{{ route('library.reviews.reject', $review) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Tolak</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6"><x-empty-state icon="bi-star" title="Belum ada ulasan buku" /></td>
                </tr>
            @endforelse
            <x-slot:footer>{{ $reviews->links() }}</x-slot:footer>
        </x-data-table>
    </x-adminlte-card>
@endsection
