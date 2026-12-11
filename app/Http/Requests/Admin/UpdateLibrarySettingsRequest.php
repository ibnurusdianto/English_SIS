<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLibrarySettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-settings') ?? false;
    }

    public function rules(): array
    {
        return [
            'library_fine_rate_per_day' => ['required', 'integer', 'min:0', 'max:1000000'],
            'library_fine_max_cap' => ['required', 'integer', 'min:0', 'max:10000000'],
            'library_fine_exclude_holidays' => ['nullable', 'boolean'],
            'library_block_borrow_on_unpaid_fine' => ['nullable', 'boolean'],
            'library_loan_duration_days' => ['required', 'integer', 'min:1', 'max:90'],
            'library_max_active_loans_per_member' => ['required', 'integer', 'min:1', 'max:30'],
            'library_max_renewals' => ['required', 'integer', 'min:0', 'max:10'],
            'library_renewal_days' => ['required', 'integer', 'min:1', 'max:60'],
            'library_reminder_days_before' => ['required', 'integer', 'min:0', 'max:14'],
            'library_reminder_overdue_interval_days' => ['required', 'integer', 'min:1', 'max:30'],
            'library_reminder_send_time' => ['required', 'date_format:H:i'],
        ];
    }

    public function normalizedData(): array
    {
        $validated = $this->validated();
        $validated['library_fine_exclude_holidays'] = $this->boolean('library_fine_exclude_holidays');
        $validated['library_block_borrow_on_unpaid_fine'] = $this->boolean('library_block_borrow_on_unpaid_fine');

        return $validated;
    }
}
