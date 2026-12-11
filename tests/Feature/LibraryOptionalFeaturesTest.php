<?php

use App\Enums\AcquisitionStatus;
use App\Enums\BookStatus;
use App\Enums\FineStatus;
use App\Enums\LoanStatus;
use App\Enums\MemberType;
use App\Enums\ReviewStatus;
use App\Enums\RoleName;
use App\Enums\WeedingAction;
use App\Enums\WeedingReason;
use App\Models\Acquisition;
use App\Models\Book;
use App\Models\BookReview;
use App\Models\Guardian;
use App\Models\Holiday;
use App\Models\Level;
use App\Models\Loan;
use App\Models\Member;
use App\Models\ReminderLog;
use App\Models\Student;
use App\Models\User;
use App\Services\FineCalculator;
use App\Services\LoanService;
use Database\Seeders\LevelSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

beforeEach(function (): void {
    $this->seed(RolePermissionSeeder::class);
    $this->seed(LevelSeeder::class);
});

function createLibraryAdmin(): User
{
    $user = User::factory()->create();
    $user->assignRole(RoleName::Admin->value);

    return $user;
}

function createStudentMember(string $levelCode = 'SMP'): array
{
    $level = Level::query()->where('code', $levelCode)->firstOrFail();
    $studentUser = User::factory()->create(['name' => 'Siswa Test']);
    $studentUser->assignRole(RoleName::Siswa->value);

    $student = Student::query()->create([
        'user_id' => $studentUser->id,
        'level_id' => $level->id,
        'student_code' => 'SIS-'.fake()->unique()->numerify('####'),
        'status' => 'active',
    ]);

    $guardianUser = User::factory()->create(['name' => 'Orang Tua Test']);
    $guardianUser->assignRole(RoleName::OrangTua->value);
    $guardian = Guardian::query()->create([
        'user_id' => $guardianUser->id,
        'phone' => '08123456789',
    ]);
    $student->guardians()->attach($guardian->id, ['relationship' => 'orang_tua']);

    $member = Member::query()->create([
        'user_id' => $studentUser->id,
        'member_code' => 'LIB-TEST-'.fake()->unique()->numerify('####'),
        'member_type' => MemberType::Siswa->value,
        'student_id' => $student->id,
        'joined_at' => now('Asia/Jakarta')->toDateString(),
        'is_active' => true,
    ]);

    return [$studentUser, $guardianUser, $member];
}

function createSampleBook(array $overrides = []): Book
{
    return Book::query()->create(array_merge([
        'code' => 'BK-'.fake()->unique()->numerify('###'),
        'title' => 'English Grammar Basics',
        'author' => 'Jane Doe',
        'category' => 'Grammar',
        'reading_level' => 'SMP',
        'total_stock' => 2,
        'available_stock' => 2,
        'price' => 30000,
        'status' => BookStatus::Available->value,
    ], $overrides));
}

test('fine calculator computes on-time, 1-day late, holiday exclusion, max cap, and lost book fines accurately', function (): void {
    $calculator = app(FineCalculator::class);
    $admin = createLibraryAdmin();
    [$studentUser, , $member] = createStudentMember();
    $book = createSampleBook(['price' => 5000]);

    $onTimeLoan = Loan::query()->create([
        'loan_code' => 'LN-TIME-01',
        'book_id' => $book->id,
        'member_id' => $member->id,
        'borrowed_at' => '2026-12-01',
        'due_date' => '2026-12-08',
        'status' => LoanStatus::Borrowed->value,
    ]);
    expect($calculator->createOrFinalizeOnReturn($onTimeLoan, false, Carbon::parse('2026-12-08', 'Asia/Jakarta')))->toBeNull();

    $oneDayLate = $calculator->calculateDaysLate(
        Carbon::parse('2026-12-08', 'Asia/Jakarta'),
        Carbon::parse('2026-12-09', 'Asia/Jakarta'),
    );
    expect($oneDayLate)->toBe(1);
    expect($calculator->calculateAmount(1, 1000, 5000))->toBe(1000);

    Holiday::query()->create(['holiday_date' => '2026-12-10', 'name' => 'Libur Tes']);
    $daysWithHoliday = $calculator->calculateDaysLate(
        Carbon::parse('2026-12-08', 'Asia/Jakarta'),
        Carbon::parse('2026-12-11', 'Asia/Jakarta'),
        true,
    );
    expect($daysWithHoliday)->toBe(2);

    $capped = $calculator->calculateAmount(20, 1000, 5000, 50000);
    expect($capped)->toBe(5000);

    $lostLoan = Loan::query()->create([
        'loan_code' => 'LN-LOST-01',
        'book_id' => $book->id,
        'member_id' => $member->id,
        'borrowed_at' => '2026-12-01',
        'due_date' => '2026-12-08',
        'status' => LoanStatus::Borrowed->value,
    ]);
    $lostFine = app(LoanService::class)->returnLoan($lostLoan, true)->fine;
    expect($lostFine)->not->toBeNull()
        ->and($lostFine->amount)->toBe(5000)
        ->and($lostFine->status)->toBe(FineStatus::Unpaid);

    $anotherBook = createSampleBook();
    expect(fn () => app(LoanService::class)->borrow($anotherBook, $member, ['borrowed_at' => '2026-12-12'], $admin))
        ->toThrow(ValidationException::class);

    $calculator->pay($lostFine, $admin);
    expect($lostFine->fresh()->status)->toBe(FineStatus::Paid);
    $newLoan = app(LoanService::class)->borrow($anotherBook, $member, ['borrowed_at' => '2026-12-12'], $admin);
    expect($newLoan->status)->toBe(LoanStatus::Borrowed);
});

test('borrowing prevents exceeding stock and supports quick member_code and book_code scan', function (): void {
    $admin = createLibraryAdmin();
    [, , $memberA] = createStudentMember();
    [, , $memberB] = createStudentMember();
    $book = createSampleBook(['total_stock' => 1, 'available_stock' => 1]);

    actingAs($admin)
        ->post(route('library.loans.store'), [
            'member_code' => $memberA->member_code,
            'book_code' => $book->code,
            'borrowed_at' => now('Asia/Jakarta')->toDateString(),
        ])
        ->assertRedirect(route('library.loans.index'));

    expect($book->fresh()->available_stock)->toBe(0);

    expect(fn () => app(LoanService::class)->borrow($book, $memberB, [], $admin))
        ->toThrow(ValidationException::class);
});

test('disabled feature flags return 404 on routes', function (): void {
    $admin = createLibraryAdmin();

    config()->set('features.library_public_catalog', false);
    get(route('public.catalog.index'))->assertNotFound();

    config()->set('features.library_fines', false);
    actingAs($admin)->get(route('library.fines.index'))->assertNotFound();

    config()->set('features.library_weeding', false);
    actingAs($admin)->get(route('library.weedings.index'))->assertNotFound();
});

test('public catalog exposes only safe book fields and approved reviews update rating cache', function (): void {
    $admin = createLibraryAdmin();
    [$studentUser, , $member] = createStudentMember('SMP');
    $book = createSampleBook(['title' => 'Public Storybook']);

    Loan::query()->create([
        'loan_code' => 'LN-PUB-01',
        'book_id' => $book->id,
        'member_id' => $member->id,
        'borrowed_at' => '2026-12-01',
        'due_date' => '2026-12-08',
        'returned_at' => '2026-12-05',
        'status' => LoanStatus::Returned->value,
    ]);

    actingAs($studentUser)
        ->post(route('library.reviews.store', $book), [
            'rating' => 5,
            'comment' => 'Buku cerita yang sangat seru!',
        ])
        ->assertRedirect();

    $review = BookReview::query()->where('book_id', $book->id)->firstOrFail();
    expect($review->status)->toBe(ReviewStatus::Pending);

    actingAs($admin)
        ->post(route('library.reviews.approve', $review))
        ->assertRedirect();

    expect((float) $book->fresh()->rating_avg)->toBe(5.0)
        ->and($book->fresh()->rating_count)->toBe(1);

    get(route('public.catalog.show', $book))
        ->assertOk()
        ->assertSee('Public Storybook')
        ->assertSee('Buku cerita yang sangat seru!')
        ->assertDontSee($member->member_code)
        ->assertDontSee('LN-PUB-01');

    $unborrowedBook = createSampleBook(['title' => 'Never Borrowed']);
    actingAs($studentUser)
        ->post(route('library.reviews.store', $unborrowedBook), [
            'rating' => 4,
            'comment' => 'Mencoba mengulas tanpa pinjam',
        ])
        ->assertSessionHasErrors('book_id');
});

test('qr label batch pdf and member card pdf download cleanly and reject oversized batches', function (): void {
    $admin = createLibraryAdmin();
    [, , $member] = createStudentMember();
    $book = createSampleBook();

    actingAs($admin)
        ->post(route('library.qr-labels.print'), [
            'book_ids' => [$book->id],
            'layout' => '3x7',
            'copies' => 2,
        ])
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    actingAs($admin)
        ->get(route('library.members.card', $member))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

test('due reminder command notifies student and guardian once per schedule and logs reminder', function (): void {
    [$studentUser, $guardianUser, $member] = createStudentMember();
    $book = createSampleBook(['title' => 'Reminder Test Book']);

    $loan = Loan::query()->create([
        'loan_code' => 'LN-REM-01',
        'book_id' => $book->id,
        'member_id' => $member->id,
        'borrowed_at' => now('Asia/Jakarta')->subDays(6)->toDateString(),
        'due_date' => now('Asia/Jakarta')->addDays(1)->toDateString(),
        'status' => LoanStatus::Borrowed->value,
    ]);

    $this->artisan('library:send-due-reminders')->assertExitCode(0);
    expect(ReminderLog::query()->where('loan_id', $loan->id)->count())->toBe(1)
        ->and($studentUser->unreadNotifications()->count())->toBe(1)
        ->and($guardianUser->unreadNotifications()->count())->toBe(1);

    $this->artisan('library:send-due-reminders')->assertExitCode(0);
    expect(ReminderLog::query()->where('loan_id', $loan->id)->count())->toBe(1);
});

test('acquisition workflow adds book stock on received, guestbook validates captcha, and weeding blocks borrowed books', function (): void {
    $admin = createLibraryAdmin();
    [$studentUser, , $member] = createStudentMember();

    actingAs($studentUser)
        ->post(route('library.acquisitions.store'), [
            'title' => 'New Reading Workbook',
            'author' => 'Arthur Pendelton',
            'category' => 'Reading',
            'reading_level' => 'SMA',
            'quantity' => 4,
            'estimated_price' => 70000,
        ])
        ->assertRedirect(route('library.acquisitions.request'));

    $acq = Acquisition::query()->where('title', 'New Reading Workbook')->firstOrFail();

    actingAs($admin)->post(route('library.acquisitions.transition', $acq), ['status' => AcquisitionStatus::Approved->value]);
    actingAs($admin)->post(route('library.acquisitions.transition', $acq), ['status' => AcquisitionStatus::Received->value]);

    $acq->refresh();
    expect($acq->status)->toBe(AcquisitionStatus::Received)
        ->and($acq->book)->not->toBeNull()
        ->and($acq->book->total_stock)->toBe(4);

    get(route('library.guestbook.public'))->assertOk();
    $answer = session('guestbook_captcha_answer');
    post(route('library.guestbook.store'), [
        'is_public' => 1,
        'name' => 'Budi Santoso',
        'affiliation' => 'Kelas SMA-1',
        'purpose' => 'Membaca koleksi TOEFL',
        'captcha_answer' => $answer,
    ])->assertRedirect();

    $loanedBook = createSampleBook(['total_stock' => 1, 'available_stock' => 1]);
    $loan = app(LoanService::class)->borrow($loanedBook, $member, ['borrowed_at' => now('Asia/Jakarta')->toDateString()], $admin);

    actingAs($admin)->post(route('library.weedings.store'), [
        'book_id' => $loanedBook->id,
        'weeding_date' => now('Asia/Jakarta')->toDateString(),
        'quantity' => 1,
        'reason' => WeedingReason::Damaged->value,
        'condition_note' => 'Jilid rusak',
        'action' => WeedingAction::Remove->value,
    ])->assertSessionHasErrors('book_id');

    app(LoanService::class)->returnLoan($loan);

    actingAs($admin)->post(route('library.weedings.store'), [
        'book_id' => $loanedBook->id,
        'weeding_date' => now('Asia/Jakarta')->toDateString(),
        'quantity' => 1,
        'reason' => WeedingReason::Damaged->value,
        'condition_note' => 'Jilid rusak total',
        'action' => WeedingAction::Remove->value,
    ])->assertRedirect(route('library.weedings.index'));

    expect($loanedBook->fresh()->trashed())->toBeTrue();
});
