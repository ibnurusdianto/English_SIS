<?php

use App\Enums\LoanStatus;
use App\Enums\RoleName;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    $this->seed(RolePermissionSeeder::class);
});

it('rejects deleting a user who has library loan history and preserves avatar and records', function (LoanStatus $status): void {
    Storage::fake('local');
    $avatarPath = UploadedFile::fake()->image('avatar.jpg')->store('avatars', 'local');

    $admin = User::factory()->create();
    $admin->assignRole(RoleName::Admin->value);

    $member = Member::factory()->create();
    $member->user->update(['avatar_path' => $avatarPath]);
    $book = Book::factory()->create();
    $loan = Loan::factory()->create([
        'book_id' => $book->id,
        'member_id' => $member->id,
        'status' => $status->value,
        'returned_at' => $status === LoanStatus::Returned ? now()->toDateString() : null,
    ]);

    $response = $this->actingAs($admin)
        ->from(route('admin.users.index'))
        ->delete(route('admin.users.destroy', $member->user));

    $response
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('error', 'Pengguna tidak dapat dihapus karena memiliki riwayat peminjaman perpustakaan. Silakan nonaktifkan akun sebagai gantinya.');

    $this->assertModelExists($member->user);
    $this->assertModelExists($member);
    $this->assertModelExists($loan);
    Storage::disk('local')->assertExists($avatarPath);
})->with([
    'active borrowed loan' => [LoanStatus::Borrowed],
    'returned loan history' => [LoanStatus::Returned],
]);

it('deletes a library member user who has no loan history along with their avatar', function (): void {
    Storage::fake('local');
    $avatarPath = UploadedFile::fake()->image('avatar.jpg')->store('avatars', 'local');

    $admin = User::factory()->create();
    $admin->assignRole(RoleName::Admin->value);

    $member = Member::factory()->create();
    $targetUser = $member->user;
    $targetUser->update(['avatar_path' => $avatarPath]);

    $response = $this->actingAs($admin)
        ->from(route('admin.users.index'))
        ->delete(route('admin.users.destroy', $targetUser));

    $response
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success', 'Pengguna berhasil dihapus.');

    $this->assertModelMissing($targetUser);
    $this->assertModelMissing($member);
    Storage::disk('local')->assertMissing($avatarPath);
});

it('forbids deleting own admin account or deleting users as non-admin', function (): void {
    $admin = User::factory()->create();
    $admin->assignRole(RoleName::Admin->value);

    $tutor = User::factory()->create();
    $tutor->assignRole(RoleName::Tutor->value);

    $target = User::factory()->create();
    $target->assignRole(RoleName::OrangTua->value);

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertForbidden();

    $this->actingAs($tutor)
        ->delete(route('admin.users.destroy', $target))
        ->assertForbidden();

    $this->assertModelExists($admin);
    $this->assertModelExists($target);
});
