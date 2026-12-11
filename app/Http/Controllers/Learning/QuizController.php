<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\StoreQuizRequest;
use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class QuizController extends Controller
{
    public function store(StoreQuizRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($course, $data, $request): void {
            $quiz = Quiz::query()->create([
                'course_id' => $course->id,
                'module_id' => $data['module_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'duration_minutes' => $data['duration_minutes'],
                'max_attempts' => $data['max_attempts'],
                'passing_score' => $data['passing_score'],
                'shuffle_questions' => $request->boolean('shuffle_questions'),
                'is_published' => $request->boolean('is_published', true),
                'available_from' => $data['available_from'] ?? null,
                'available_until' => $data['available_until'] ?? null,
            ]);

            $syncPayload = [];
            foreach (array_values($data['question_ids']) as $index => $questionId) {
                $syncPayload[(int) $questionId] = ['sort_order' => $index + 1];
            }
            $quiz->questions()->sync($syncPayload);
        });

        return back()->with('success', 'Kuis berhasil dibuat.');
    }

    public function show(Quiz $quiz): View
    {
        Gate::authorize('manage', $quiz->course);

        $quiz->load([
            'course',
            'questions',
            'attempts' => fn ($q) => $q->with('student.user')->latest('submitted_at'),
        ]);

        return view('learning.quizzes.show', [
            'quiz' => $quiz,
        ]);
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        Gate::authorize('manage', $quiz->course);

        $quiz->delete();

        return back()->with('success', 'Kuis berhasil dihapus.');
    }
}
