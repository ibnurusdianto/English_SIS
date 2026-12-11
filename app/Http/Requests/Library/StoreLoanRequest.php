<?php

namespace App\Http\Requests\Library;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('book_id') && $this->filled('book_code')) {
            $book = Book::query()->where('code', trim((string) $this->input('book_code')))->first();
            if ($book !== null) {
                $this->merge(['book_id' => $book->id]);
            }
        }

        if (! $this->filled('member_id') && $this->filled('member_code')) {
            $member = Member::query()->where('member_code', trim((string) $this->input('member_code')))->first();
            if ($member !== null) {
                $this->merge(['member_id' => $member->id]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'book_code' => ['nullable', 'string', 'max:40'],
            'member_code' => ['nullable', 'string', 'max:40'],
            'book_id' => ['required', Rule::exists('books', 'id')],
            'member_id' => ['required', Rule::exists('members', 'id')],
            'borrowed_at' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:borrowed_at'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'book_id.required' => 'Buku wajib dipilih atau kode buku harus valid.',
            'member_id.required' => 'Anggota wajib dipilih atau kode anggota harus valid.',
        ];
    }
}
