<?php

namespace App\Http\Requests\Sekdos;

use Illuminate\Foundation\Http\FormRequest;

class RejectLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['sekdos', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'return_condition_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'return_condition_note.max' => 'Catatan penolakan maksimal 1000 karakter.',
        ];
    }
}
