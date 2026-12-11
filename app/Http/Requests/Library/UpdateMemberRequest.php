<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-library') ?? false;
    }

    public function rules(): array
    {

        $member = $this->route('member');

        return [
            'member_code' => ['required', 'string', 'max:30', Rule::unique('members', 'member_code')->ignore($member->id)],
            'joined_at' => ['required', 'date'],
            'max_loans_override' => ['nullable', 'integer', 'min:1', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
