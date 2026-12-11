<?php

namespace Database\Seeders;

use App\Enums\AcquisitionStatus;
use App\Enums\ReviewStatus;
use App\Models\Acquisition;
use App\Models\Book;
use App\Models\BookReview;
use App\Models\GuestbookEntry;
use App\Models\Holiday;
use App\Models\Loan;
use App\Models\User;
use App\Services\BookReviewService;
use App\Services\LibrarySettingService;
use Illuminate\Database\Seeder;

class PhaseFourBDemoSeeder extends Seeder
{
    public function run(): void
    {
        app(LibrarySettingService::class)->update([
            'library_fine_rate_per_day' => 1000,
            'library_fine_max_cap' => 50000,
            'library_fine_exclude_holidays' => true,
            'library_block_borrow_on_unpaid_fine' => true,
            'library_loan_duration_days' => 7,
            'library_max_active_loans_per_member' => 3,
            'library_max_renewals' => 2,
            'library_renewal_days' => 7,
            'library_reminder_days_before' => 2,
            'library_reminder_overdue_interval_days' => 3,
            'library_reminder_send_time' => '08:00',
        ]);

        Holiday::query()->updateOrCreate(
            ['holiday_date' => '2026-12-25'],
            ['name' => 'Hari Raya Natal']
        );
        Holiday::query()->updateOrCreate(
            ['holiday_date' => '2027-01-01'],
            ['name' => 'Tahun Baru Masehi']
        );

        $returnedLoan = Loan::query()->where('loan_code', 'LN-202612-0002')->with(['book', 'member.user'])->first();
        if ($returnedLoan && $returnedLoan->book && $returnedLoan->member?->user) {
            $admin = User::query()->role('admin')->first();
            BookReview::query()->updateOrCreate(
                [
                    'book_id' => $returnedLoan->book->id,
                    'user_id' => $returnedLoan->member->user->id,
                ],
                [
                    'rating' => 5,
                    'comment' => 'Penjelasan grammar mudah dipahami untuk persiapan ujian.',
                    'status' => ReviewStatus::Approved->value,
                    'moderated_by' => $admin?->id,
                    'moderated_at' => now('Asia/Jakarta'),
                ]
            );
            app(BookReviewService::class)->recalculateBookRating($returnedLoan->book);
        }

        $requester = User::query()->role('tutor')->first() ?? User::query()->first();
        if ($requester) {
            Acquisition::query()->firstOrCreate(
                ['title' => 'Oxford Phonics World Level 1', 'author' => 'Kaj Schwermer'],
                [
                    'isbn' => '9780194596015',
                    'publisher' => 'Oxford University Press',
                    'category' => 'Vocabulary',
                    'reading_level' => 'SD',
                    'quantity' => 3,
                    'estimated_price' => 85000,
                    'requester_id' => $requester->id,
                    'reason' => 'Sangat membantu siswa SD belajar pelafalan dasar.',
                    'status' => AcquisitionStatus::Requested->value,
                ]
            );
        }

        $firstBook = Book::query()->first();
        if ($firstBook && $firstBook->price === 50000) {
            $firstBook->update(['price' => 65000]);
        }

        if (GuestbookEntry::query()->count() === 0) {
            GuestbookEntry::query()->create([
                'name' => 'Alya Putri',
                'affiliation' => 'Kelas SMP-A',
                'purpose' => 'Membaca buku grammar dan meminjam storybook',
                'visited_at' => now('Asia/Jakarta')->subHours(2),
            ]);
        }
    }
}
