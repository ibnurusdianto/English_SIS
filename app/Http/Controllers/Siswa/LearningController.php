<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\StoreSubmissionRequest;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\AssignmentService;
use App\Services\GamificationService;
use App\Services\LearningContentService;
use App\Services\QuizService;
use App\Services\SkillScoreService;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LearningController extends Controller
{
    public function __construct(
        private readonly LearningContentService $contentService,
        private readonly QuizService $quizService,
        private readonly AssignmentService $assignmentService,
        private readonly SkillScoreService $skillScoreService,
        private readonly GamificationService $gamificationService,
    ) {}

    public function index(Request $request): View
    {
        $student = $request->user()?->student;
        abort_if($student === null, 403, 'Profil siswa belum tersedia.');

        $classIds = $student->enrollments()
            ->where('status', EnrollmentStatus::Active->value)
            ->pluck('class_id');

        $courses = Course::query()
            ->with(['classroom.level', 'classroom.tutor.user'])
            ->whereIn('class_id', $classIds)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (Course $course) use ($student): array {
                return [
                    'course' => $course,
                    'progress' => $this->contentService->courseProgressForStudent($course, $student),
                ];
            });

        $radar = $this->skillScoreService->radarDataForStudent($student);

        return view('siswa.learning.index', [
            'student' => $student->load(['user', 'level']),
            'courses' => $courses,
            'radar' => $radar,
        ]);
    }

    public function showCourse(Request $request, Course $course): View
    {
        Gate::authorize('view', $course);

        $student = $request->user()?->student;
        abort_if($student === null, 403);

        $course->load([
            'classroom.level',
            'modules' => fn ($q) => $q->where('is_published', true)->with([
                'materials' => fn ($mq) => $mq->where('is_published', true)->orderBy('sort_order'),
            ]),
            'quizzes' => fn ($q) => $q->where('is_published', true)->withCount('questions')->with([
                'attempts' => fn ($aq) => $aq->where('student_id', $student->id)->latest('attempt_number'),
            ]),
            'assignments' => fn ($q) => $q->where('is_published', true)->with([
                'submissions' => fn ($sq) => $sq->where('student_id', $student->id),
            ]),
        ]);

        $progress = $this->contentService->courseProgressForStudent($course, $student);
        $radar = $this->skillScoreService->radarDataForStudent($student, $course->id);

        return view('siswa.learning.course', [
            'course' => $course,
            'student' => $student,
            'progress' => $progress,
            'radar' => $radar,
        ]);
    }

    public function completeMaterial(Request $request, Material $material): RedirectResponse
    {
        Gate::authorize('view', $material->module->course);

        $student = $request->user()?->student;
        abort_if($student === null, 403);

        $timeSpentSeconds = max(0, min(7200, $request->integer('time_spent_seconds', 0)));
        $this->contentService->markCompleted($material, $student, $timeSpentSeconds);

        if (FeatureFlag::enabled('gamification')) {
            $this->gamificationService->awardPoints(
                $student,
                15,
                'material_complete',
                $material->id,
                "Menyelesaikan materi: {$material->title}"
            );
        }

        return back()->with('success', "Materi \"{$material->title}\" ditandai selesai.");
    }

    public function startQuiz(Request $request, Quiz $quiz): RedirectResponse
    {
        Gate::authorize('view', $quiz->course);

        $student = $request->user()?->student;
        abort_if($student === null, 403);

        $attempt = $this->quizService->startAttempt($quiz, $student);

        return redirect()->route('siswa.learning.quiz.take', $attempt);
    }

    public function takeQuiz(Request $request, QuizAttempt $attempt): View|RedirectResponse
    {
        $student = $request->user()?->student;
        abort_if($student === null || $attempt->student_id !== $student->id, 403);

        if ($attempt->status->value !== 'in_progress') {
            return redirect()->route('siswa.learning.quiz.result', $attempt);
        }

        if ($attempt->isExpired()) {
            $this->quizService->submitAttempt($attempt, []);

            return redirect()->route('siswa.learning.quiz.result', $attempt)
                ->with('error', 'Waktu pengerjaan kuis telah habis dan jawaban dikirim otomatis.');
        }

        $attempt->load(['quiz.course', 'quiz.questions']);

        $questions = $attempt->quiz->shuffle_questions
            ? $attempt->quiz->questions->shuffle()
            : $attempt->quiz->questions;

        return view('siswa.learning.quiz-take', [
            'attempt' => $attempt,
            'questions' => $questions,
        ]);
    }

    public function submitQuiz(Request $request, QuizAttempt $attempt): RedirectResponse
    {
        $student = $request->user()?->student;
        abort_if($student === null || $attempt->student_id !== $student->id, 403);

        $data = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->quizService->submitAttempt($attempt, $data['answers'] ?? []);

        return redirect()
            ->route('siswa.learning.quiz.result', $attempt)
            ->with('success', 'Kuis berhasil dikumpulkan dan dinilai otomatis.');
    }

    public function quizResult(Request $request, QuizAttempt $attempt): View
    {
        $student = $request->user()?->student;
        abort_if($student === null || $attempt->student_id !== $student->id, 403);

        $attempt->load(['quiz.course', 'answers.question']);

        return view('siswa.learning.quiz-result', [
            'attempt' => $attempt,
        ]);
    }

    public function submitAssignment(StoreSubmissionRequest $request, Assignment $assignment): RedirectResponse
    {
        $student = $request->user()?->student;
        abort_if($student === null, 403);

        $this->assignmentService->submit(
            $assignment,
            $student,
            $request->validated(),
            $request->file('file'),
            $request->file('audio_recording')
        );

        return back()->with('success', 'Jawaban tugas berhasil dikumpulkan.');
    }
}
