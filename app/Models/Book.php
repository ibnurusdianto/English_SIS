<?php

namespace App\Models;

use App\Enums\BookStatus;
use App\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'code',
        'title',
        'author',
        'category',
        'isbn',
        'publisher',
        'published_year',
        'reading_level',
        'total_stock',
        'available_stock',
        'price',
        'location',
        'cover_path',
        'status',
        'description',
        'rating_avg',
        'rating_count',
    ];

    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'total_stock' => 'integer',
            'available_stock' => 'integer',
            'price' => 'integer',
            'rating_avg' => 'decimal:2',
            'rating_count' => 'integer',
            'status' => BookStatus::class,
        ];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BookReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(BookReview::class)->where('status', ReviewStatus::Approved->value);
    }

    public function weedings(): HasMany
    {
        return $this->hasMany(Weeding::class);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->when($filters['title'] ?? null, fn (Builder $q, string $title) => $q->where('title', 'like', "%{$title}%"))
            ->when($filters['author'] ?? null, fn (Builder $q, string $author) => $q->where('author', 'like', "%{$author}%"))
            ->when($filters['category'] ?? null, fn (Builder $q, string $cat) => $q->where('category', $cat))
            ->when($filters['reading_level'] ?? null, fn (Builder $q, string $lvl) => $q->where('reading_level', $lvl))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status));
    }
}
