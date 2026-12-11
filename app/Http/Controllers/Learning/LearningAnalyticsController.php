<?php

namespace App\Http\Controllers\Learning;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\LearningAnalyticsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LearningAnalyticsController extends Controller
{
    public function __construct(
        private readonly LearningAnalyticsService $analyticsService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('view-learning-reports');

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $isTutor ? $user->tutor?->id : null;
        $courseId = $request->filled('course_id') ? $request->integer('course_id') : null;

        $analytics = $this->analyticsService->summary($tutorId, $courseId);

        $courses = Course::query()
            ->when($isTutor, fn ($q) => $q->whereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId)))
            ->orderBy('title')
            ->get();

        return view('learning.analytics.index', [
            'analytics' => $analytics,
            'courses' => $courses,
            'selectedCourseId' => $courseId,
        ]);
    }
}
