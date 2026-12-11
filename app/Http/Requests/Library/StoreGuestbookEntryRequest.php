<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuestbookEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'affiliation' => ['required', 'string', 'max:150'],
            'purpose' => ['required', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:500'],
            'website_hp' => ['nullable', 'max:0'],
        ];

        if ($this->boolean('is_public')) {
            $expected = (int) $this->session()->get('guestbook_captcha_answer', -1);
            $rules['captcha_answer'] = ['required', 'integer', 'in:'.$expected];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'website_hp.max' => 'Permintaan terdeteksi tidak valid.',
            'captcha_answer.in' => 'Jawaban verifikasi matematika tidak sesuai.',
            'captcha_answer.required' => 'Mohon isi jawaban verifikasi sederhana.',
        ];
    }
}
