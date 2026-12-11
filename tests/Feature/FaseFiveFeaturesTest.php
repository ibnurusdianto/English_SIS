<?php

use App\Contracts\AiSpeakingAssessor;
use App\Contracts\NotificationChannel;
use App\Enums\AttendanceStatus;
use App\Enums\BillType;
use App\Enums\DeliveryMode;
use App\Enums\EnrollmentStatus;
use App\Enums\InvoiceStatus;
use App\Enums\MaterialType;
use App\Enums\PaymentMethod;
use App\Enums\QuestionDifficulty;
use App\Enums\RoleName;
use App\Jobs\SendWhatsAppMessageJob;
use App\Models\Assignment;
use App\Models\Book;
use App\Models\Classroom;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\Invoice;
use App\Models\Level;
use App\Models\Material;
use App\Models\Module;
use App\Models\ReportCard;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Submission;
use App\Models\Tutor;
use App\Models\User;
use App\Models\VocabCard;
use App\Models\WhatsAppLog;
use App\Services\Notifications\WhatsAppBroadcastChannel;
use App\Services\NullAiSpeakingAssessor;
use Database\Seeders\LevelSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

beforeEach(function (): void {
    $this->seed(RolePermissionSeeder::class);
    $this->seed(LevelSeeder::class);
    Storage::fake('local');
});

function makeAdmin(): User
{
    $user = User::factory()->create(['email' => 'admin-f5@test.local']);
    $user->assignRole(RoleName::Admin->value);

    return $user;
}

function makeTutorProfile(): Tutor
{
    $user = User::factory()->create(['email' => 'tutor-f5-'.uniqid().'@test.local']);
    $user->assignRole(RoleName::Tutor->value);

    return Tutor::query()->create([
        'user_id' => $user->id,
        'employee_code' => 'TUT-'.strtoupper(uniqid()),
        'is_active' => true,
    ]);
}

function makeStudentProfile(string $levelCode = 'SMP'): Student
{
    $level = Level::query()->where('code', $levelCode)->firstOrFail();
    $user = User::factory()->create(['email' => 'siswa-f5-'.uniqid().'@test.local']);
    $user->assignRole(RoleName::Siswa->value);

    return Student::query()->create([
        'user_id' => $user->id,
        'level_id' => $level->id,
        'student_code' => 'SIS-'.strtoupper(uniqid()),
        'rfid_code' => 'RFID-'.strtoupper(uniqid()),
        'status' => 'active',
    ]);
}

test('all 30 feature flags default to true and status page renders all as active without hardcoded values', function (): void {
    $flags = config('features');

    expect($flags)->toBeArray()->toHaveCount(30);
    foreach ($flags as $key => $value) {
        expect($value)->toBeTrue("Expected config/features.php key '{$key}' to be true");
    }

    $admin = makeAdmin();

    actingAs($admin)
        ->get(route('admin.settings.features'))
        ->assertOk()
        ->assertSee('Aktif (true)')
        ->assertDontSee('Nonaktif (false)');
});

test('feature middleware returns 200 when active and 404 when disabled across optional modules', function (): void {
    $admin = makeAdmin();

    $gatedRoutes = [
        'student_excel_import' => route('admin.imports.index'),
        'editable_profile' => route('profile.edit'),
        'whatsapp_notifications' => route('admin.whatsapp.index'),
        'activity_log_viewer' => route('admin.activity-logs.index'),
        'tutor_attendance' => route('rekap.tutor-attendances.index'),
        'qr_rfid_attendance' => route('rekap.qr-attendance.index'),
        'billing_payments' => route('rekap.billing.index'),
        'periodic_report_cards' => route('rekap.report-cards.index'),
        'learning_analytics' => route('learning.analytics.index'),
        'announcements' => route('announcements.index'),
        'gamification' => route('learning.gamification.index'),
        'leaderboard' => route('learning.gamification.leaderboard'),
        'vocabulary_srs' => route('learning.vocabulary.index'),
        'live_virtual_links' => route('learning.live-classes.index'),
        'library_recommendations' => route('library.recommendations'),
    ];

    foreach ($gatedRoutes as $flag => $url) {
        Config::set("features.{$flag}", true);
        actingAs($admin)->get($url)->assertOk();

        Config::set("features.{$flag}", false);
        actingAs($admin)->get($url)->assertNotFound();
    }
});

test('profile editing updates avatar, email, and password safely', function (): void {
    $student = makeStudentProfile('SMP');

    actingAs($student->user)
        ->put(route('profile.update'), [
            'name' => 'Nama Baru Siswa',
            'email' => 'baru-siswa@test.local',
            'avatar' => UploadedFile::fake()->image('avatar.jpg', 120, 120),
        ])
        ->assertRedirect();

    $student->user->refresh();
    expect($student->user->name)->toBe('Nama Baru Siswa')
        ->and($student->user->email)->toBe('baru-siswa@test.local')
        ->and($student->user->avatar_path)->not->toBeNull();

    actingAs($student->user)
        ->get(route('files.avatar', $student->user))
        ->assertOk();

    actingAs($student->user)
        ->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])
        ->assertRedirect();
});

test('excel import imports valid student rows and logs errors for invalid rows', function (): void {
    $admin = makeAdmin();

    $csvContent = implode("\n", [
        'nama,email,kata_sandi,jenjang_kode,kode_siswa,kelas_sekolah,asal_sekolah,tanggal_lahir,nama_orang_tua,email_orang_tua,hp_orang_tua',
        'Rina Impor,rina.impor@test.local,password123,SD,SIS-IMP-01,Kelas 5A,SDN 1,2015-03-10,Ibu Rina,ibu.rina@test.local,0812345000',
        'Baris Gagal,bukan-email,123,INVALID,,,,,,,,',
    ]);

    $csvFile = UploadedFile::fake()->createWithContent('students.csv', $csvContent);

    actingAs($admin)
        ->post(route('admin.imports.store'), [
            'type' => 'students',
            'file' => $csvFile,
        ])
        ->assertRedirect()
        ->assertSessionHas('import_report', function (array $report): bool {
            return $report['imported'] === 1 && $report['skipped'] === 1 && count($report['errors']) === 1;
        });

    expect(Student::query()->where('student_code', 'SIS-IMP-01')->exists())->toBeTrue();
});

test('whatsapp notification queues job safely on log driver and records whatsapp log', function (): void {
    Queue::fake();
    $admin = makeAdmin();

    actingAs($admin)
        ->post(route('admin.whatsapp.send'), [
            'recipient' => '081234567890',
            'message' => 'Pengingat jadwal kelas Bahasa Inggris besok pukul 15.00 WIB.',
        ])
        ->assertRedirect();

    $log = WhatsAppLog::query()->first();
    expect($log)->not->toBeNull()
        ->and($log->driver)->toBe('log')
        ->and($log->status)->toBe('queued');

    Queue::assertPushed(SendWhatsAppMessageJob::class);

    $broadcast = app(WhatsAppBroadcastChannel::class);
    $fakeNotification = new class extends Notification
    {
        public function toWhatsApp(object $notifiable): array
        {
            return ['recipient' => '0812000000', 'message' => 'Uji channel otomatis', 'context' => []];
        }
    };

    Config::set('features.whatsapp_notifications', false);
    $broadcast->send($admin, $fakeNotification);
    expect(WhatsAppLog::query()->where('recipient', '0812000000')->exists())->toBeFalse();

    Config::set('features.whatsapp_notifications', true);
    app()->make(NotificationChannel::class);
    $broadcast->send($admin, $fakeNotification);
    expect(WhatsAppLog::query()->where('recipient', '0812000000')->where('status', 'sent')->exists())->toBeTrue();
});

test('tutor selfie gps enforces configured campus radius and rejects distant coordinates', function (): void {
    $tutor = makeTutorProfile();

    Setting::setValue('gps_center_latitude', '-6.208763', 'attendance');
    Setting::setValue('gps_center_longitude', '106.845599', 'attendance');
    Setting::setValue('gps_allowed_radius_meters', '200', 'attendance');
    Setting::setValue('gps_require_within_radius', 'true', 'attendance');

    actingAs($tutor->user)
        ->post(route('rekap.tutor-attendances.selfie-gps'), [
            'latitude' => -6.208800,
            'longitude' => 106.845620,
            'selfie' => UploadedFile::fake()->image('selfie-ok.jpg'),
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    actingAs($tutor->user)
        ->post(route('rekap.tutor-attendances.selfie-gps'), [
            'latitude' => -6.300000,
            'longitude' => 106.950000,
            'selfie' => UploadedFile::fake()->image('selfie-far.jpg'),
        ])
        ->assertSessionHasErrors('latitude');
});

test('qr and rfid attendance scanner records enrolled student hadir for session', function (): void {
    $tutor = makeTutorProfile();
    $student = makeStudentProfile('SMP');
    $classroom = Classroom::factory()->create([
        'level_id' => $student->level_id,
        'tutor_id' => $tutor->id,
    ]);
    Enrollment::query()->create([
        'student_id' => $student->id,
        'class_id' => $classroom->id,
        'enrolled_at' => now()->toDateString(),
        'status' => EnrollmentStatus::Active->value,
    ]);
    $session = ClassSession::query()->create([
        'class_id' => $classroom->id,
        'tutor_id' => $tutor->id,
        'session_date' => now()->toDateString(),
        'start_time' => '15:00',
        'end_time' => '16:30',
        'delivery_mode' => DeliveryMode::Offline->value,
        'status' => 'scheduled',
    ]);

    actingAs($tutor->user)
        ->post(route('rekap.qr-attendance.scan', $session), [
            'code' => $student->qr_token,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('attendances', [
        'class_session_id' => $session->id,
        'student_id' => $student->id,
        'status' => AttendanceStatus::Hadir->value,
    ]);
});

test('billing supports invoice creation, partial payment, paid status, and pdf receipt generation', function (): void {
    $admin = makeAdmin();
    $student = makeStudentProfile('SMA');

    actingAs($admin)
        ->post(route('rekap.billing.store'), [
            'student_id' => $student->id,
            'bill_type' => BillType::Spp->value,
            'title' => 'SPP Januari 2027',
            'amount' => 500000,
            'due_date' => now()->addDays(7)->toDateString(),
        ])
        ->assertRedirect();

    $invoice = Invoice::query()->firstOrFail();

    actingAs($admin)
        ->post(route('rekap.billing.pay', $invoice), [
            'amount' => 200000,
            'payment_method' => PaymentMethod::Cash->value,
        ])
        ->assertRedirect();

    $invoice->refresh();
    expect($invoice->status)->toBe(InvoiceStatus::Partial)
        ->and($invoice->paid_amount)->toBe(200000);

    actingAs($admin)
        ->post(route('rekap.billing.pay', $invoice), [
            'amount' => 300000,
            'payment_method' => PaymentMethod::Transfer->value,
        ])
        ->assertRedirect();

    $invoice->refresh();
    expect($invoice->status)->toBe(InvoiceStatus::Paid)
        ->and($invoice->paid_amount)->toBe(500000);

    $payment = $invoice->payments()->firstOrFail();

    $receiptResp = actingAs($student->user)->get(route('rekap.billing.receipt', $payment));
    $receiptResp->assertOk();
    expect($receiptResp->headers->get('content-type'))->toContain('application/pdf');
});

test('guardian portal restricts report card access until published and streams pdf', function (): void {
    $admin = makeAdmin();
    $student = makeStudentProfile('SMP');
    $guardianUser = User::factory()->create(['email' => 'ortu-f5@test.local']);
    $guardianUser->assignRole(RoleName::OrangTua->value);
    $guardian = Guardian::query()->create(['user_id' => $guardianUser->id, 'phone' => '081299990000']);
    $guardian->students()->attach($student->id, ['relationship' => 'wali', 'is_primary' => true]);

    $otherStudent = makeStudentProfile('SMP');
    $classroom = Classroom::factory()->create(['level_id' => $student->level_id]);

    actingAs($admin)
        ->post(route('rekap.report-cards.store'), [
            'student_id' => $student->id,
            'classroom_id' => $classroom->id,
            'period_label' => 'Triwulan 1',
            'academic_year' => '2026/2027',
            'tutor_comment' => 'Bagus sekali.',
            'publish' => 0,
        ])
        ->assertRedirect();

    $reportCard = ReportCard::query()->firstOrFail();

    actingAs($guardianUser)->get(route('rekap.report-cards.pdf', $reportCard))->assertForbidden();

    actingAs($admin)->post(route('rekap.report-cards.publish', $reportCard))->assertRedirect();

    $pdfResp = actingAs($guardianUser)->get(route('rekap.report-cards.pdf', $reportCard));
    $pdfResp->assertOk();
    expect($pdfResp->headers->get('content-type'))->toContain('application/pdf');

    actingAs($guardianUser)->get(route('orangtua.report-cards'))->assertOk()->assertSee('Triwulan 1');
    actingAs($guardianUser)->get(route('orangtua.children.rekap', $otherStudent))->assertForbidden();
});

test('gamification awards points and hides leaderboard strictly for sd students while allowing smp students', function (): void {
    $sdStudent = makeStudentProfile('SD');
    $smpStudent = makeStudentProfile('SMP');
    $tutor = makeTutorProfile();

    $smpClass = Classroom::factory()->create(['level_id' => $smpStudent->level_id, 'tutor_id' => $tutor->id]);
    Enrollment::query()->create([
        'student_id' => $smpStudent->id,
        'class_id' => $smpClass->id,
        'enrolled_at' => now()->toDateString(),
        'status' => EnrollmentStatus::Active->value,
    ]);
    $course = Course::factory()->create(['class_id' => $smpClass->id, 'is_published' => true]);
    $module = Module::factory()->create(['course_id' => $course->id, 'is_published' => true]);
    $material = Material::factory()->create([
        'module_id' => $module->id,
        'type' => MaterialType::Video->value,
        'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'is_published' => true,
    ]);

    actingAs($smpStudent->user)
        ->post(route('siswa.learning.materials.complete', $material), ['time_spent_seconds' => 95])
        ->assertRedirect();

    expect($smpStudent->gamificationProfile()->value('total_points'))->toBe(15);

    actingAs($sdStudent->user)->get(route('learning.gamification.index'))->assertOk();
    actingAs($sdStudent->user)->get(route('learning.gamification.leaderboard'))->assertForbidden();

    actingAs($smpStudent->user)
        ->get(route('learning.gamification.leaderboard'))
        ->assertOk()
        ->assertSee($smpStudent->user->name)
        ->assertDontSee($sdStudent->user->name);
});

test('vocabulary srs schedules review interval and speaking ai stub requires manual grading safely', function (): void {
    $tutor = makeTutorProfile();
    $student = makeStudentProfile('SMP');
    $otherStudent = makeStudentProfile('SMP');

    $classroom = Classroom::factory()->create(['level_id' => $student->level_id, 'tutor_id' => $tutor->id]);
    Enrollment::query()->create([
        'student_id' => $student->id,
        'class_id' => $classroom->id,
        'enrolled_at' => now()->toDateString(),
        'status' => EnrollmentStatus::Active->value,
    ]);

    $card = VocabCard::query()->create([
        'level_id' => $student->level_id,
        'word' => 'Articulate',
        'phonetic' => '/ɑːˈtɪk.jə.lət/',
        'meaning_id' => 'Jelas dan fasih',
        'difficulty' => QuestionDifficulty::Medium->value,
    ]);

    actingAs($student->user)
        ->post(route('learning.vocabulary.review', $card), ['quality' => 5])
        ->assertRedirect();

    $this->assertDatabaseHas('vocab_progress', [
        'student_id' => $student->id,
        'vocab_card_id' => $card->id,
        'repetition' => 1,
        'interval_days' => 1,
    ]);

    $course = Course::factory()->create(['class_id' => $classroom->id, 'is_published' => true]);
    $assignment = Assignment::factory()->create([
        'course_id' => $course->id,
        'skill' => 'speaking',
        'is_published' => true,
    ]);

    actingAs($student->user)
        ->post(route('siswa.learning.assignments.submit', $assignment), [
            'audio_recording' => UploadedFile::fake()->createWithContent('speak.webm', "\x1a\x45\xdf\xa3".str_repeat("\x00", 128)),
        ])
        ->assertRedirect();

    $submission = Submission::query()->where('assignment_id', $assignment->id)->where('student_id', $student->id)->firstOrFail();

    actingAs($otherStudent->user)->get(route('learning.files.submission-recording', $submission))->assertForbidden();
    actingAs($tutor->user)->get(route('learning.files.submission-recording', $submission))->assertOk();

    $assessor = app(AiSpeakingAssessor::class);
    expect($assessor)->toBeInstanceOf(NullAiSpeakingAssessor::class)
        ->and($assessor->isConfigured())->toBeFalse();

    actingAs($tutor->user)
        ->post(route('learning.assignments.ai-assess', $submission))
        ->assertRedirect();

    $submission->refresh();
    expect($submission->ai_assessment_status)->toBe('manual_required');
});

test('discussion forum, announcements, live classes, learning analytics, and library recommendations work cleanly', function (): void {
    $admin = makeAdmin();
    $tutor = makeTutorProfile();
    $student = makeStudentProfile('SMA');
    $classroom = Classroom::factory()->create(['level_id' => $student->level_id, 'tutor_id' => $tutor->id]);
    Enrollment::query()->create([
        'student_id' => $student->id,
        'class_id' => $classroom->id,
        'enrolled_at' => now()->toDateString(),
        'status' => EnrollmentStatus::Active->value,
    ]);

    $course = Course::factory()->create(['class_id' => $classroom->id, 'is_published' => true]);

    actingAs($student->user)
        ->post(route('learning.discussions.threads.store', $course), [
            'title' => 'Tanya Grammar Unit 2',
            'body' => 'Kapan kita memakai Past Perfect?',
        ])
        ->assertRedirect();

    actingAs($admin)
        ->post(route('announcements.store'), [
            'title' => 'Info Ujian SMA',
            'body' => 'Ujian speaking berlangsung pekan ini.',
            'target_scope' => 'level',
            'level_id' => $student->level_id,
            'is_pinned' => 1,
        ])
        ->assertRedirect();

    actingAs($student->user)
        ->get(route('announcements.index'))
        ->assertOk()
        ->assertSee('Info Ujian SMA');

    actingAs($tutor->user)->get(route('learning.analytics.index'))->assertOk();
    actingAs($tutor->user)->get(route('learning.live-classes.index'))->assertOk();

    Book::factory()->create([
        'title' => 'Academic Writing SMA',
        'reading_level' => 'SMA',
        'available_stock' => 2,
        'rating_avg' => 4.8,
        'rating_count' => 10,
    ]);

    actingAs($student->user)
        ->get(route('library.recommendations'))
        ->assertOk()
        ->assertSee('Academic Writing SMA');
});
