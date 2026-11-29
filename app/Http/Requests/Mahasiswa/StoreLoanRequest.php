<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMahasiswa() === true;
    }

    public function rules(): array
    {
        return [
            'schedule_id'    => ['required', 'exists:class_schedules,id'],
            'inventory_ids'  => ['required', 'array', 'min:1'],
            'inventory_ids.*' => ['required', 'exists:inventories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'schedule_id.required'    => 'Jadwal kelas wajib dipilih.',
            'schedule_id.exists'      => 'Jadwal kelas tidak ditemukan.',
            'inventory_ids.required'  => 'Pilih minimal 1 item untuk dipinjam.',
            'inventory_ids.min'       => 'Pilih minimal 1 item untuk dipinjam.',
            'inventory_ids.*.exists'  => 'Salah satu item inventaris tidak ditemukan.',
        ];
    }
}
