<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VocabProgress extends Model
{
    protected $table = 'vocab_progress';

    protected $fillable = [
        'student_id',
        'vocab_card_id',
        'repetition',
        'interval_days',
        'ease_factor',
        'last_quality',
        'next_review_at',
        'last_reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'repetition' => 'integer',
            'interval_days' => 'integer',
            'ease_factor' => 'decimal:2',
            'last_quality' => 'integer',
            'next_review_at' => 'datetime',
            'last_reviewed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function vocabCard(): BelongsTo
    {
        return $this->belongsTo(VocabCard::class);
    }
}
