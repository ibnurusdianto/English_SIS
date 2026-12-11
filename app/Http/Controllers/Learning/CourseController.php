<?php

namespace App\Http\Controllers\Learning;

use App\Enums\EnglishSkill;
use App\Enums\MaterialType;
use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\StoreCourseRequest;
use App\Http\Requests\Learning\StoreMaterialRequest;
use App\Http\Requests\Learning\StoreModuleRequest;
use App\Http\Requests\Learning\UpdateCourseRequest;
use App\Http\Requests\Learning\UpdateMaterialRequest;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Material;
use App\Models\Module;
use App\Services\LearningContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function __construct(
        private readonly LearningContentService $contentService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Course::class);

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        $filters = $request->only(['search', 'class_id', 'is_published']);

        $courses = Course::query()
            ->with(['classroom.level', 'classroom.tutor.user'])
            ->withCount(['modules', 'quizzes', 'assignments'])
            ->when($isTutor, fn ($q) => $q->whereHas('classroom', fn ($cq) => $cq->where('tutor_id', $tutorId)))
            ->filter($filters)
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $classes = Classroom::query()
            ->active()
            ->with('level')
            ->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))
            ->orderBy('name')
            ->get();

        return view('learning.courses.index', [
            'courses' => $courses,
            'classes' => $classes,
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {

        $user = $request->user();
        $isTutor = $user->hasRole(RoleName::Tutor->value);
        $tutorId = $user->tutor?->id;

        $classes = Classroom::query()
            ->active()
            ->with('level')
            ->when($isTutor, fn ($q) => $q->where('tutor_id', $tutorId))
            ->orderBy('name')
            ->get();

        return view('learning.courses.create', [
            'classes' => $classes,
        ]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {

        $user = $request->user();
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published', true);

        $course = $this->contentService->createCourse($data, $user);

        return redirect()
            ->route('learning.courses.show', $course)
            ->with('success', 'Course berhasil dibuat.');
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage', $course);

        $course->load([
            'classroom.level',
            'classroom.tutor.user',
            'modules.materials',
            'questions',
            'quizzes' => fn ($q) => $q->withCount(['questions', 'attempts']),
            'assignments' => fn ($q) => $q->withCount(['submissions']),
        ]);

        return view('learning.courses.show', [
            'course' => $course,
            'materialTypes' => MaterialType::cases(),
            'skills' => EnglishSkill::cases(),
            'questionTypes' => QuestionType::cases(),
            'difficulties' => QuestionDifficulty::cases(),
        ]);
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage', $course);

        return view('learning.courses.edit', [
            'course' => $course->load('classroom.level'),
        ]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        $course->update($data);

        return redirect()
            ->route('learning.courses.show', $course)
            ->with('success', 'Course berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage', $course);

        $course->delete();

        return redirect()
            ->route('learning.courses.index')
            ->with('success', 'Course berhasil dihapus.');
    }

    public function storeModule(StoreModuleRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published', true);
        $data['sort_order'] = $data['sort_order'] ?? ((int) $course->modules()->max('sort_order') + 1);

        $course->modules()->create($data);

        return back()->with('success', 'Modul berhasil ditambahkan.');
    }

    public function updateModule(Request $request, Module $module): RedirectResponse
    {
        Gate::authorize('manage', $module->course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:500'],
        ]);
        $data['is_published'] = $request->boolean('is_published', true);

        $module->update($data);

        return back()->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroyModule(Module $module): RedirectResponse
    {
        Gate::authorize('manage', $module->course);

        foreach ($module->materials as $material) {
            $this->contentService->deleteMaterial($material);
        }
        $module->delete();

        return back()->with('success', 'Modul berhasil dihapus.');
    }

    public function reorderModules(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage', $course);

        $data = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['integer'],
        ]);

        $this->contentService->reorderModules($course, $data['ordered_ids']);

        return back()->with('success', 'Urutan modul berhasil disimpan.');
    }

    public function storeMaterial(StoreMaterialRequest $request, Module $module): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published', true);

        $this->contentService->createMaterial(
            $module,
            $data,
            $request->file('attachment'),
            $request->file('audio')
        );

        return back()->with('success', 'Materi pembelajaran berhasil ditambahkan.');
    }

    public function editMaterial(Material $material): View
    {
        Gate::authorize('manage', $material->module->course);

        return view('learning.materials.edit', [
            'material' => $material->load('module.course'),
            'materialTypes' => MaterialType::cases(),
        ]);
    }

    public function updateMaterial(UpdateMaterialRequest $request, Material $material): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        $this->contentService->updateMaterial(
            $material,
            $data,
            $request->file('attachment'),
            $request->file('audio')
        );

        return redirect()
            ->route('learning.courses.show', $material->module->course_id)
            ->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroyMaterial(Material $material): RedirectResponse
    {
        Gate::authorize('manage', $material->module->course);

        $this->contentService->deleteMaterial($material);

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function reorderMaterials(Request $request, Module $module): RedirectResponse
    {
        Gate::authorize('manage', $module->course);

        $data = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['integer'],
        ]);

        $this->contentService->reorderMaterials($module, $data['ordered_ids']);

        return back()->with('success', 'Urutan materi berhasil disimpan.');
    }
}
