<?php

namespace App\Models;

use App\Enums\FineStatus;
use App\Enums\LoanStatus;
use App\Enums\MemberType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_code',
        'member_type',
        'student_id',
        'tutor_id',
        'joined_at',
        'max_loans_override',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'member_type' => MemberType::class,
            'joined_at' => 'date',
            'max_loans_override' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class)
            ->whereIn('status', [LoanStatus::Borrowed->value, LoanStatus::Overdue->value]);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function unpaidFines(): HasMany
    {
        return $this->hasMany(Fine::class)
            ->whereIn('status', [FineStatus::Unpaid->value, FineStatus::Running->value]);
    }

    public function unpaidFinesTotal(): int
    {
        return (int) $this->unpaidFines()->sum('amount');
    }

    public function maxLoansLimit(): int
    {
        if ($this->max_loans_override !== null) {
            return $this->max_loans_override;
        }

        $configured = Setting::getValue('library_max_active_loans_per_member');

        return $configured !== null ? (int) $configured : (int) config('library.max_active_loans_per_member', 3);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('member_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->when($filters['member_type'] ?? null, fn (Builder $q, string $type) => $q->where('member_type', $type))
            ->when(isset($filters['is_active']) && $filters['is_active'] !== '', fn (Builder $q) => $q->where('is_active', (bool) $filters['is_active']));
    }
}
