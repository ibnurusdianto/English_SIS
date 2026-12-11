<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\StoreDiscussionPostRequest;
use App\Http\Requests\Learning\StoreDiscussionThreadRequest;
use App\Models\Course;
use App\Models\DiscussionPost;
use App\Models\DiscussionThread;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DiscussionController extends Controller
{
    public function index(Course $course): View
    {
        Gate::authorize('view', $course);

        $threads = $course->discussionThreads()
            ->with(['author'])
            ->withCount('posts')
            ->orderByDesc('is_pinned')
            ->orderByDesc('last_reply_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('learning.discussions.index', [
            'course' => $course->load(['classroom.level', 'classroom.tutor.user']),
            'threads' => $threads,
            'canModerate' => auth()->user()?->can('manage', $course) ?? false,
        ]);
    }

    public function storeThread(StoreDiscussionThreadRequest $request, Course $course): RedirectResponse
    {

        $actor = $request->user();
        $validated = $request->validated();

        $thread = DiscussionThread::query()->create([
            'course_id' => $course->id,
            'user_id' => $actor->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'last_reply_at' => now('Asia/Jakarta'),
        ]);

        return redirect()
            ->route('learning.discussions.show', $thread)
            ->with('success', 'Topik diskusi berhasil dibuat.');
    }

    public function show(DiscussionThread $thread): View
    {
        Gate::authorize('view', $thread);

        $thread->load([
            'course.classroom.level',
            'author',
            'posts.author',
        ]);

        return view('learning.discussions.show', [
            'thread' => $thread,
            'canModerate' => auth()->user()?->can('moderate', $thread) ?? false,
        ]);
    }

    public function storePost(StoreDiscussionPostRequest $request, DiscussionThread $thread): RedirectResponse
    {

        $actor = $request->user();

        DiscussionPost::query()->create([
            'thread_id' => $thread->id,
            'user_id' => $actor->id,
            'body' => $request->validated('body'),
        ]);

        $thread->update(['last_reply_at' => now('Asia/Jakarta')]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    public function togglePin(DiscussionThread $thread): RedirectResponse
    {
        Gate::authorize('moderate', $thread);

        $thread->update(['is_pinned' => ! $thread->is_pinned]);

        return back()->with('success', $thread->is_pinned ? 'Topik disematkan.' : 'Semat topik dilepas.');
    }

    public function toggleLock(DiscussionThread $thread): RedirectResponse
    {
        Gate::authorize('moderate', $thread);

        $thread->update(['is_locked' => ! $thread->is_locked]);

        return back()->with('success', $thread->is_locked ? 'Topik dikunci.' : 'Topik dibuka kembali.');
    }

    public function markAnswer(DiscussionPost $post): RedirectResponse
    {
        $post->loadMissing('thread.course');
        Gate::authorize('moderate', $post->thread);

        DiscussionPost::query()
            ->where('thread_id', $post->thread_id)
            ->update(['is_answer' => false]);

        $post->update(['is_answer' => true]);

        return back()->with('success', 'Balasan ditandai sebagai jawaban terbaik.');
    }

    public function destroyThread(Request $request, DiscussionThread $thread): RedirectResponse
    {
        Gate::authorize('delete', $thread);
        $course = $thread->course;
        $thread->delete();

        return redirect()
            ->route('learning.discussions.index', $course)
            ->with('success', 'Topik diskusi berhasil dihapus.');
    }
}
