<?php

namespace App\Services;

use App\Contracts\AiSpeakingAssessor;
use App\Data\AiSpeakingAssessmentResult;
use App\Models\Submission;

class NullAiSpeakingAssessor implements AiSpeakingAssessor
{
    public function isConfigured(): bool
    {
        return false;
    }

    public function assess(Submission $submission): AiSpeakingAssessmentResult
    {
        return new AiSpeakingAssessmentResult(
            available: false,
            status: 'manual_required',
            summary: 'Penilaian speaking otomatis dengan AI belum diaktifkan pada server ini. Silakan periksa rekaman suara dan berikan nilai secara manual.',
            suggestedScore: null,
            metrics: [],
        );
    }
}
