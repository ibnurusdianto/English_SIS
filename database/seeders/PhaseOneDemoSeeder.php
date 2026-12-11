<?php

namespace Database\Seeders;

use App\Enums\ClassroomStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\GuardianRelationship;
use App\Enums\RoleName;
use App\Enums\StudentStatus;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\Level;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PhaseOneDemoSeeder extends Seeder
{
    public function run(): void
    {
        Setting::setValue('app_name', 'Bimbel English SIS', 'general', 'Nama aplikasi bimbingan belajar');
        Setting::setValue('academic_year', '2026/2027', 'general', 'Tahun ajaran aktif');

        $password = Hash::make('password');

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@bimbel.test'],
            [
                'name' => 'Admin Utama Bimbel',
                'password' => $password,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $admin->syncRoles([RoleName::Admin->value]);

        $tutorSeeds = [
            [
                'email' => 'tutor1@bimbel.test',
                'name' => 'Rina Kusuma, S.Pd.',
                'employee_code' => 'TUT-0001',
                'phone' => '081234567001',
                'specialization' => 'Young Learners (SD) & Speaking',
            ],
            [
                'email' => 'tutor2@bimbel.test',
                'name' => 'Dimas Pratama, M.Pd.',
                'employee_code' => 'TUT-0002',
                'phone' => '081234567002',
                'specialization' => 'Grammar, Writing & TOEFL Prep (SMP/SMA)',
            ],
        ];

        $tutors = [];
        foreach ($tutorSeeds as $seed) {
            $user = User::query()->updateOrCreate(
                ['email' => $seed['email']],
                [
                    'name' => $seed['name'],
                    'password' => $password,
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );
            $user->syncRoles([RoleName::Tutor->value]);

            $tutors[] = Tutor::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_code' => $seed['employee_code'],
                    'phone' => $seed['phone'],
                    'specialization' => $seed['specialization'],
                    'is_active' => true,
                ]
            );
        }

        $levels = Level::query()->orderBy('sort_order')->get()->keyBy('code');

        $classSeeds = [
            ['code' => 'ENG-SD-1', 'name' => 'English Fun SD Kelas 1', 'level' => 'SD', 'tutor' => $tutors[0]->id],
            ['code' => 'ENG-SD-2', 'name' => 'English Explorer SD Kelas 2', 'level' => 'SD', 'tutor' => $tutors[0]->id],
            ['code' => 'ENG-SMP-1', 'name' => 'English Active SMP Kelas 1', 'level' => 'SMP', 'tutor' => $tutors[1]->id],
            ['code' => 'ENG-SMP-2', 'name' => 'English Mastery SMP Kelas 2', 'level' => 'SMP', 'tutor' => $tutors[1]->id],
            ['code' => 'ENG-SMA-1', 'name' => 'English Academic SMA Kelas 1', 'level' => 'SMA', 'tutor' => $tutors[1]->id],
            ['code' => 'ENG-SMA-2', 'name' => 'English Intensive SMA Kelas 2', 'level' => 'SMA', 'tutor' => $tutors[0]->id],
        ];

        $classesByLevel = [];
        foreach ($classSeeds as $seed) {
            $levelModel = $levels[$seed['level']];
            $classroom = Classroom::query()->updateOrCreate(
                ['code' => $seed['code']],
                [
                    'name' => $seed['name'],
                    'level_id' => $levelModel->id,
                    'tutor_id' => $seed['tutor'],
                    'academic_year' => '2026/2027',
                    'capacity' => 15,
                    'status' => ClassroomStatus::Active->value,
                    'description' => 'Kelas reguler Bahasa Inggris jenjang '.$seed['level'],
                ]
            );
            $classesByLevel[$seed['level']][] = $classroom;
        }

        $guardians = [];
        for ($g = 1; $g <= 10; $g++) {
            $guardianUser = User::query()->updateOrCreate(
                ['email' => "orangtua{$g}@bimbel.test"],
                [
                    'name' => "Orang Tua Contoh {$g}",
                    'password' => $password,
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );
            $guardianUser->syncRoles([RoleName::OrangTua->value]);

            $guardians[] = Guardian::query()->updateOrCreate(
                ['user_id' => $guardianUser->id],
                [
                    'phone' => '08130000'.str_pad((string) $g, 4, '0', STR_PAD_LEFT),
                    'occupation' => 'Wiraswasta',
                ]
            );
        }

        $levelDistribution = ['SD', 'SD', 'SMP', 'SMP', 'SMA'];
        for ($s = 1; $s <= 20; $s++) {
            $levelCode = $levelDistribution[($s - 1) % count($levelDistribution)];
            $levelModel = $levels[$levelCode];
            $gradeLabel = match ($levelCode) {
                'SD' => 'Kelas '.(($s % 6) + 1),
                'SMP' => 'Kelas '.(($s % 3) + 7),
                'SMA' => 'Kelas '.(($s % 3) + 10),
            };

            $studentUser = User::query()->updateOrCreate(
                ['email' => "siswa{$s}@bimbel.test"],
                [
                    'name' => "Siswa Contoh {$s}",
                    'password' => $password,
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );
            $studentUser->syncRoles([RoleName::Siswa->value]);

            $student = Student::query()->updateOrCreate(
                ['user_id' => $studentUser->id],
                [
                    'level_id' => $levelModel->id,
                    'student_code' => 'SIS-2026-'.str_pad((string) $s, 4, '0', STR_PAD_LEFT),
                    'grade_label' => $gradeLabel,
                    'school_name' => "{$levelCode}N {$s} Jakarta",
                    'birth_date' => now()->subYears(match ($levelCode) {
                        'SD' => 10,
                        'SMP' => 13,
                        'SMA' => 16,
                    })->toDateString(),
                    'status' => StudentStatus::Active->value,
                    'joined_at' => now()->subDays(25 - $s)->toDateString(),
                ]
            );

            $guardianIndex = (int) floor(($s - 1) / 2);
            $student->guardians()->sync([
                $guardians[$guardianIndex]->id => [
                    'relationship' => $s % 2 === 0 ? GuardianRelationship::Ibu->value : GuardianRelationship::Ayah->value,
                    'is_primary' => true,
                ],
            ]);

            $levelClasses = $classesByLevel[$levelCode];
            $targetClass = $levelClasses[$s % count($levelClasses)];

            Enrollment::query()->updateOrCreate(
                [
                    'student_id' => $student->id,
                    'class_id' => $targetClass->id,
                ],
                [
                    'enrolled_at' => now()->subDays(10)->toDateString(),
                    'status' => EnrollmentStatus::Active->value,
                ]
            );
        }
    }
}
