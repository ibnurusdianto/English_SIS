<?php

namespace App\Data;

readonly class AiSpeakingAssessmentResult
{
    public function __construct(
        public bool $available,
        public string $status,
        public string $summary,
        public ?float $suggestedScore = null,
        public array $metrics = [],
    ) {}
}
