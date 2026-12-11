<?php

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Enums\MemberType;
use App\Enums\RoleName;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole(RoleName::Admin->value);
});

it('manages books with cover upload and filters by title, author, category, and status', function () {
    Storage::fake('local');

    $cover = UploadedFile::fake()->image('cover.jpg');

    $this->actingAs($this->admin)->post(route('library.books.store'), [
        'code' => 'BK-101',
        'title' => 'Oxford Grammar Practice',
        'author' => 'John Eastwood',
        'category' => 'Grammar',
        'reading_level' => 'SMP',
        'total_stock' => 2,
        'location' => 'Rak A1',
        'cover' => $cover,
    ])->assertRedirect();

    $book = Book::query()->where('code', 'BK-101')->firstOrFail();
    Storage::disk('local')->assertExists($book->cover_path);

    Book::factory()->create(['code' => 'BK-102', 'title' => 'Harry Kids Story', 'category' => 'Storybook', 'status' => BookStatus::Lost->value, 'available_stock' => 0]);

    $this->actingAs($this->admin)
        ->get(route('library.books.index', ['category' => 'Grammar', 'status' => BookStatus::Available->value]))
        ->assertOk()
        ->assertSee('Oxford Grammar Practice')
        ->assertDontSee('Harry Kids Story');
});

it('enforces stock, max active loans, duration limit, renewal, and return on library circulation', function () {
    config()->set('library.max_active_loans_per_member', 2);
    config()->set('library.loan_duration_days', 7);
    config()->set('library.max_renewals', 1);
    config()->set('library.renewal_days', 7);

    $member = Member::factory()->create();
    $book1 = Book::factory()->create(['total_stock' => 1, 'available_stock' => 1]);
    $book2 = Book::factory()->create(['total_stock' => 2, 'available_stock' => 2]);
    $book3 = Book::factory()->create(['total_stock' => 2, 'available_stock' => 2]);

    $this->actingAs($this->admin)->post(route('library.loans.store'), [
        'book_id' => $book1->id,
        'member_id' => $member->id,
        'borrowed_at' => '2026-12-01',
        'due_date' => '2026-12-15',
    ])->assertSessionHasErrors('due_date');

    $this->actingAs($this->admin)->post(route('library.loans.store'), [
        'book_id' => $book1->id,
        'member_id' => $member->id,
        'borrowed_at' => '2026-12-01',
        'due_date' => '2026-12-08',
    ])->assertRedirect(route('library.loans.index'));

    $book1->refresh();
    expect($book1->available_stock)->toBe(0);
    expect($book1->status)->toBe(BookStatus::Borrowed);

    $otherMember = Member::factory()->create();
    $this->actingAs($this->admin)->post(route('library.loans.store'), [
        'book_id' => $book1->id,
        'member_id' => $otherMember->id,
        'borrowed_at' => '2026-12-01',
    ])->assertSessionHasErrors('book_id');

    $this->actingAs($this->admin)->post(route('library.loans.store'), [
        'book_id' => $book2->id,
        'member_id' => $member->id,
        'borrowed_at' => '2026-12-01',
    ])->assertRedirect(route('library.loans.index'));

    $this->actingAs($this->admin)->post(route('library.loans.store'), [
        'book_id' => $book3->id,
        'member_id' => $member->id,
        'borrowed_at' => '2026-12-01',
    ])->assertSessionHasErrors('member_id');

    $loan1 = Loan::query()->where('book_id', $book1->id)->firstOrFail();

    $this->actingAs($this->admin)->post(route('library.loans.renew', $loan1))->assertRedirect();
    expect($loan1->fresh()->renewals_count)->toBe(1);

    $this->actingAs($this->admin)->post(route('library.loans.renew', $loan1))->assertSessionHasErrors('loan');

    $this->actingAs($this->admin)->post(route('library.loans.return', $loan1))->assertRedirect();
    expect($loan1->fresh()->status)->toBe(LoanStatus::Returned);
    expect($book1->fresh()->available_stock)->toBe(1);
    expect($book1->fresh()->status)->toBe(BookStatus::Available);
});

it('restricts library management to admin while letting siswa/tutor view catalog and own loans, and exports reports', function () {
    $student = Student::factory()->create();
    $tutor = Tutor::factory()->create();
    $member = Member::factory()->create([
        'user_id' => $student->user_id,
        'member_type' => MemberType::Siswa->value,
        'student_id' => $student->id,
    ]);
    $book = Book::factory()->create(['title' => 'English Phonics 1']);
    Loan::factory()->create(['book_id' => $book->id, 'member_id' => $member->id]);

    $this->actingAs($student->user)->get(route('library.books.index'))->assertForbidden();
    $this->actingAs($tutor->user)->get(route('library.loans.index'))->assertForbidden();

    $this->actingAs($student->user)->get(route('library.catalog'))->assertOk()->assertSee('English Phonics 1');
    $this->actingAs($student->user)->get(route('library.my-loans'))->assertOk()->assertSee('English Phonics 1');

    $this->actingAs($this->admin)->get(route('library.reports.index'))->assertOk();
    $this->actingAs($this->admin)->get(route('library.reports.books.excel'))->assertOk()->assertHeader('content-disposition');
    $this->actingAs($this->admin)->get(route('library.reports.books.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->actingAs($this->admin)->get(route('library.reports.members.excel'))->assertOk()->assertHeader('content-disposition');
    $this->actingAs($this->admin)->get(route('library.reports.members.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->actingAs($this->admin)->get(route('library.reports.loans.excel'))->assertOk()->assertHeader('content-disposition');
    $this->actingAs($this->admin)->get(route('library.reports.loans.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
});
