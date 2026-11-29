<?php

namespace App\Http\Requests\Sekdos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['sekdos', 'admin'], true);
    }

    public function rules(): array
    {
        $inventoryId = $this->route('inventory')?->id ?? $this->route('inventory');

        return [
            'item_code'   => ['required', 'string', 'max:50', Rule::unique('inventories', 'item_code')->ignore($inventoryId)],
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['required', Rule::in(['infocus', 'remote', 'kabel', 'lainnya'])],
            'status'      => ['sometimes', Rule::in(['available', 'borrowed', 'maintenance'])],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
