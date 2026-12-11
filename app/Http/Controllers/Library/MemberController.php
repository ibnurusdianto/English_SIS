<?php

namespace App\Http\Controllers\Library;

use App\Enums\MemberType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreMemberRequest;
use App\Http\Requests\Library\UpdateMemberRequest;
use App\Models\Member;
use App\Models\Student;
use App\Models\Tutor;
use App\Services\MemberService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MemberController extends Controller
{
    public function __construct(
        private readonly MemberService $memberService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Member::class);

        $filters = $request->only(['search', 'member_type', 'is_active']);

        $members = Member::query()
            ->with(['user', 'student.level', 'tutor'])
            ->withCount(['activeLoans', 'loans'])
            ->filter($filters)
            ->orderBy('member_code')
            ->paginate(15)
            ->withQueryString();

        return view('library.members.index', [
            'members' => $members,
            'types' => MemberType::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('manage', Member::class);

        $existingUserIds = Member::query()->pluck('user_id');

        return view('library.members.create', [
            'students' => Student::query()->active()->with(['user', 'level'])->whereNotIn('user_id', $existingUserIds)->orderBy('student_code')->get(),
            'tutors' => Tutor::query()->active()->with('user')->whereNotIn('user_id', $existingUserIds)->orderBy('employee_code')->get(),
            'types' => MemberType::cases(),
        ]);
    }

    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $member = $this->memberService->register($request->validated());

        return redirect()
            ->route('library.members.show', $member)
            ->with('success', 'Anggota perpustakaan berhasil didaftarkan.');
    }

    public function show(Member $member): View
    {
        Gate::authorize('view', $member);

        $member->load([
            'user',
            'student.level',
            'tutor',
            'loans' => fn ($q) => $q->with(['book', 'fine'])->latest('borrowed_at'),
            'fines' => fn ($q) => $q->with('loan.book')->latest('id'),
        ]);

        return view('library.members.show', [
            'member' => $member,
            'unpaidFinesTotal' => $member->unpaidFinesTotal(),
        ]);
    }

    public function edit(Member $member): View
    {
        Gate::authorize('manage', Member::class);

        return view('library.members.edit', [
            'member' => $member->load('user'),
        ]);
    }

    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $member->update($data);

        return redirect()
            ->route('library.members.show', $member)
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        Gate::authorize('manage', Member::class);

        if ($member->loans()->exists()) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        $member->delete();

        return redirect()
            ->route('library.members.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }
}
