<?php

namespace App\Contracts;

use App\Data\AiSpeakingAssessmentResult;
use App\Models\Submission;

interface AiSpeakingAssessor
{
    public function isConfigured(): bool;

    public function assess(Submission $submission): AiSpeakingAssessmentResult;
}
