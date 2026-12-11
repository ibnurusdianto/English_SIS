<?php

namespace App\Models;

use App\Enums\LoanStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_code',
        'book_id',
        'member_id',
        'borrowed_at',
        'due_date',
        'returned_at',
        'renewals_count',
        'status',
        'notes',
        'reminder_sent_at',
        'processed_by',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_date' => 'date',
            'returned_at' => 'date',
            'renewals_count' => 'integer',
            'reminder_sent_at' => 'datetime',
            'status' => LoanStatus::class,
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    public function reminderLogs(): HasMany
    {
        return $this->hasMany(ReminderLog::class);
    }

    public function isLate(): bool
    {
        return in_array($this->status, [LoanStatus::Borrowed, LoanStatus::Overdue], true)
            && now()->startOfDay()->greaterThan($this->due_date);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('loan_code', 'like', "%{$search}%")
                        ->orWhereHas('book', fn (Builder $bq) => $bq->where('title', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))
                        ->orWhereHas('member', fn (Builder $mq) => $mq->where('member_code', 'like', "%{$search}%")
                            ->orWhereHas('user', fn (Builder $uq) => $uq->where('name', 'like', "%{$search}%")));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['member_id'] ?? null, fn (Builder $q, $memberId) => $q->where('member_id', $memberId))
            ->when($filters['start_date'] ?? null, fn (Builder $q, string $date) => $q->whereDate('borrowed_at', '>=', $date))
            ->when($filters['end_date'] ?? null, fn (Builder $q, string $date) => $q->whereDate('borrowed_at', '<=', $date));
    }
}
