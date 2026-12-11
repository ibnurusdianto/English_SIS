<?php

namespace App\Models;

use App\Enums\FineStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'member_id',
        'days_late',
        'rate_per_day',
        'amount',
        'status',
        'paid_at',
        'waived_by',
        'waived_reason',
    ];

    protected function casts(): array
    {
        return [
            'days_late' => 'integer',
            'rate_per_day' => 'integer',
            'amount' => 'integer',
            'status' => FineStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function waivedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'waived_by');
    }

    public function isSettled(): bool
    {
        return in_array($this->status, [FineStatus::Paid, FineStatus::Waived], true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->whereHas('loan', fn (Builder $lq) => $lq->where('loan_code', 'like', "%{$search}%")
                        ->orWhereHas('book', fn (Builder $bq) => $bq->where('title', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")))
                        ->orWhereHas('member', fn (Builder $mq) => $mq->where('member_code', 'like', "%{$search}%")
                            ->orWhereHas('user', fn (Builder $uq) => $uq->where('name', 'like', "%{$search}%")));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status));
    }
}
