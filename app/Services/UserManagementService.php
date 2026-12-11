<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Models\Guardian;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UserManagementService
{
    public function createUser(array $data, ?UploadedFile $avatar = null): User
    {
        return DB::transaction(function () use ($data, $avatar): User {
            $avatarPath = $avatar?->store('avatars', 'local');

            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'avatar_path' => $avatarPath,
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]);

            $user->syncRoles([$data['role']]);
            $this->ensureRoleProfile($user, $data['role']);

            return $user;
        });
    }

    public function updateUser(User $user, array $data, ?UploadedFile $avatar = null): User
    {
        return DB::transaction(function () use ($user, $data, $avatar): User {
            $attributes = [
                'name' => $data['name'],
                'email' => $data['email'],
                'is_active' => (bool) ($data['is_active'] ?? false),
            ];

            if (! empty($data['password'])) {
                $attributes['password'] = $data['password'];
            }

            if ($avatar !== null) {
                if ($user->avatar_path !== null) {
                    Storage::disk('local')->delete($user->avatar_path);
                }

                $attributes['avatar_path'] = $avatar->store('avatars', 'local');
            }

            $user->update($attributes);
            $user->syncRoles([$data['role']]);
            $this->ensureRoleProfile($user, $data['role']);

            return $user->fresh();
        });
    }

    public function deleteUser(User $user): void
    {
        $avatarPath = $user->avatar_path;

        DB::transaction(function () use ($user): void {
            $member = $user->libraryMember()->lockForUpdate()->first();

            if ($member !== null && $member->loans()->exists()) {
                throw ValidationException::withMessages([
                    'user' => 'Pengguna tidak dapat dihapus karena memiliki riwayat peminjaman perpustakaan. Silakan nonaktifkan akun sebagai gantinya.',
                ]);
            }

            $user->delete();
        });

        if ($avatarPath !== null) {
            Storage::disk('local')->delete($avatarPath);
        }
    }

    private function ensureRoleProfile(User $user, string $role): void
    {
        if ($role === RoleName::Tutor->value && ! $user->tutor()->exists()) {
            Tutor::query()->create([
                'user_id' => $user->id,
                'employee_code' => 'TUT-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
                'is_active' => $user->is_active,
            ]);
        }

        if ($role === RoleName::OrangTua->value && ! $user->guardian()->exists()) {
            Guardian::query()->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
