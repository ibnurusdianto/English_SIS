<?php

namespace App\Models;

use App\Enums\EnglishSkill;
use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class QuestionBank extends Model
{
    use HasFactory;

    protected $table = 'question_bank';

    protected $fillable = [
        'course_id',
        'question_type',
        'skill',
        'difficulty',
        'question_text',
        'options',
        'correct_answer',
        'audio_path',
        'audio_name',
        'points',
        'explanation',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'question_type' => QuestionType::class,
            'skill' => EnglishSkill::class,
            'difficulty' => QuestionDifficulty::class,
            'options' => 'array',
            'points' => 'decimal:2',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function quizzes(): BelongsToMany
    {
        return $this->belongsToMany(Quiz::class, 'quiz_questions', 'question_id', 'quiz_id')
            ->withPivot(['sort_order', 'points_override'])
            ->withTimestamps();
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, fn (Builder $q, string $search) => $q->where('question_text', 'like', "%{$search}%"))
            ->when($filters['course_id'] ?? null, fn (Builder $q, $courseId) => $q->where('course_id', $courseId))
            ->when($filters['skill'] ?? null, fn (Builder $q, string $skill) => $q->where('skill', $skill))
            ->when($filters['question_type'] ?? null, fn (Builder $q, string $type) => $q->where('question_type', $type));
    }
}
