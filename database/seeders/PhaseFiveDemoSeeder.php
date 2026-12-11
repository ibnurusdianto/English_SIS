<?php

namespace Database\Seeders;

use App\Enums\AnnouncementScope;
use App\Enums\BillType;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Enums\QuestionDifficulty;
use App\Enums\RoleName;
use App\Models\Announcement;
use App\Models\Badge;
use App\Models\Classroom;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\DiscussionPost;
use App\Models\DiscussionThread;
use App\Models\Invoice;
use App\Models\Level;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\TutorAttendance;
use App\Models\User;
use App\Models\VocabCard;
use App\Models\WeeklyMission;
use App\Services\GamificationService;
use Illuminate\Database\Seeder;

class PhaseFiveDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->role(RoleName::Admin->value)->first();
        $levels = Level::query()->pluck('id', 'code');

        Setting::setValue('gps_center_latitude', '-6.208763', 'attendance', 'Latitude pusat lokasi bimbel');
        Setting::setValue('gps_center_longitude', '106.845599', 'attendance', 'Longitude pusat lokasi bimbel');
        Setting::setValue('gps_allowed_radius_meters', '300', 'attendance', 'Radius maksimal presensi GPS tutor (meter)');
        Setting::setValue('gps_require_within_radius', 'true', 'attendance', 'Wajib berada di dalam radius lokasi');

        Student::query()->each(function (Student $student): void {
            if (empty($student->qr_token)) {
                $student->update([
                    'qr_token' => 'QR-'.strtoupper($student->student_code),
                    'rfid_code' => 'RFID-'.str_pad((string) $student->id, 6, '0', STR_PAD_LEFT),
                ]);
            }
        });

        $tutors = Tutor::query()->with('user')->get();
        foreach ($tutors as $tutor) {
            TutorAttendance::query()->firstOrCreate(
                [
                    'tutor_id' => $tutor->id,
                    'attendance_date' => now('Asia/Jakarta')->toDateString(),
                    'mode' => 'manual',
                ],
                [
                    'status' => 'hadir',
                    'check_in_at' => now('Asia/Jakarta')->setTime(8, 0),
                    'distance_meters' => 15,
                    'is_within_radius' => true,
                    'notes' => 'Hadir tepat waktu',
                    'recorded_by' => $admin?->id,
                ]
            );
        }

        ClassSession::query()->limit(3)->get()->each(function (ClassSession $session): void {
            if (empty($session->live_meeting_url)) {
                $session->update([
                    'live_meeting_url' => 'https://meet.jit.si/bimbel-english-sesi-'.$session->id,
                ]);
            }
        });

        $students = Student::query()->with(['user', 'level', 'enrollments.classroom'])->limit(6)->get();
        foreach ($students as $index => $student) {
            $classId = $student->enrollments->first()?->class_id;
            $invNumber = 'INV-202612-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
            $isPaid = $index < 2;
            $isPartial = $index === 2;
            $amount = 450000;
            $paid = $isPaid ? 450000 : ($isPartial ? 200000 : 0);

            $invoice = Invoice::query()->firstOrCreate(
                ['invoice_number' => $invNumber],
                [
                    'student_id' => $student->id,
                    'classroom_id' => $classId,
                    'bill_type' => BillType::Spp->value,
                    'title' => 'SPP Bulan Desember 2026',
                    'billing_period' => 'Desember 2026',
                    'amount' => $amount,
                    'paid_amount' => $paid,
                    'due_date' => now('Asia/Jakarta')->addDays($index === 3 ? -3 : 7)->toDateString(),
                    'status' => $isPaid
                        ? InvoiceStatus::Paid->value
                        : ($isPartial ? InvoiceStatus::Partial->value : InvoiceStatus::Unpaid->value),
                    'created_by' => $admin?->id,
                ]
            );

            if ($paid > 0 && $invoice->payments()->count() === 0) {
                Payment::query()->create([
                    'receipt_number' => 'KWT-202612-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'invoice_id' => $invoice->id,
                    'amount' => $paid,
                    'payment_method' => $isPaid ? PaymentMethod::Transfer->value : PaymentMethod::Cash->value,
                    'paid_at' => now('Asia/Jakarta'),
                    'notes' => 'Pembayaran SPP contoh',
                    'received_by' => $admin?->id,
                ]);
            }

            if ($index < 3) {
                ReportCard::query()->firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'period_label' => 'Semester Ganjil',
                        'academic_year' => '2026/2027',
                    ],
                    [
                        'classroom_id' => $classId,
                        'attendance_rate' => 92.5,
                        'average_grade' => 86.0,
                        'listening_score' => 88.0,
                        'speaking_score' => 84.0,
                        'reading_score' => 89.0,
                        'writing_score' => 83.0,
                        'tutor_comment' => 'Perkembangan kosakata dan kepercayaan diri berbicara sangat baik.',
                        'status' => 'published',
                        'published_at' => now('Asia/Jakarta'),
                        'created_by' => $admin?->id,
                    ]
                );
            }
        }

        Announcement::query()->firstOrCreate(
            ['title' => 'Jadwal Uji Kompetensi Bulanan'],
            [
                'body' => 'Evaluasi Listening & Speaking akan dilaksanakan minggu depan sesuai jadwal kelas masing-masing.',
                'target_scope' => AnnouncementScope::All->value,
                'is_pinned' => true,
                'is_published' => true,
                'published_at' => now('Asia/Jakarta'),
                'created_by' => $admin?->id,
            ]
        );

        $firstClassroom = Classroom::query()->first();
        if ($firstClassroom !== null) {
            Announcement::query()->firstOrCreate(
                ['title' => 'Persiapan Vocabulary Kelas '.$firstClassroom->name],
                [
                    'body' => 'Silakan pelajari 10 kartu vocabulary baru sebelum sesi berikutnya.',
                    'target_scope' => AnnouncementScope::ClassRoom->value,
                    'class_id' => $firstClassroom->id,
                    'is_pinned' => false,
                    'is_published' => true,
                    'published_at' => now('Asia/Jakarta'),
                    'created_by' => $admin?->id,
                ]
            );
        }

        $firstCourse = Course::query()->first();
        if ($firstCourse !== null && $admin !== null) {
            $thread = DiscussionThread::query()->firstOrCreate(
                ['course_id' => $firstCourse->id, 'title' => 'Tips Mudah Mengingat Tenses'],
                [
                    'user_id' => $admin->id,
                    'body' => 'Silakan bagikan catatan atau pertanyaan seputar materi grammar di topik ini.',
                    'is_pinned' => true,
                    'last_reply_at' => now('Asia/Jakarta'),
                ]
            );

            $firstStudentUser = $students->first()?->user;
            if ($firstStudentUser !== null && $thread->posts()->count() === 0) {
                DiscussionPost::query()->create([
                    'thread_id' => $thread->id,
                    'user_id' => $firstStudentUser->id,
                    'body' => 'Terima kasih, latihan soal membantu memahami perbedaan Simple Past dan Present Perfect.',
                ]);
            }
        }

        $badgeDefs = [
            ['code' => 'FIRST_STEPS', 'name' => 'Penjelajah Pemula', 'description' => 'Memulai aktivitas belajar pertama', 'icon' => 'bi-stars', 'color' => 'info', 'points_required' => 10, 'is_elementary_friendly' => true],
            ['code' => 'ACTIVE_LEARNER', 'name' => 'Pembelajar Rajin', 'description' => 'Mengumpulkan 100 poin belajar', 'icon' => 'bi-trophy', 'color' => 'warning', 'points_required' => 100, 'is_elementary_friendly' => true],
            ['code' => 'ENGLISH_MASTER', 'name' => 'Bintang Bahasa Inggris', 'description' => 'Mengumpulkan 250 poin belajar', 'icon' => 'bi-award', 'color' => 'success', 'points_required' => 250, 'is_elementary_friendly' => true],
        ];
        foreach ($badgeDefs as $badgeDef) {
            Badge::query()->firstOrCreate(['code' => $badgeDef['code']], $badgeDef);
        }

        WeeklyMission::query()->firstOrCreate(
            ['code' => 'WEEKLY_MATERIALS_3'],
            [
                'title' => 'Selesaikan 3 Materi Minggu Ini',
                'description' => 'Baca atau dengarkan 3 materi pembelajaran hingga selesai',
                'target_count' => 3,
                'metric_key' => 'materials_completed',
                'reward_points' => 50,
                'is_active' => true,
            ]
        );
        WeeklyMission::query()->firstOrCreate(
            ['code' => 'WEEKLY_VOCAB_5'],
            [
                'title' => 'Latihan 5 Kartu Vocabulary',
                'description' => 'Ulas minimal 5 kosakata pada modul Spaced Repetition',
                'target_count' => 5,
                'metric_key' => 'vocab_reviewed',
                'reward_points' => 40,
                'is_active' => true,
            ]
        );

        $gamification = app(GamificationService::class);
        foreach ($students as $idx => $student) {
            $gamification->awardPoints(
                $student,
                40 + ($idx * 25),
                'seed_bonus',
                $student->id,
                'Poin awal semester aktif'
            );
        }

        $vocabSamples = [
            ['level_id' => $levels['SD'] ?? null, 'word' => 'Apple', 'phonetic' => '/ˈæp.əl/', 'meaning_id' => 'Apel', 'example_sentence' => 'I eat a fresh red apple every morning.', 'difficulty' => QuestionDifficulty::Easy->value],
            ['level_id' => $levels['SD'] ?? null, 'word' => 'Library', 'phonetic' => '/ˈlaɪ.brer.i/', 'meaning_id' => 'Perpustakaan', 'example_sentence' => 'We read English storybooks in the library.', 'difficulty' => QuestionDifficulty::Easy->value],
            ['level_id' => $levels['SMP'] ?? null, 'word' => 'Confident', 'phonetic' => '/ˈkɒn.fɪ.dənt/', 'meaning_id' => 'Percaya diri', 'example_sentence' => 'She feels confident when speaking English in class.', 'difficulty' => QuestionDifficulty::Medium->value],
            ['level_id' => $levels['SMP'] ?? null, 'word' => 'Improve', 'phonetic' => '/ɪmˈpruːv/', 'meaning_id' => 'Meningkatkan', 'example_sentence' => 'Daily listening practice helps improve pronunciation.', 'difficulty' => QuestionDifficulty::Medium->value],
            ['level_id' => $levels['SMA'] ?? null, 'word' => 'Coherent', 'phonetic' => '/kəʊˈhɪə.rənt/', 'meaning_id' => 'Runtut / koheren', 'example_sentence' => 'Write a coherent essay with clear supporting arguments.', 'difficulty' => QuestionDifficulty::Hard->value],
            ['level_id' => $levels['SMA'] ?? null, 'word' => 'Persuasive', 'phonetic' => '/pəˈsweɪ.sɪv/', 'meaning_id' => 'Meyakinkan / persuasif', 'example_sentence' => 'He delivered a persuasive presentation on climate action.', 'difficulty' => QuestionDifficulty::Hard->value],
        ];

        foreach ($vocabSamples as $card) {
            VocabCard::query()->firstOrCreate(
                ['word' => $card['word'], 'level_id' => $card['level_id']],
                array_merge($card, ['created_by' => $admin?->id])
            );
        }
    }
}
