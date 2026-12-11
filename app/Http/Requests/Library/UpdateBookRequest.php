<?php

namespace App\Http\Requests\Library;

use App\Enums\BookStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') ?? false;
    }

    public function rules(): array
    {

        $book = $this->route('book');

        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('books', 'code')->ignore($book->id)],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'published_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'reading_level' => ['nullable', 'string', 'max:50'],
            'total_stock' => ['required', 'integer', 'min:0', 'max:1000'],
            'price' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'location' => ['nullable', 'string', 'max:100'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['nullable', Rule::in(array_column(BookStatus::cases(), 'value'))],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
