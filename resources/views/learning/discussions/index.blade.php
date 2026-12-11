@extends('adminlte::page')

@section('title', 'Forum Diskusi - ' . $course->title)

@section('content_header')
    <x-page-header
        :title="'Forum Diskusi: ' . $course->title"
        :subtitle="$course->classroom->name . ' (' . $course->classroom->level->code . ')'"
        :breadcrumbs="[['label' => 'Pembelajaran'], ['label' => $course->title], ['label' => 'Diskusi']]"
    />
@endsection

@section('content')
    <x-flash-messages />

    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <x-adminlte-card title="Buat Topik Diskusi Baru" theme="success" outline>
                <form method="POST" action="{{ route('learning.discussions.threads.store', $course) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="th_title" class="form-label">Judul Topik <span class="text-danger">*</span></label>
                        <input type="text" id="th_title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="th_body" class="form-label">Pertanyaan / Catatan <span class="text-danger">*</span></label>
                        <textarea id="th_body" name="body" rows="4" class="form-control @error('body') is-invalid @enderror" required>{{ old('body') }}</textarea>
                        @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-success w-100">Kirim Topik</button>
                </form>
            </x-adminlte-card>
        </div>

        <div class="col-12 col-lg-8">
            <x-adminlte-card title="Daftar Topik Diskusi" theme="primary" outline>
                @forelse ($threads as $thread)
                    <div class="border rounded-3 p-3 mb-2 {{ $thread->is_pinned ? 'border-warning bg-warning-subtle' : '' }}">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div>
                                @if ($thread->is_pinned)
                                    <span class="badge text-bg-warning text-dark me-1">Disematkan</span>
                                @endif
                                @if ($thread->is_locked)
                                    <span class="badge text-bg-secondary me-1">Terkunci</span>
                                @endif
                                <a href="{{ route('learning.discussions.show', $thread) }}" class="fw-bold text-decoration-none">{{ $thread->title }}</a>
                            </div>
                            <span class="badge text-bg-light border">{{ $thread->posts_count }} balasan</span>
                        </div>
                        <p class="small text-muted mb-1 mt-1">{{ \Illuminate\Support\Str::limit($thread->body, 140) }}</p>
                        <small class="text-muted">
                            Oleh {{ $thread->author->name }} &bull;
                            {{ ($thread->last_reply_at ?? $thread->created_at)?->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}
                        </small>
                    </div>
                @empty
                    <x-empty-state icon="bi-chat-square-text" title="Belum ada diskusi" message="Mulai topik diskusi atau pertanyaan pertama untuk kelas ini." />
                @endforelse
                <div class="mt-3">{{ $threads->links() }}</div>
            </x-adminlte-card>
        </div>
    </div>
@endsection
