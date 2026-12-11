<?php

namespace App\Http\Controllers\Rekap;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Rekap\StoreReportCardRequest;
use App\Http\Requests\Rekap\UpdateReportCardRequest;
use App\Models\Classroom;
use App\Models\ReportCard;
use App\Models\Student;
use App\Services\ReportCardService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ReportCardController extends Controller
{
    public function __construct(
        private readonly ReportCardService $reportCardService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ReportCard::class);

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;
        $filters = $request->only(['search', 'student_id', 'classroom_id', 'status']);

        $reportCards = ReportCard::query()
            ->with(['student.user', 'student.level', 'classroom', 'creator'])
            ->when($isTutor, function ($q) use ($tutorId): void {
                $q->whereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId));
            })
            ->filter($filters)
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('rekap.report-cards.index', [
            'reportCards' => $reportCards,
            'classes' => Classroom::query()->active()->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))->orderBy('name')->get(),
            'students' => Student::query()->active()->with('user')->orderBy('student_code')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('viewAny', ReportCard::class);

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        $classes = Classroom::query()
            ->active()
            ->with('level')
            ->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))
            ->orderBy('name')
            ->get();

        $students = Student::query()
            ->active()
            ->with(['user', 'level'])
            ->when($isTutor, fn ($q) => $q->whereHas('classes', fn ($cq) => $cq->where('classes.tutor_id', $tutorId)))
            ->orderBy('student_code')
            ->get();

        return view('rekap.report-cards.create', [
            'classes' => $classes,
            'students' => $students,
        ]);
    }

    public function store(StoreReportCardRequest $request): RedirectResponse
    {

        $actor = $request->user();
        $validated = $request->validated();

        $student = Student::query()->findOrFail($validated['student_id']);
        $classroom = ! empty($validated['classroom_id'])
            ? Classroom::query()->findOrFail($validated['classroom_id'])
            : null;

        if ($actor->hasRole(RoleName::Tutor->value)) {
            $tutorId = $actor->tutor?->id;
            $authorized = $classroom !== null
                ? $classroom->tutor_id === $tutorId
                : $student->classes()->where('classes.tutor_id', $tutorId)->exists();
            abort_unless($authorized, 403);
        }

        $reportCard = $this->reportCardService->generate($student, $classroom, $validated, $actor);

        return redirect()
            ->route('rekap.report-cards.show', $reportCard)
            ->with('success', 'Rapor perkembangan siswa berhasil dibuat.');
    }

    public function show(ReportCard $reportCard): View
    {
        Gate::authorize('view', $reportCard);

        $reportCard->load(['student.user', 'student.level', 'classroom.tutor.user', 'creator']);

        return view('rekap.report-cards.show', [
            'reportCard' => $reportCard,
            'canManage' => auth()->user()?->can('manage', $reportCard) ?? false,
        ]);
    }

    public function update(UpdateReportCardRequest $request, ReportCard $reportCard): RedirectResponse
    {
        $reportCard->update($request->validated());

        return back()->with('success', 'Rapor berhasil diperbarui.');
    }

    public function publish(Request $request, ReportCard $reportCard): RedirectResponse
    {
        Gate::authorize('manage', $reportCard);

        $actor = $request->user();
        $this->reportCardService->publish($reportCard, $actor);

        return back()->with('success', 'Rapor berhasil diterbitkan ke siswa dan orang tua.');
    }

    public function downloadPdf(ReportCard $reportCard): Response
    {
        $reportCard->loadMissing(['student.user', 'student.level', 'classroom.tutor.user']);
        Gate::authorize('view', $reportCard);

        $pdf = Pdf::loadView('exports.report-card-pdf', [
            'reportCard' => $reportCard,
            'generatedAt' => now('Asia/Jakarta'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download("rapor-{$reportCard->student->student_code}-{$reportCard->id}.pdf");
    }
}
