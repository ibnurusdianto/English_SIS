<?php

namespace Database\Factories;

use App\Enums\LoanStatus;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'loan_code' => 'LN-'.fake()->unique()->numerify('######'),
            'book_id' => Book::factory(),
            'member_id' => Member::factory(),
            'borrowed_at' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'returned_at' => null,
            'renewals_count' => 0,
            'status' => LoanStatus::Borrowed->value,
            'notes' => null,
            'processed_by' => null,
        ];
    }
}
