<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\StoreQuestionRequest;
use App\Models\Course;
use App\Models\QuestionBank;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class QuestionBankController extends Controller
{
    public function store(StoreQuestionRequest $request, Course $course): RedirectResponse
    {

        $user = $request->user();
        $data = $request->validated();

        $audioFile = $request->file('audio');
        $audioPath = $audioFile?->store('learning/question-audio', 'local');

        $options = isset($data['options'])
            ? array_filter($data['options'], fn ($val): bool => $val !== null && trim((string) $val) !== '')
            : null;

        QuestionBank::query()->create([
            'course_id' => $course->id,
            'question_type' => $data['question_type'],
            'skill' => $data['skill'],
            'difficulty' => $data['difficulty'],
            'question_text' => $data['question_text'],
            'options' => $options !== [] ? $options : null,
            'correct_answer' => $data['correct_answer'],
            'audio_path' => $audioPath,
            'audio_name' => $audioFile?->getClientOriginalName(),
            'points' => $data['points'],
            'explanation' => $data['explanation'] ?? null,
            'created_by' => $user->id,
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan ke bank soal.');
    }

    public function destroy(QuestionBank $question): RedirectResponse
    {
        Gate::authorize('manage', $question->course);

        if ($question->audio_path !== null) {
            Storage::disk('local')->delete($question->audio_path);
        }

        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus.');
    }
}
