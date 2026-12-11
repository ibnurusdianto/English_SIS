<?php

namespace Database\Seeders;

use App\Enums\BookStatus;
use App\Enums\LoanStatus;
use App\Enums\MemberType;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Student;
use App\Models\Tutor;
use Illuminate\Database\Seeder;

class PhaseFourDemoSeeder extends Seeder
{
    public function run(): void
    {
        $booksData = [
            ['code' => 'BK-001', 'title' => 'My First English Picture Dictionary', 'author' => 'Sarah Collins', 'category' => 'Vocabulary', 'isbn' => '9780194312011', 'publisher' => 'Oxford Kids', 'published_year' => 2022, 'reading_level' => 'SD', 'total_stock' => 5, 'location' => 'Rak SD-01'],
            ['code' => 'BK-002', 'title' => 'Fun Grammar for Kids', 'author' => 'Daniel Carter', 'category' => 'Grammar', 'isbn' => '9780194312028', 'publisher' => 'Cambridge Primary', 'published_year' => 2023, 'reading_level' => 'SD', 'total_stock' => 4, 'location' => 'Rak SD-02'],
            ['code' => 'BK-003', 'title' => 'The Friendly Fox & Other Stories', 'author' => 'Emily Watson', 'category' => 'Storybook', 'isbn' => '9780194312035', 'publisher' => 'Penguin Young', 'published_year' => 2021, 'reading_level' => 'SD', 'total_stock' => 3, 'location' => 'Rak SD-03'],
            ['code' => 'BK-004', 'title' => 'English Grammar in Use Junior', 'author' => 'Raymond Murphy', 'category' => 'Grammar', 'isbn' => '9781108457651', 'publisher' => 'Cambridge Press', 'published_year' => 2023, 'reading_level' => 'SMP', 'total_stock' => 5, 'location' => 'Rak SMP-01'],
            ['code' => 'BK-005', 'title' => 'Everyday Conversations for Teens', 'author' => 'Mark Evans', 'category' => 'Speaking', 'isbn' => '9781108457668', 'publisher' => 'Macmillan', 'published_year' => 2022, 'reading_level' => 'SMP', 'total_stock' => 4, 'location' => 'Rak SMP-02'],
            ['code' => 'BK-006', 'title' => 'Mystery at Green Valley', 'author' => 'Laura Adams', 'category' => 'Storybook', 'isbn' => '9781108457675', 'publisher' => 'Oxford Graded', 'published_year' => 2020, 'reading_level' => 'SMP', 'total_stock' => 3, 'location' => 'Rak SMP-03'],
            ['code' => 'BK-007', 'title' => 'Academic Writing & Essay Mastery', 'author' => 'Dr. Helen Brooks', 'category' => 'Writing', 'isbn' => '9781108457682', 'publisher' => 'Pearson', 'published_year' => 2024, 'reading_level' => 'SMA', 'total_stock' => 4, 'location' => 'Rak SMA-01'],
            ['code' => 'BK-008', 'title' => 'Complete TOEFL Preparation Guide', 'author' => 'Bruce Rogers', 'category' => 'TOEFL Prep', 'isbn' => '9781108457699', 'publisher' => 'Heinle', 'published_year' => 2024, 'reading_level' => 'SMA', 'total_stock' => 5, 'location' => 'Rak SMA-02'],
            ['code' => 'BK-009', 'title' => 'Active Listening & Note Taking', 'author' => 'Claire Bennett', 'category' => 'Listening', 'isbn' => '9781108457705', 'publisher' => 'Longman', 'published_year' => 2022, 'reading_level' => 'SMA', 'total_stock' => 3, 'location' => 'Rak SMA-03'],
            ['code' => 'BK-010', 'title' => 'Essential Idioms & Phrasal Verbs', 'author' => 'Robert Dixon', 'category' => 'Vocabulary', 'isbn' => '9781108457712', 'publisher' => 'Pearson', 'published_year' => 2023, 'reading_level' => 'SMA', 'total_stock' => 4, 'location' => 'Rak Umum-01'],
        ];

        $books = [];
        foreach ($booksData as $row) {
            $books[] = Book::query()->updateOrCreate(
                ['code' => $row['code']],
                [
                    'title' => $row['title'],
                    'author' => $row['author'],
                    'category' => $row['category'],
                    'isbn' => $row['isbn'],
                    'publisher' => $row['publisher'],
                    'published_year' => $row['published_year'],
                    'reading_level' => $row['reading_level'],
                    'total_stock' => $row['total_stock'],
                    'available_stock' => $row['total_stock'],
                    'location' => $row['location'],
                    'status' => BookStatus::Available->value,
                    'description' => 'Koleksi pustaka Bahasa Inggris kategori '.$row['category'],
                ]
            );
        }

        $memberCounter = 1;
        $members = [];

        foreach (Tutor::query()->orderBy('id')->get() as $tutor) {
            $members[] = Member::query()->updateOrCreate(
                ['user_id' => $tutor->user_id],
                [
                    'member_code' => 'LIB-2026-'.str_pad((string) $memberCounter++, 4, '0', STR_PAD_LEFT),
                    'member_type' => MemberType::Tutor->value,
                    'tutor_id' => $tutor->id,
                    'joined_at' => now()->subDays(20)->toDateString(),
                    'is_active' => true,
                ]
            );
        }

        foreach (Student::query()->orderBy('id')->limit(10)->get() as $student) {
            $members[] = Member::query()->updateOrCreate(
                ['user_id' => $student->user_id],
                [
                    'member_code' => 'LIB-2026-'.str_pad((string) $memberCounter++, 4, '0', STR_PAD_LEFT),
                    'member_type' => MemberType::Siswa->value,
                    'student_id' => $student->id,
                    'joined_at' => now()->subDays(15)->toDateString(),
                    'is_active' => true,
                ]
            );
        }

        if (count($members) >= 4 && count($books) >= 4) {
            Loan::query()->updateOrCreate(
                ['loan_code' => 'LN-202612-0001'],
                [
                    'book_id' => $books[0]->id,
                    'member_id' => $members[2]->id,
                    'borrowed_at' => now()->subDays(3)->toDateString(),
                    'due_date' => now()->addDays(4)->toDateString(),
                    'status' => LoanStatus::Borrowed->value,
                ]
            );
            $books[0]->update(['available_stock' => max(0, $books[0]->total_stock - 1)]);

            Loan::query()->updateOrCreate(
                ['loan_code' => 'LN-202612-0002'],
                [
                    'book_id' => $books[3]->id,
                    'member_id' => $members[3]->id,
                    'borrowed_at' => now()->subDays(10)->toDateString(),
                    'due_date' => now()->subDays(3)->toDateString(),
                    'returned_at' => now()->subDays(4)->toDateString(),
                    'status' => LoanStatus::Returned->value,
                ]
            );
        }
    }
}
