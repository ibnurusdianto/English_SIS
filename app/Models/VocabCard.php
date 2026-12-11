<?php

namespace App\Models;

use App\Enums\QuestionDifficulty;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VocabCard extends Model
{
    protected $fillable = [
        'level_id',
        'course_id',
        'word',
        'phonetic',
        'meaning_id',
        'example_sentence',
        'difficulty',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'difficulty' => QuestionDifficulty::class,
        ];
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function progresses(): HasMany
    {
        return $this->hasMany(VocabProgress::class);
    }
}
