<?php

namespace App\Http\Requests\Sekdos;

use Illuminate\Foundation\Http\FormRequest;

class ReturnLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['sekdos', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'return_condition_note' => ['nullable', 'string', 'max:1000'],
            'damaged_inventory_ids'   => ['nullable', 'array'],
            'damaged_inventory_ids.*' => ['exists:inventories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'return_condition_note.max'    => 'Catatan kondisi maksimal 1000 karakter.',
            'damaged_inventory_ids.*.exists' => 'Item inventaris tidak ditemukan.',
        ];
    }
}
