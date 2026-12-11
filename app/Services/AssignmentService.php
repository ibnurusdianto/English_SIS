<?php

namespace App\Services;

use App\Enums\SubmissionStatus;
use App\Models\Assignment;
use App\Models\Student;
use App\Models\Submission;
use App\Models\User;
use App\Support\FeatureFlag;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AssignmentService
{
    public function __construct(
        private readonly SkillScoreService $skillScoreService,
        private readonly GamificationService $gamificationService,
    ) {}

    public function submit(
        Assignment $assignment,
        Student $student,
        array $data,
        ?UploadedFile $file = null,
        ?UploadedFile $audioRecording = null
    ): Submission {
        $submission = DB::transaction(function () use ($assignment, $student, $data, $file, $audioRecording): Submission {
            $existing = Submission::query()
                ->where('assignment_id', $assignment->id)
                ->where('student_id', $student->id)
                ->first();

            $filePath = $existing?->file_path;
            $fileName = $existing?->file_name;

            if ($file !== null) {
                if ($filePath !== null) {
                    Storage::disk('local')->delete($filePath);
                }

                $filePath = $file->store('learning/submissions', 'local');
                $fileName = $file->getClientOriginalName();
            }

            $recordingPath = $existing?->audio_recording_path;
            $recordingName = $existing?->audio_recording_name;

            if ($audioRecording !== null) {
                if ($recordingPath !== null) {
                    Storage::disk('local')->delete($recordingPath);
                }

                $recordingPath = $audioRecording->store('learning/speaking-recordings', 'local');
                $recordingName = $audioRecording->getClientOriginalName() ?: 'rekaman-speaking.webm';
            }

            return Submission::query()->updateOrCreate(
                [
                    'assignment_id' => $assignment->id,
                    'student_id' => $student->id,
                ],
                [
                    'answer_text' => $data['answer_text'] ?? null,
                    'file_path' => $filePath,
                    'file_name' => $fileName,
                    'audio_recording_path' => $recordingPath,
                    'audio_recording_name' => $recordingName,
                    'submitted_at' => now(),
                    'status' => SubmissionStatus::Submitted->value,
                ]
            );
        });

        if (FeatureFlag::enabled('gamification')) {
            $this->gamificationService->awardPoints(
                $student,
                25,
                'assignment_submit',
                $assignment->id,
                "Mengumpulkan tugas: {$assignment->title}"
            );
        }

        return $submission;
    }

    public function grade(Submission $submission, float $score, ?string $feedback, User $grader): Submission
    {
        $maxScore = (float) $submission->assignment->max_score;

        if ($score < 0 || $score > $maxScore) {
            throw ValidationException::withMessages([
                'score' => "Skor tugas harus berada di antara 0 dan {$maxScore}.",
            ]);
        }

        $submission->update([
            'score' => $score,
            'feedback' => $feedback,
            'graded_by' => $grader->id,
            'graded_at' => now(),
            'status' => SubmissionStatus::Graded->value,
        ]);

        $submission->loadMissing(['student', 'assignment.course']);
        $this->skillScoreService->recalculateForStudent($submission->student, $submission->assignment->course);

        return $submission->fresh();
    }
}
