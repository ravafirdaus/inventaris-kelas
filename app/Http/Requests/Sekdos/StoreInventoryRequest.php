<?php

namespace App\Http\Requests\Sekdos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['sekdos', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'item_code'   => ['required', 'string', 'max:50', 'unique:inventories,item_code'],
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['required', Rule::in(['infocus', 'remote', 'kabel', 'lainnya'])],
            'status'      => ['sometimes', Rule::in(['available', 'borrowed', 'maintenance'])],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
