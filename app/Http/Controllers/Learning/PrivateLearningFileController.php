<?php

namespace App\Http\Controllers\Learning;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\QuestionBank;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateLearningFileController extends Controller
{
    public function materialAttachment(Material $material): StreamedResponse
    {
        Gate::authorize('view', $material->module->course);

        return $this->streamPrivateFile($material->attachment_path, $material->attachment_name);
    }

    public function materialPreview(Material $material): StreamedResponse
    {
        Gate::authorize('view', $material->module->course);

        abort_if(
            $material->attachment_path === null || ! Storage::disk('local')->exists($material->attachment_path),
            404,
            'Berkas tidak ditemukan.'
        );

        return Storage::disk('local')->response(
            $material->attachment_path,
            $material->attachment_name,
            [],
            'inline'
        );
    }

    public function materialAudio(Material $material): StreamedResponse
    {
        Gate::authorize('view', $material->module->course);

        return $this->streamPrivateFile($material->audio_path, $material->audio_name);
    }

    public function questionAudio(QuestionBank $question): StreamedResponse
    {
        Gate::authorize('view', $question->course);

        return $this->streamPrivateFile($question->audio_path, $question->audio_name);
    }

    public function assignmentAttachment(Assignment $assignment): StreamedResponse
    {
        Gate::authorize('view', $assignment->course);

        return $this->streamPrivateFile($assignment->attachment_path, $assignment->attachment_name);
    }

    public function submissionFile(Request $request, Submission $submission): StreamedResponse
    {
        $this->authorizeSubmissionAccess($request, $submission);

        return $this->streamPrivateFile($submission->file_path, $submission->file_name);
    }

    public function submissionRecording(Request $request, Submission $submission): StreamedResponse
    {
        $this->authorizeSubmissionAccess($request, $submission);

        return $this->streamPrivateFile($submission->audio_recording_path, $submission->audio_recording_name);
    }

    private function authorizeSubmissionAccess(Request $request, Submission $submission): void
    {
        $user = $request->user();
        $isOwnerStudent = $user?->hasRole(RoleName::Siswa->value)
            && $user->student?->id === $submission->student_id;

        if (! $isOwnerStudent) {
            Gate::authorize('manage', $submission->assignment->course);
        }
    }

    private function streamPrivateFile(?string $path, ?string $downloadName = null): StreamedResponse
    {
        abort_if(
            $path === null || ! Storage::disk('local')->exists($path),
            404,
            'Berkas tidak ditemukan.'
        );

        return Storage::disk('local')->response($path, $downloadName);
    }
}
