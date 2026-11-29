<?php

namespace App\Http\Requests\Sekdos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['sekdos', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'day_of_week'     => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])],
            'start_time'      => ['required', 'date_format:H:i'],
            'end_time'        => ['required', 'date_format:H:i', 'after:start_time'],
            'room_name'       => ['required', 'string', 'max:50'],
            'class_name'      => ['required', 'string', 'max:50'],
            'subject_name'    => ['required', 'string', 'max:255'],
            'lecturer_name'   => ['required', 'string', 'max:255'],
            'lecturer_status' => ['sometimes', Rule::in(['present', 'absent', 'rescheduled'])],
        ];
    }
}
