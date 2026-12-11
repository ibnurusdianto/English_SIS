<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\ClassSessionStatus;
use App\Enums\DayOfWeek;
use App\Enums\DeliveryMode;
use App\Enums\EnrollmentStatus;
use App\Enums\GradeCategory;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\ClassSession;
use App\Models\Grade;
use App\Models\GradeComponent;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class PhaseTwoDemoSeeder extends Seeder
{
    public function run(): void
    {
        $classes = Classroom::query()
            ->with(['enrollments' => fn ($q) => $q->where('status', EnrollmentStatus::Active->value)])
            ->orderBy('code')
            ->get();

        $days = [
            DayOfWeek::Senin,
            DayOfWeek::Selasa,
            DayOfWeek::Rabu,
            DayOfWeek::Kamis,
            DayOfWeek::Jumat,
            DayOfWeek::Sabtu,
        ];

        $rooms = ['Ruang A1', 'Ruang A2', 'Ruang B1', 'Ruang B2', 'Ruang C1', 'Zoom Room 1'];

        foreach ($classes as $index => $classroom) {
            $day = $days[$index % count($days)];
            $isOnline = $index === 5;

            $schedule = Schedule::query()->updateOrCreate(
                [
                    'class_id' => $classroom->id,
                    'day_of_week' => $day->value,
                    'start_time' => '15:00:00',
                ],
                [
                    'tutor_id' => $classroom->tutor_id,
                    'end_time' => '16:30:00',
                    'delivery_mode' => $isOnline ? DeliveryMode::Online->value : DeliveryMode::Offline->value,
                    'room' => $rooms[$index % count($rooms)],
                    'meeting_count' => 12,
                    'is_active' => true,
                ]
            );

            for ($m = 1; $m <= 2; $m++) {
                $sessionDate = now()->subWeeks(3 - $m)->toDateString();

                $session = ClassSession::query()->updateOrCreate(
                    [
                        'class_id' => $classroom->id,
                        'meeting_number' => $m,
                    ],
                    [
                        'schedule_id' => $schedule->id,
                        'tutor_id' => $classroom->tutor_id,
                        'session_date' => $sessionDate,
                        'start_time' => $schedule->start_time,
                        'end_time' => $schedule->end_time,
                        'delivery_mode' => $schedule->delivery_mode->value,
                        'room' => $schedule->room,
                        'topic' => "Pertemuan {$m}: Grammar & Speaking Practice",
                        'status' => ClassSessionStatus::Completed->value,
                    ]
                );

                foreach ($classroom->enrollments as $eIdx => $enrollment) {
                    $status = ($m === 2 && $eIdx % 5 === 4)
                        ? AttendanceStatus::Izin->value
                        : AttendanceStatus::Hadir->value;

                    Attendance::query()->updateOrCreate(
                        [
                            'class_session_id' => $session->id,
                            'student_id' => $enrollment->student_id,
                        ],
                        [
                            'status' => $status,
                            'recorded_at' => now(),
                        ]
                    );
                }
            }

            $components = [
                ['name' => 'Tugas 1 - Vocabulary', 'category' => GradeCategory::Tugas->value, 'weight' => 25, 'sort_order' => 1, 'days_ago' => 14],
                ['name' => 'Kuis 1 - Grammar', 'category' => GradeCategory::Kuis->value, 'weight' => 25, 'sort_order' => 2, 'days_ago' => 7],
                ['name' => 'UTS Tengah Periode', 'category' => GradeCategory::Uts->value, 'weight' => 50, 'sort_order' => 3, 'days_ago' => 2],
            ];

            foreach ($components as $comp) {
                $component = GradeComponent::query()->updateOrCreate(
                    [
                        'class_id' => $classroom->id,
                        'name' => $comp['name'],
                    ],
                    [
                        'category' => $comp['category'],
                        'weight' => $comp['weight'],
                        'max_score' => 100,
                        'assessed_at' => now()->subDays($comp['days_ago'])->toDateString(),
                        'sort_order' => $comp['sort_order'],
                    ]
                );

                foreach ($classroom->enrollments as $eIdx => $enrollment) {
                    $score = min(98, 76 + ($comp['sort_order'] * 4) + (($eIdx * 3) % 10));

                    Grade::query()->updateOrCreate(
                        [
                            'grade_component_id' => $component->id,
                            'student_id' => $enrollment->student_id,
                        ],
                        [
                            'score' => $score,
                            'graded_at' => now(),
                        ]
                    );
                }
            }
        }
    }
}
