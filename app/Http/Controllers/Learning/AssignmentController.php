<?php

namespace App\Http\Controllers\Learning;

use App\Contracts\AiSpeakingAssessor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\GradeSubmissionRequest;
use App\Http\Requests\Learning\StoreAssignmentRequest;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Services\AssignmentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function __construct(
        private readonly AssignmentService $assignmentService,
    ) {}

    public function store(StoreAssignmentRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $attachment = $request->file('attachment');
        $attachmentPath = $attachment?->store('learning/assignments', 'local');

        Assignment::query()->create([
            'course_id' => $course->id,
            'module_id' => $data['module_id'] ?? null,
            'title' => $data['title'],
            'instructions' => $data['instructions'] ?? null,
            'skill' => $data['skill'],
            'max_score' => $data['max_score'],
            'due_at' => $data['due_at'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachment?->getClientOriginalName(),
            'is_published' => $request->boolean('is_published', true),
        ]);

        return back()->with('success', 'Tugas berhasil dibuat.');
    }

    public function submissions(Assignment $assignment, AiSpeakingAssessor $aiAssessor): View
    {
        Gate::authorize('manage', $assignment->course);

        $assignment->load([
            'course.classroom',
            'submissions' => fn ($q) => $q->with(['student.user', 'grader'])->latest('submitted_at'),
        ]);

        return view('learning.assignments.submissions', [
            'assignment' => $assignment,
            'aiConfigured' => $aiAssessor->isConfigured(),
        ]);
    }

    public function gradeSubmission(GradeSubmissionRequest $request, Submission $submission): RedirectResponse
    {

        $user = $request->user();
        $data = $request->validated();

        $this->assignmentService->grade(
            $submission,
            (float) $data['score'],
            $data['feedback'] ?? null,
            $user
        );

        return back()->with('success', 'Nilai tugas siswa berhasil disimpan.');
    }

    public function aiAssessSubmission(Submission $submission, AiSpeakingAssessor $aiAssessor): RedirectResponse
    {
        Gate::authorize('manage', $submission->assignment->course);

        $result = $aiAssessor->assess($submission);

        $submission->update([
            'ai_assessment_status' => $result->status,
            'ai_assessment_notes' => $result->summary,
        ]);

        return back()->with($result->available ? 'success' : 'info', $result->summary);
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        Gate::authorize('manage', $assignment->course);

        if ($assignment->attachment_path !== null) {
            Storage::disk('local')->delete($assignment->attachment_path);
        }

        $assignment->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }
}
