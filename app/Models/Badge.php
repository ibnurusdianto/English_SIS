<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Badge extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'icon',
        'color',
        'points_required',
        'is_elementary_friendly',
    ];

    protected function casts(): array
    {
        return [
            'points_required' => 'integer',
            'is_elementary_friendly' => 'boolean',
        ];
    }

    public function studentBadges(): HasMany
    {
        return $this->hasMany(StudentBadge::class);
    }
}
