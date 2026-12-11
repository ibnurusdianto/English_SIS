@extends('adminlte::page')

@section('title', 'Pengumuman')

@section('content_header')
    <x-page-header
        title="Papan Pengumuman Terorganisir"
        subtitle="Informasi terbaru sesuai jenjang dan kelas, disematkan di atas serta terlacak status bacanya"
        :breadcrumbs="[['label' => 'Pengumuman']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        @if ($canManage)
            <div class="col-12 col-lg-4">
                <x-adminlte-card title="Buat Pengumuman Baru" theme="success" outline>
                    <form method="POST" action="{{ route('announcements.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="ann_title" class="form-label">Judul Pengumuman <span class="text-danger">*</span></label>
                            <input type="text" id="ann_title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="ann_scope" class="form-label">Target Sasaran <span class="text-danger">*</span></label>
                            <select id="ann_scope" name="target_scope" class="form-select" onchange="toggleAnnouncementScope(this.value)">
                                @foreach ($scopes as $scope)
                                    <option value="{{ $scope->value }}" @selected(old('target_scope', 'all') === $scope->value)>{{ $scope->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3" id="scope_level_wrap" style="display: none;">
                            <label for="ann_level" class="form-label">Pilih Jenjang</label>
                            <select id="ann_level" name="level_id" class="form-select">
                                <option value="">-- Pilih Jenjang --</option>
                                @foreach ($levels as $lvl)
                                    <option value="{{ $lvl->id }}" @selected((int) old('level_id') === $lvl->id)>{{ $lvl->code }} - {{ $lvl->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3" id="scope_class_wrap" style="display: none;">
                            <label for="ann_class" class="form-label">Pilih Kelas</label>
                            <select id="ann_class" name="class_id" class="form-select">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($classes as $cls)
                                    <option value="{{ $cls->id }}" @selected((int) old('class_id') === $cls->id)>{{ $cls->name }} ({{ $cls->level->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ann_body" class="form-label">Isi Pengumuman <span class="text-danger">*</span></label>
                            <textarea id="ann_body" name="body" rows="4" class="form-control @error('body') is-invalid @enderror" required>{{ old('body') }}</textarea>
                            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="ann_pin" name="is_pinned" value="1" @checked(old('is_pinned'))>
                            <label class="form-check-label" for="ann_pin">Sematkan di posisi teratas</label>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Terbitkan Pengumuman</button>
                    </form>
                </x-adminlte-card>
            </div>
        @endif

        <div class="col-12 {{ $canManage ? 'col-lg-8' : '' }}">
            <x-adminlte-card title="Daftar Pengumuman" theme="primary" outline>
                <form method="GET" action="{{ route('announcements.index') }}" class="row g-2 mb-3 align-items-end">
                    <div class="col-12 col-sm-8">
                        <label for="ann_search" class="form-label form-label-sm">Cari Pengumuman</label>
                        <input type="text" id="ann_search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Kata kunci judul atau isi...">
                    </div>
                    <div class="col-12 col-sm-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
                        <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>

                @forelse ($announcements as $item)
                    @php
$isRead = $item->reads->isNotEmpty();
@endphp
                    <div class="card mb-3 {{ $item->is_pinned ? 'border-warning' : '' }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                <div>
                                    @if ($item->is_pinned)
                                        <span class="badge text-bg-warning text-dark me-1"><i class="bi bi-pin-angle-fill me-1" aria-hidden="true"></i>Disematkan</span>
                                    @endif
                                    <span class="badge text-bg-light border me-1">
                                        {{ $item->target_scope->label() }}
                                        @if ($item->level)
                                            : {{ $item->level->code }}
                                        @elseif ($item->classroom)
                                            : {{ $item->classroom->name }}
                                        @endif
                                    </span>
                                    <x-status-badge :color="$isRead ? 'success' : 'secondary'" :label="$isRead ? 'Sudah Dibaca' : 'Belum Dibaca'" />
                                </div>
                                <small class="text-muted">{{ ($item->published_at ?? $item->created_at)?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</small>
                            </div>
                            <h2 class="h5 fw-bold mb-2">{{ $item->title }}</h2>
                            <p class="mb-3">{{ $item->body }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                @if (! $isRead)
                                    <form method="POST" action="{{ route('announcements.read', $item) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check2 me-1" aria-hidden="true"></i> Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                                @if ($canManage)
                                    <form method="POST" action="{{ route('announcements.pin', $item) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning text-dark">
                                            {{ $item->is_pinned ? 'Lepas Semat' : 'Sematkan' }}
                                        </button>
                                    </form>
                                    <x-confirm-delete :action="route('announcements.destroy', $item)" confirm="Hapus pengumuman ini?" />
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="bi-megaphone" title="Belum ada pengumuman" message="Pengumuman terbaru untuk kelas atau jenjang Anda akan muncul di sini." />
                @endforelse

                <div class="mt-3">{{ $announcements->links() }}</div>
            </x-adminlte-card>
        </div>
    </div>
@endsection

@push('js')
<script>
function toggleAnnouncementScope(scope) {
    const levelWrap = document.getElementById('scope_level_wrap');
    const classWrap = document.getElementById('scope_class_wrap');
    if (levelWrap) levelWrap.style.display = scope === 'level' ? 'block' : 'none';
    if (classWrap) classWrap.style.display = scope === 'class' ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', () => {
    const scopeEl = document.getElementById('ann_scope');
    if (scopeEl) toggleAnnouncementScope(scopeEl.value);
});
</script>
@endpush
