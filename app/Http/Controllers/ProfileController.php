<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {

        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {

        $user = $request->user();
        $validated = $request->validated();

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($request->boolean('remove_avatar') && $user->avatar_path !== null) {
            Storage::disk('local')->delete($user->avatar_path);
            $attributes['avatar_path'] = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path !== null) {
                Storage::disk('local')->delete($user->avatar_path);
            }
            $attributes['avatar_path'] = $request->file('avatar')->store('avatars', 'local');
        }

        $user->update($attributes);

        activity()
            ->causedBy($user)
            ->performedOn($user)
            ->log('Memperbarui profil akun pribadi');

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {

        $user = $request->user();

        $user->update([
            'password' => $request->validated('password'),
        ]);

        activity()
            ->causedBy($user)
            ->performedOn($user)
            ->log('Mengubah kata sandi akun');

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
