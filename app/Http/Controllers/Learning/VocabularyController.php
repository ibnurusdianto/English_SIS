<?php

namespace App\Http\Controllers\Learning;

use App\Enums\QuestionDifficulty;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\StoreVocabCardRequest;
use App\Models\Course;
use App\Models\Level;
use App\Models\VocabCard;
use App\Services\GamificationService;
use App\Services\VocabularyService;
use App\Support\FeatureFlag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VocabularyController extends Controller
{
    public function __construct(
        private readonly VocabularyService $vocabularyService,
        private readonly GamificationService $gamificationService,
    ) {}

    public function index(Request $request): View
    {

        $user = $request->user();
        $isStudent = $user->hasRole(RoleName::Siswa->value);
        $canManage = $user->hasAnyRole([RoleName::Admin->value, RoleName::Tutor->value]);

        $difficulty = $request->string('difficulty')->toString();
        $levelId = $request->filled('level_id') ? $request->integer('level_id') : null;

        if ($isStudent) {
            $student = $user->student?->loadMissing('level');
            abort_if($student === null, 403, 'Profil siswa tidak ditemukan.');
            $dueCards = $this->vocabularyService->dueCardsForStudent($student, $difficulty !== '' ? $difficulty : null);
            $allCardsCount = VocabCard::query()
                ->where(fn ($q) => $q->whereNull('level_id')->orWhere('level_id', $student->level_id))
                ->count();

            return view('learning.vocabulary.index', [
                'isStudent' => true,
                'canManage' => false,
                'student' => $student,
                'dueCards' => $dueCards,
                'allCardsCount' => $allCardsCount,
                'difficulties' => QuestionDifficulty::cases(),
                'filters' => ['difficulty' => $difficulty],
            ]);
        }

        $cards = VocabCard::query()
            ->with(['level', 'course', 'creator'])
            ->when($levelId !== null, fn ($q) => $q->where('level_id', $levelId))
            ->when($difficulty !== '', fn ($q) => $q->where('difficulty', $difficulty))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('learning.vocabulary.index', [
            'isStudent' => false,
            'canManage' => $canManage,
            'cards' => $cards,
            'levels' => Level::query()->active()->get(),
            'courses' => Course::query()->orderBy('title')->get(),
            'difficulties' => QuestionDifficulty::cases(),
            'filters' => ['difficulty' => $difficulty, 'level_id' => $levelId],
        ]);
    }

    public function store(StoreVocabCardRequest $request): RedirectResponse
    {

        $actor = $request->user();
        $validated = $request->validated();

        VocabCard::query()->create(array_merge($validated, [
            'created_by' => $actor->id,
        ]));

        return back()->with('success', 'Kartu vocabulary berhasil ditambahkan.');
    }

    public function destroy(VocabCard $vocabCard): RedirectResponse
    {
        abort_unless(auth()->user()?->hasAnyRole([RoleName::Admin->value, RoleName::Tutor->value]), 403);
        $vocabCard->delete();

        return back()->with('success', 'Kartu vocabulary berhasil dihapus.');
    }

    public function review(Request $request, VocabCard $vocabCard): RedirectResponse
    {
        $student = $request->user()?->student;
        abort_if($student === null, 403, 'Hanya siswa yang dapat berlatih vocabulary.');

        $validated = $request->validate([
            'quality' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $progress = $this->vocabularyService->recordReview($student, $vocabCard, (int) $validated['quality']);

        if (FeatureFlag::enabled('gamification')) {
            $this->gamificationService->awardPoints(
                $student,
                10,
                'vocab_review_'.now('Asia/Jakarta')->format('Ymd'),
                $vocabCard->id,
                "Latihan vocabulary: {$vocabCard->word}"
            );
        }

        return back()->with(
            'success',
            "Kata \"{$vocabCard->word}\" dijadwalkan ulang {$progress->interval_days} hari lagi."
        );
    }
}
