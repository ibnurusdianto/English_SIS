<?php

namespace App\Http\Requests\Rekap;

use Illuminate\Foundation\Http\FormRequest;

class ScanQrRfidRequest extends FormRequest
{
    public function authorize(): bool
    {

        $session = $this->route('classSession');

        return $session !== null && ($this->user()?->can('recordAttendance', $session) ?? false);
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:100'],
        ];
    }
}
