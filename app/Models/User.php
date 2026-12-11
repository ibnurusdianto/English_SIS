<?php

namespace App\Models;

use App\Enums\RoleName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_path',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function tutor(): HasOne
    {
        return $this->hasOne(Tutor::class);
    }

    public function guardian(): HasOne
    {
        return $this->hasOne(Guardian::class);
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function libraryMember(): HasOne
    {
        return $this->hasOne(Member::class, 'user_id');
    }

    public function dashboardRoute(): string
    {
        foreach (RoleName::cases() as $role) {
            if ($this->hasRole($role->value)) {
                return route($role->dashboardRoute());
            }
        }

        return route('home');
    }

    public function primaryRoleLabel(): string
    {
        foreach (RoleName::cases() as $role) {
            if ($this->hasRole($role->value)) {
                return $role->label();
            }
        }

        return '-';
    }

    protected function profilePhotoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->avatar_path) {
                return null;
            }

            return route('files.avatar', $this);
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['role'] ?? null, function (Builder $q, string $role): void {
                $q->role($role);
            })
            ->when(isset($filters['is_active']) && $filters['is_active'] !== '', function (Builder $q) use ($filters): void {
                $q->where('is_active', (bool) $filters['is_active']);
            });
    }
}
