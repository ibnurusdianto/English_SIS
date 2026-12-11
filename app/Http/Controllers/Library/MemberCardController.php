<?php

namespace App\Http\Controllers\Library;

use App\Http\Controllers\Controller;
use App\Http\Requests\Library\PrintMemberCardsRequest;
use App\Models\Member;
use App\Services\QrLabelAndCardService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class MemberCardController extends Controller
{
    public function __construct(
        private readonly QrLabelAndCardService $qrService,
    ) {}

    public function show(Member $member): Response
    {
        Gate::authorize('view', $member);

        $cards = $this->qrService->prepareMemberCards(collect([$member]));

        return Pdf::loadView('exports.member-cards-pdf', [
            'cards' => $cards,
        ])->setPaper('a4', 'portrait')->download('kartu-anggota-'.$member->member_code.'.pdf');
    }

    public function batch(PrintMemberCardsRequest $request): Response
    {
        $members = Member::query()
            ->with(['user', 'student.level', 'tutor'])
            ->whereIn('id', $request->validated('member_ids'))
            ->orderBy('member_code')
            ->get();

        $cards = $this->qrService->prepareMemberCards($members);

        return Pdf::loadView('exports.member-cards-pdf', [
            'cards' => $cards,
        ])->setPaper('a4', 'portrait')->download('kartu-anggota-batch-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf');
    }
}
