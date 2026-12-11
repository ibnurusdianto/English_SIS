<?php

use App\Enums\RoleName;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\ClassroomController as AdminClassroomController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TutorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WhatsAppController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Learning\AssignmentController as LearningAssignmentController;
use App\Http\Controllers\Learning\CourseController as LearningCourseController;
use App\Http\Controllers\Learning\DiscussionController;
use App\Http\Controllers\Learning\GamificationController;
use App\Http\Controllers\Learning\LearningAnalyticsController;
use App\Http\Controllers\Learning\LearningReportController;
use App\Http\Controllers\Learning\LiveClassController;
use App\Http\Controllers\Learning\PrivateLearningFileController;
use App\Http\Controllers\Learning\QuestionBankController;
use App\Http\Controllers\Learning\QuizController as LearningQuizController;
use App\Http\Controllers\Learning\VocabularyController;
use App\Http\Controllers\Library\AcquisitionController;
use App\Http\Controllers\Library\BookController;
use App\Http\Controllers\Library\BookReviewController;
use App\Http\Controllers\Library\DueReminderController;
use App\Http\Controllers\Library\FineController;
use App\Http\Controllers\Library\GuestbookController;
use App\Http\Controllers\Library\LibraryReportController;
use App\Http\Controllers\Library\LoanController;
use App\Http\Controllers\Library\MemberCardController;
use App\Http\Controllers\Library\MemberController;
use App\Http\Controllers\Library\MemberPortalController;
use App\Http\Controllers\Library\PublicCatalogController;
use App\Http\Controllers\Library\QrLabelController;
use App\Http\Controllers\Library\WeedingController;
use App\Http\Controllers\OrangTua\ChildController;
use App\Http\Controllers\OrangTua\DashboardController as OrangTuaDashboardController;
use App\Http\Controllers\OrangTua\PortalController as OrangTuaPortalController;
use App\Http\Controllers\OrangTua\RekapController as OrangTuaRekapController;
use App\Http\Controllers\PrivateFileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Rekap\AttendanceRecapController;
use App\Http\Controllers\Rekap\BillingController;
use App\Http\Controllers\Rekap\ClassSessionController;
use App\Http\Controllers\Rekap\GradeController;
use App\Http\Controllers\Rekap\QrAttendanceController;
use App\Http\Controllers\Rekap\ReportCardController;
use App\Http\Controllers\Rekap\TutorAttendanceController;
use App\Http\Controllers\Siswa\ClassroomController as SiswaClassroomController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\LearningController as SiswaLearningController;
use App\Http\Controllers\Siswa\RekapController as SiswaRekapController;
use App\Http\Controllers\Tutor\ClassroomController as TutorClassroomController;
use App\Http\Controllers\Tutor\DashboardController as TutorDashboardController;
use App\Http\Controllers\Tutor\ScheduleController as TutorScheduleController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request): RedirectResponse {
    if ($request->user() !== null) {
        return redirect()->to($request->user()->dashboardRoute());
    }

    return redirect()->route('login');
})->name('home');

Route::prefix('katalog')
    ->name('public.catalog.')
    ->middleware(['feature:library_public_catalog', 'throttle:public-catalog'])
    ->group(function (): void {
        Route::get('/', [PublicCatalogController::class, 'index'])->name('index');
        Route::get('{book}', [PublicCatalogController::class, 'show'])->name('show');
        Route::get('{book}/cover', [PublicCatalogController::class, 'cover'])->name('cover');
    });

Route::middleware(['feature:library_guestbook', 'throttle:guestbook'])->group(function (): void {
    Route::get('perpustakaan/buku-tamu', [GuestbookController::class, 'publicForm'])->name('library.guestbook.public');
    Route::post('perpustakaan/buku-tamu', [GuestbookController::class, 'store'])->name('library.guestbook.store');
});

Route::middleware('guest')->group(function (): void {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'reset'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('files/avatars/{user}', [PrivateFileController::class, 'avatar'])->name('files.avatar');

    Route::middleware('feature:editable_profile')->prefix('profile')->name('profile.')->group(function (): void {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('password', [ProfileController::class, 'updatePassword'])->name('password');
    });

    Route::middleware('feature:announcements')->prefix('announcements')->name('announcements.')->group(function (): void {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::post('{announcement}/pin', [AnnouncementController::class, 'togglePin'])->name('pin');
        Route::post('{announcement}/read', [AnnouncementController::class, 'markRead'])->name('read');
        Route::delete('{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:'.RoleName::Admin->value)
        ->group(function (): void {
            Route::get('dashboard', AdminDashboardController::class)->name('dashboard');

            Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
            Route::resource('users', UserController::class)->except(['show']);

            Route::resource('levels', LevelController::class)->except(['show']);
            Route::resource('tutors', TutorController::class)->except(['show']);
            Route::resource('guardians', GuardianController::class)->except(['show']);
            Route::resource('students', StudentController::class);
            Route::resource('classes', AdminClassroomController::class)
                ->parameters(['classes' => 'classroom']);
            Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store', 'update', 'destroy']);
            Route::resource('schedules', AdminScheduleController::class)->except(['show']);

            Route::prefix('imports')->name('imports.')->middleware('feature:student_excel_import')->group(function (): void {
                Route::get('/', [ImportController::class, 'index'])->name('index');
                Route::get('template/{type}', [ImportController::class, 'template'])->name('template');
                Route::post('/', [ImportController::class, 'store'])->name('store');
            });

            Route::get('activity-logs', [ActivityLogController::class, 'index'])
                ->middleware('feature:activity_log_viewer')
                ->name('activity-logs.index');

            Route::prefix('whatsapp')->name('whatsapp.')->middleware('feature:whatsapp_notifications')->group(function (): void {
                Route::get('/', [WhatsAppController::class, 'index'])->name('index');
                Route::post('send', [WhatsAppController::class, 'send'])->name('send');
            });

            Route::prefix('reports')->name('reports.')->group(function (): void {
                Route::get('/', [ReportController::class, 'index'])->name('index');
                Route::get('students/excel', [ReportController::class, 'studentsExcel'])->name('students.excel');
                Route::get('students/pdf', [ReportController::class, 'studentsPdf'])->name('students.pdf');
                Route::get('classes/excel', [ReportController::class, 'classesExcel'])->name('classes.excel');
                Route::get('classes/pdf', [ReportController::class, 'classesPdf'])->name('classes.pdf');
            });

            Route::prefix('backups')->name('backups.')->group(function (): void {
                Route::get('/', [BackupController::class, 'index'])->name('index');
                Route::post('run', [BackupController::class, 'run'])->name('run');
                Route::get('{filename}/download', [BackupController::class, 'download'])->name('download');
                Route::delete('{filename}', [BackupController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('settings')->name('settings.')->group(function (): void {
                Route::get('features', [SettingsController::class, 'features'])->name('features');
                Route::get('library', [SettingsController::class, 'library'])->name('library');
                Route::put('library', [SettingsController::class, 'updateLibrary'])->name('library.update');
                Route::put('attendance', [SettingsController::class, 'updateAttendance'])->name('attendance.update');
            });
        });

    Route::prefix('rekap')
        ->name('rekap.')
        ->group(function (): void {
            Route::get('students/{student}/qr', [QrAttendanceController::class, 'studentQrSvg'])
                ->middleware('feature:qr_rfid_attendance')
                ->name('students.qr');

            Route::get('billing/payments/{payment}/receipt', [BillingController::class, 'receiptPdf'])
                ->middleware('feature:billing_payments')
                ->name('billing.receipt');

            Route::get('report-cards/{reportCard}/pdf', [ReportCardController::class, 'downloadPdf'])
                ->middleware('feature:periodic_report_cards')
                ->name('report-cards.pdf');
        });

    Route::prefix('rekap')
        ->name('rekap.')
        ->middleware('role:'.RoleName::Admin->value.'|'.RoleName::Tutor->value)
        ->group(function (): void {
            Route::get('sessions', [ClassSessionController::class, 'index'])->name('sessions.index');
            Route::get('sessions/create', [ClassSessionController::class, 'create'])->name('sessions.create');
            Route::post('sessions', [ClassSessionController::class, 'store'])->name('sessions.store');
            Route::post('sessions/generate', [ClassSessionController::class, 'generate'])->name('sessions.generate');
            Route::get('sessions/{classSession}/edit', [ClassSessionController::class, 'edit'])->name('sessions.edit');
            Route::put('sessions/{classSession}', [ClassSessionController::class, 'update'])->name('sessions.update');
            Route::delete('sessions/{classSession}', [ClassSessionController::class, 'destroy'])->name('sessions.destroy');
            Route::get('sessions/{classSession}/attendance', [ClassSessionController::class, 'attendance'])->name('sessions.attendance');
            Route::post('sessions/{classSession}/attendance', [ClassSessionController::class, 'storeAttendance'])->name('sessions.attendance.store');

            Route::prefix('qr-attendance')->name('qr-attendance.')->middleware('feature:qr_rfid_attendance')->group(function (): void {
                Route::get('{classSession?}', [QrAttendanceController::class, 'index'])->name('index');
                Route::post('{classSession}/scan', [QrAttendanceController::class, 'scan'])->name('scan');
            });

            Route::prefix('tutor-attendances')->name('tutor-attendances.')->middleware('feature:tutor_attendance')->group(function (): void {
                Route::get('/', [TutorAttendanceController::class, 'index'])->name('index');
                Route::post('manual', [TutorAttendanceController::class, 'storeManual'])->name('manual');
                Route::post('selfie-gps', [TutorAttendanceController::class, 'storeSelfieGps'])
                    ->middleware('feature:tutor_selfie_gps')
                    ->name('selfie-gps');
                Route::get('{tutorAttendance}/selfie', [TutorAttendanceController::class, 'selfie'])
                    ->middleware('feature:tutor_selfie_gps')
                    ->name('selfie');
            });

            Route::prefix('report-cards')->name('report-cards.')->middleware('feature:periodic_report_cards')->group(function (): void {
                Route::get('/', [ReportCardController::class, 'index'])->name('index');
                Route::get('create', [ReportCardController::class, 'create'])->name('create');
                Route::post('/', [ReportCardController::class, 'store'])->name('store');
                Route::get('{reportCard}', [ReportCardController::class, 'show'])->name('show');
                Route::put('{reportCard}', [ReportCardController::class, 'update'])->name('update');
                Route::post('{reportCard}/publish', [ReportCardController::class, 'publish'])->name('publish');
            });

            Route::get('attendances/recap', [AttendanceRecapController::class, 'index'])->name('attendances.recap');
            Route::get('attendances/recap/excel', [AttendanceRecapController::class, 'exportExcel'])->name('attendances.excel');
            Route::get('attendances/recap/pdf', [AttendanceRecapController::class, 'exportPdf'])->name('attendances.pdf');

            Route::get('grades', [GradeController::class, 'index'])->name('grades.index');
            Route::post('grades/components', [GradeController::class, 'storeComponent'])->name('grades.components.store');
            Route::put('grades/components/{gradeComponent}', [GradeController::class, 'updateComponent'])->name('grades.components.update');
            Route::delete('grades/components/{gradeComponent}', [GradeController::class, 'destroyComponent'])->name('grades.components.destroy');
            Route::get('grades/components/{gradeComponent}/scores', [GradeController::class, 'scores'])->name('grades.scores');
            Route::post('grades/components/{gradeComponent}/scores', [GradeController::class, 'storeScores'])->name('grades.scores.store');
            Route::get('grades/students/{student}', [GradeController::class, 'studentStats'])->name('grades.student-stats');
            Route::get('grades/excel', [GradeController::class, 'exportExcel'])->name('grades.excel');
            Route::get('grades/pdf', [GradeController::class, 'exportPdf'])->name('grades.pdf');
        });

    Route::prefix('rekap/billing')
        ->name('rekap.billing.')
        ->middleware(['role:'.RoleName::Admin->value, 'feature:billing_payments'])
        ->group(function (): void {
            Route::get('/', [BillingController::class, 'index'])->name('index');
            Route::get('create', [BillingController::class, 'create'])->name('create');
            Route::post('/', [BillingController::class, 'store'])->name('store');
            Route::get('arrears', [BillingController::class, 'arrears'])->name('arrears');
            Route::get('arrears/pdf', [BillingController::class, 'arrearsPdf'])->name('arrears.pdf');
            Route::get('{invoice}', [BillingController::class, 'show'])->name('show');
            Route::post('{invoice}/pay', [BillingController::class, 'storePayment'])->name('pay');
            Route::post('{invoice}/cancel', [BillingController::class, 'cancel'])->name('cancel');
        });

    Route::prefix('tutor')
        ->name('tutor.')
        ->middleware('role:'.RoleName::Tutor->value)
        ->group(function (): void {
            Route::get('dashboard', TutorDashboardController::class)->name('dashboard');
            Route::get('classes', [TutorClassroomController::class, 'index'])->name('classes.index');
            Route::get('classes/{classroom}', [TutorClassroomController::class, 'show'])->name('classes.show');
            Route::get('schedules', [TutorScheduleController::class, 'index'])->name('schedules.index');
        });

    Route::prefix('siswa')
        ->name('siswa.')
        ->middleware('role:'.RoleName::Siswa->value)
        ->group(function (): void {
            Route::get('dashboard', SiswaDashboardController::class)->name('dashboard');
            Route::get('classes', [SiswaClassroomController::class, 'index'])->name('classes.index');
            Route::get('classes/{classroom}', [SiswaClassroomController::class, 'show'])->name('classes.show');
            Route::get('rekap', [SiswaRekapController::class, 'index'])->name('rekap.index');

            Route::prefix('learning')->name('learning.')->group(function (): void {
                Route::get('/', [SiswaLearningController::class, 'index'])->name('index');
                Route::get('courses/{course}', [SiswaLearningController::class, 'showCourse'])->name('courses.show');
                Route::post('materials/{material}/complete', [SiswaLearningController::class, 'completeMaterial'])->name('materials.complete');
                Route::post('quizzes/{quiz}/start', [SiswaLearningController::class, 'startQuiz'])->name('quizzes.start');
                Route::get('attempts/{attempt}', [SiswaLearningController::class, 'takeQuiz'])->name('quiz.take');
                Route::post('attempts/{attempt}/submit', [SiswaLearningController::class, 'submitQuiz'])->name('quiz.submit');
                Route::get('attempts/{attempt}/result', [SiswaLearningController::class, 'quizResult'])->name('quiz.result');
                Route::post('assignments/{assignment}/submit', [SiswaLearningController::class, 'submitAssignment'])->name('assignments.submit');
            });
        });

    Route::prefix('learning/files')->name('learning.files.')->group(function (): void {
        Route::get('materials/{material}/attachment', [PrivateLearningFileController::class, 'materialAttachment'])->name('material-attachment');
        Route::get('materials/{material}/preview', [PrivateLearningFileController::class, 'materialPreview'])
            ->middleware('feature:rich_media_uploads')
            ->name('material-preview');
        Route::get('materials/{material}/audio', [PrivateLearningFileController::class, 'materialAudio'])->name('material-audio');
        Route::get('questions/{question}/audio', [PrivateLearningFileController::class, 'questionAudio'])->name('question-audio');
        Route::get('assignments/{assignment}/attachment', [PrivateLearningFileController::class, 'assignmentAttachment'])->name('assignment-attachment');
        Route::get('submissions/{submission}/file', [PrivateLearningFileController::class, 'submissionFile'])->name('submission-file');
        Route::get('submissions/{submission}/recording', [PrivateLearningFileController::class, 'submissionRecording'])
            ->middleware('feature:speaking_recording')
            ->name('submission-recording');
    });

    Route::prefix('learning/discussions')
        ->name('learning.discussions.')
        ->middleware('feature:course_discussions')
        ->group(function (): void {
            Route::get('courses/{course}', [DiscussionController::class, 'index'])->name('index');
            Route::post('courses/{course}', [DiscussionController::class, 'storeThread'])->name('threads.store');
            Route::get('threads/{thread}', [DiscussionController::class, 'show'])->name('show');
            Route::post('threads/{thread}/posts', [DiscussionController::class, 'storePost'])->name('posts.store');
            Route::post('threads/{thread}/pin', [DiscussionController::class, 'togglePin'])->name('threads.pin');
            Route::post('threads/{thread}/lock', [DiscussionController::class, 'toggleLock'])->name('threads.lock');
            Route::post('posts/{post}/answer', [DiscussionController::class, 'markAnswer'])->name('posts.answer');
            Route::delete('threads/{thread}', [DiscussionController::class, 'destroyThread'])->name('threads.destroy');
        });

    Route::prefix('learning/live-classes')
        ->name('learning.live-classes.')
        ->middleware('feature:live_virtual_links')
        ->group(function (): void {
            Route::get('/', [LiveClassController::class, 'index'])->name('index');
            Route::put('{classSession}/link', [LiveClassController::class, 'updateLink'])->name('update-link');
        });

    Route::get('learning/gamification', [GamificationController::class, 'index'])
        ->middleware('feature:gamification')
        ->name('learning.gamification.index');

    Route::get('learning/leaderboard', [GamificationController::class, 'leaderboard'])
        ->middleware('feature:leaderboard')
        ->name('learning.gamification.leaderboard');

    Route::prefix('learning/vocabulary')
        ->name('learning.vocabulary.')
        ->middleware('feature:vocabulary_srs')
        ->group(function (): void {
            Route::get('/', [VocabularyController::class, 'index'])->name('index');
            Route::post('/', [VocabularyController::class, 'store'])->name('store');
            Route::delete('{vocabCard}', [VocabularyController::class, 'destroy'])->name('destroy');
            Route::post('{vocabCard}/review', [VocabularyController::class, 'review'])->name('review');
        });

    Route::prefix('learning')
        ->name('learning.')
        ->middleware('role:'.RoleName::Admin->value.'|'.RoleName::Tutor->value)
        ->group(function (): void {
            Route::get('courses', [LearningCourseController::class, 'index'])->name('courses.index');
            Route::get('courses/create', [LearningCourseController::class, 'create'])->name('courses.create');
            Route::post('courses', [LearningCourseController::class, 'store'])->name('courses.store');
            Route::get('courses/{course}', [LearningCourseController::class, 'show'])->name('courses.show');
            Route::get('courses/{course}/edit', [LearningCourseController::class, 'edit'])->name('courses.edit');
            Route::put('courses/{course}', [LearningCourseController::class, 'update'])->name('courses.update');
            Route::delete('courses/{course}', [LearningCourseController::class, 'destroy'])->name('courses.destroy');

            Route::post('courses/{course}/modules', [LearningCourseController::class, 'storeModule'])->name('modules.store');
            Route::put('modules/{module}', [LearningCourseController::class, 'updateModule'])->name('modules.update');
            Route::delete('modules/{module}', [LearningCourseController::class, 'destroyModule'])->name('modules.destroy');
            Route::post('courses/{course}/modules/reorder', [LearningCourseController::class, 'reorderModules'])->name('modules.reorder');

            Route::post('modules/{module}/materials', [LearningCourseController::class, 'storeMaterial'])->name('materials.store');
            Route::get('materials/{material}/edit', [LearningCourseController::class, 'editMaterial'])->name('materials.edit');
            Route::put('materials/{material}', [LearningCourseController::class, 'updateMaterial'])->name('materials.update');
            Route::delete('materials/{material}', [LearningCourseController::class, 'destroyMaterial'])->name('materials.destroy');
            Route::post('modules/{module}/materials/reorder', [LearningCourseController::class, 'reorderMaterials'])->name('materials.reorder');

            Route::post('courses/{course}/questions', [QuestionBankController::class, 'store'])->name('questions.store');
            Route::delete('questions/{question}', [QuestionBankController::class, 'destroy'])->name('questions.destroy');

            Route::post('courses/{course}/quizzes', [LearningQuizController::class, 'store'])->name('quizzes.store');
            Route::get('quizzes/{quiz}', [LearningQuizController::class, 'show'])->name('quizzes.show');
            Route::delete('quizzes/{quiz}', [LearningQuizController::class, 'destroy'])->name('quizzes.destroy');

            Route::post('courses/{course}/assignments', [LearningAssignmentController::class, 'store'])->name('assignments.store');
            Route::get('assignments/{assignment}/submissions', [LearningAssignmentController::class, 'submissions'])->name('assignments.submissions');
            Route::post('submissions/{submission}/grade', [LearningAssignmentController::class, 'gradeSubmission'])->name('submissions.grade');
            Route::post('submissions/{submission}/ai-assess', [LearningAssignmentController::class, 'aiAssessSubmission'])
                ->middleware('feature:ai_speaking_assessment')
                ->name('assignments.ai-assess');
            Route::delete('assignments/{assignment}', [LearningAssignmentController::class, 'destroy'])->name('assignments.destroy');

            Route::get('analytics', [LearningAnalyticsController::class, 'index'])
                ->middleware('feature:learning_analytics')
                ->name('analytics.index');

            Route::get('reports', [LearningReportController::class, 'index'])->name('reports.index');
            Route::get('reports/excel', [LearningReportController::class, 'exportExcel'])->name('reports.excel');
            Route::get('reports/pdf', [LearningReportController::class, 'exportPdf'])->name('reports.pdf');
            Route::get('reports/students/{student}/skills', [LearningReportController::class, 'studentSkills'])->name('reports.student-skills');
        });

    Route::prefix('library')
        ->name('library.')
        ->middleware('role:'.RoleName::Admin->value.'|'.RoleName::Tutor->value.'|'.RoleName::Siswa->value)
        ->group(function (): void {
            Route::get('catalog', [MemberPortalController::class, 'catalog'])->name('catalog');
            Route::get('recommendations', [MemberPortalController::class, 'recommendations'])
                ->middleware('feature:library_recommendations')
                ->name('recommendations');
            Route::get('my-loans', [MemberPortalController::class, 'myLoans'])->name('my-loans');
            Route::get('books/{book}/cover', [BookController::class, 'cover'])->name('books.cover');

            Route::post('books/{book}/reviews', [BookReviewController::class, 'store'])
                ->middleware('feature:library_reviews')
                ->name('reviews.store');

            Route::middleware('feature:library_acquisitions')->group(function (): void {
                Route::get('acquisitions/request', [AcquisitionController::class, 'requestForm'])->name('acquisitions.request');
                Route::post('acquisitions', [AcquisitionController::class, 'store'])->name('acquisitions.store');
            });
        });

    Route::post('notifications/{id}/read', function (Request $request, string $id): RedirectResponse {
        $notification = $request->user()?->notifications()->where('id', $id)->first();
        $notification?->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    })->name('notifications.read');

    Route::prefix('library')
        ->name('library.')
        ->middleware('role:'.RoleName::Admin->value)
        ->group(function (): void {
            Route::resource('books', BookController::class);
            Route::resource('members', MemberController::class);

            Route::get('loans', [LoanController::class, 'index'])->name('loans.index');
            Route::get('loans/create', [LoanController::class, 'create'])->name('loans.create');
            Route::post('loans', [LoanController::class, 'store'])->name('loans.store');
            Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
            Route::post('loans/{loan}/renew', [LoanController::class, 'renew'])->name('loans.renew');

            Route::prefix('fines')->name('fines.')->middleware('feature:library_fines')->group(function (): void {
                Route::get('/', [FineController::class, 'index'])->name('index');
                Route::post('sync-running', [FineController::class, 'syncRunning'])->name('sync-running');
                Route::post('{fine}/pay', [FineController::class, 'pay'])->name('pay');
                Route::post('{fine}/waive', [FineController::class, 'waive'])->name('waive');
                Route::post('holidays', [FineController::class, 'storeHoliday'])->name('holidays.store');
                Route::delete('holidays/{holiday}', [FineController::class, 'destroyHoliday'])->name('holidays.destroy');
            });

            Route::prefix('qr-labels')->name('qr-labels.')->middleware('feature:library_qr_labels')->group(function (): void {
                Route::get('/', [QrLabelController::class, 'index'])->name('index');
                Route::post('print', [QrLabelController::class, 'print'])->name('print');
            });

            Route::middleware('feature:library_member_cards')->group(function (): void {
                Route::get('members/{member}/card', [MemberCardController::class, 'show'])->name('members.card');
                Route::post('members/cards-batch', [MemberCardController::class, 'batch'])->name('members.cards-batch');
            });

            Route::prefix('reviews')->name('reviews.')->middleware('feature:library_reviews')->group(function (): void {
                Route::get('/', [BookReviewController::class, 'index'])->name('index');
                Route::post('{review}/approve', [BookReviewController::class, 'approve'])->name('approve');
                Route::post('{review}/reject', [BookReviewController::class, 'reject'])->name('reject');
            });

            Route::prefix('reminders')->name('reminders.')->middleware('feature:library_due_reminders')->group(function (): void {
                Route::get('/', [DueReminderController::class, 'index'])->name('index');
                Route::post('run', [DueReminderController::class, 'runBatch'])->name('run');
                Route::post('{loan}/send', [DueReminderController::class, 'sendManual'])->name('send');
            });

            Route::prefix('acquisitions')->name('acquisitions.')->middleware('feature:library_acquisitions')->group(function (): void {
                Route::get('/', [AcquisitionController::class, 'index'])->name('index');
                Route::post('{acquisition}/transition', [AcquisitionController::class, 'transition'])->name('transition');
                Route::get('excel', [AcquisitionController::class, 'exportExcel'])->name('excel');
                Route::get('pdf', [AcquisitionController::class, 'exportPdf'])->name('pdf');
            });

            Route::prefix('guestbook')->name('guestbook.')->middleware('feature:library_guestbook')->group(function (): void {
                Route::get('/', [GuestbookController::class, 'index'])->name('index');
                Route::get('excel', [GuestbookController::class, 'exportExcel'])->name('excel');
            });

            Route::prefix('weedings')->name('weedings.')->middleware('feature:library_weeding')->group(function (): void {
                Route::get('/', [WeedingController::class, 'index'])->name('index');
                Route::post('/', [WeedingController::class, 'store'])->name('store');
                Route::get('pdf', [WeedingController::class, 'exportPdf'])->name('pdf');
            });

            Route::prefix('reports')->name('reports.')->group(function (): void {
                Route::get('/', [LibraryReportController::class, 'index'])->name('index');
                Route::get('books/excel', [LibraryReportController::class, 'booksExcel'])->name('books.excel');
                Route::get('books/pdf', [LibraryReportController::class, 'booksPdf'])->name('books.pdf');
                Route::get('members/excel', [LibraryReportController::class, 'membersExcel'])->name('members.excel');
                Route::get('members/pdf', [LibraryReportController::class, 'membersPdf'])->name('members.pdf');
                Route::get('loans/excel', [LibraryReportController::class, 'loansExcel'])->name('loans.excel');
                Route::get('loans/pdf', [LibraryReportController::class, 'loansPdf'])->name('loans.pdf');
            });
        });

    Route::prefix('orangtua')
        ->name('orangtua.')
        ->middleware('role:'.RoleName::OrangTua->value)
        ->group(function (): void {
            Route::get('dashboard', OrangTuaDashboardController::class)->name('dashboard');
            Route::get('children', [ChildController::class, 'index'])->name('children.index');
            Route::get('children/{student}', [ChildController::class, 'show'])->name('children.show');
            Route::get('children/{student}/rekap', [OrangTuaRekapController::class, 'show'])->name('children.rekap');

            Route::middleware('feature:guardian_portal_extended')->group(function (): void {
                Route::get('billing', [OrangTuaPortalController::class, 'billing'])
                    ->middleware('feature:billing_payments')
                    ->name('billing');
                Route::get('report-cards', [OrangTuaPortalController::class, 'reportCards'])
                    ->middleware('feature:periodic_report_cards')
                    ->name('report-cards');
            });
        });
});
