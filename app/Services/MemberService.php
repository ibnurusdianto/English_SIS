<?php

namespace App\Services;

use App\Enums\MemberType;
use App\Models\Member;
use App\Models\Student;
use App\Models\Tutor;
use Illuminate\Validation\ValidationException;

class MemberService
{
    public function register(array $data): Member
    {
        $memberType = (string) $data['member_type'];
        $studentId = null;
        $tutorId = null;

        if ($memberType === MemberType::Siswa->value) {
            $student = Student::query()->findOrFail($data['student_id']);
            $userId = $student->user_id;
            $studentId = $student->id;
        } else {
            $tutor = Tutor::query()->findOrFail($data['tutor_id']);
            $userId = $tutor->user_id;
            $tutorId = $tutor->id;
        }

        if (Member::query()->where('user_id', $userId)->exists()) {
            throw ValidationException::withMessages([
                'member_type' => 'Pengguna tersebut sudah terdaftar sebagai anggota perpustakaan.',
            ]);
        }

        $memberCode = ! empty($data['member_code'])
            ? $data['member_code']
            : $this->generateMemberCode();

        return Member::query()->create([
            'user_id' => $userId,
            'member_code' => $memberCode,
            'member_type' => $memberType,
            'student_id' => $studentId,
            'tutor_id' => $tutorId,
            'joined_at' => $data['joined_at'] ?? now()->toDateString(),
            'max_loans_override' => $data['max_loans_override'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);
    }

    private function generateMemberCode(): string
    {
        $prefix = 'LIB-'.now()->format('Y').'-';
        $nextNumber = Member::query()->count() + 1;

        do {
            $code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Member::query()->where('member_code', $code)->exists());

        return $code;
    }
}
