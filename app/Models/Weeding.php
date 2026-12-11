<?php

namespace App\Models;

use App\Enums\WeedingAction;
use App\Enums\WeedingReason;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Weeding extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_code',
        'book_id',
        'weeding_date',
        'quantity',
        'reason',
        'condition_note',
        'action',
        'officer_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'weeding_date' => 'date',
            'quantity' => 'integer',
            'reason' => WeedingReason::class,
            'action' => WeedingAction::class,
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class)->withTrashed();
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('batch_code', 'like', "%{$search}%")
                        ->orWhereHas('book', fn (Builder $bq) => $bq->withTrashed()->where('title', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
                });
            })
            ->when($filters['reason'] ?? null, fn (Builder $q, string $reason) => $q->where('reason', $reason))
            ->when($filters['batch_code'] ?? null, fn (Builder $q, string $batch) => $q->where('batch_code', $batch));
    }
}
