<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    public function avatar(User $user): StreamedResponse
    {
        Gate::authorize('viewAvatar', $user);

        abort_if(
            $user->avatar_path === null || ! Storage::disk('local')->exists($user->avatar_path),
            404,
            'Foto tidak ditemukan.'
        );

        return Storage::disk('local')->response($user->avatar_path);
    }
}
