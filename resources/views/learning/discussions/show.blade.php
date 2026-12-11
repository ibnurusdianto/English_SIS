@extends('adminlte::page')

@section('title', $thread->title)

@section('content_header')
    <x-page-header
        :title="$thread->title"
        :subtitle="'Course: ' . $thread->course->title . ' | Oleh: ' . $thread->author->name"
        :breadcrumbs="[['label' => 'Diskusi', 'url' => route('learning.discussions.index', $thread->course)], ['label' => 'Detail Topik']]"
        :backUrl="route('learning.discussions.index', $thread->course)"
    />
@endsection

@section('content')
    <x-flash-messages />

    <x-adminlte-card title="Topik Utama" theme="primary" outline class="mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
            <div>
                <strong>{{ $thread->author->name }}</strong>
                <small class="text-muted ms-2">{{ $thread->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</small>
            </div>
            <div class="d-flex flex-wrap gap-1">
                @if ($canModerate)
                    <form method="POST" action="{{ route('learning.discussions.threads.pin', $thread) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-warning text-dark">{{ $thread->is_pinned ? 'Lepas Semat' : 'Sematkan' }}</button>
                    </form>
                    <form method="POST" action="{{ route('learning.discussions.threads.lock', $thread) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">{{ $thread->is_locked ? 'Buka Kunci' : 'Kunci Topik' }}</button>
                    </form>
                @endif
                @if ($canModerate || $thread->user_id === auth()->id())
                    <x-confirm-delete :action="route('learning.discussions.threads.destroy', $thread)" confirm="Hapus topik diskusi ini?" />
                @endif
            </div>
        </div>
        <p class="mb-0">{{ $thread->body }}</p>
    </x-adminlte-card>

    <x-adminlte-card title="Balasan ({{ $thread->posts->count() }})" theme="info" outline class="mb-3">
        @forelse ($thread->posts as $post)
            <div class="border rounded-3 p-3 mb-2 {{ $post->is_answer ? 'border-success bg-success-subtle' : '' }}">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                    <div>
                        <strong>{{ $post->author->name }}</strong>
                        @if ($post->is_answer)
                            <span class="badge text-bg-success ms-1">Jawaban Terbaik</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <small class="text-muted">{{ $post->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i') }}</small>
                        @if ($canModerate && ! $post->is_answer)
                            <form method="POST" action="{{ route('learning.discussions.posts.answer', $post) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-success btn-sm">Tandai Jawaban</button>
                            </form>
                        @endif
                    </div>
                </div>
                <p class="mb-0">{{ $post->body }}</p>
            </div>
        @empty
            <x-empty-state icon="bi-reply" title="Belum ada balasan" />
        @endforelse
    </x-adminlte-card>

    @if (! $thread->is_locked)
        <x-adminlte-card title="Tulis Balasan" theme="success" outline>
            <form method="POST" action="{{ route('learning.discussions.posts.store', $thread) }}">
                @csrf
                <div class="mb-3">
                    <label for="post_body" class="form-label">Isi Balasan <span class="text-danger">*</span></label>
                    <textarea id="post_body" name="body" rows="3" class="form-control @error('body') is-invalid @enderror" required>{{ old('body') }}</textarea>
                    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-success">Kirim Balasan</button>
            </form>
        </x-adminlte-card>
    @else
        <x-adminlte-alert theme="secondary" title="Topik Dikunci">
            Diskusi ini telah dikunci oleh tutor/admin dan tidak menerima balasan baru.
        </x-adminlte-alert>
    @endif
@endsection
