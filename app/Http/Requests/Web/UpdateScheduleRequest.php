<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cage_id' => ['required', 'exists:cages,id'],
            'type' => ['required', 'in:pakan,kebersihan,vaksin,vitamin'],
            'title' => ['required', 'string', 'max:150'],
            'scheduled_time' => ['required', 'date_format:H:i'],
            'repeat_type' => ['required', 'in:daily,weekly,once'],
            'scheduled_date' => ['nullable', 'date', 'required_if:repeat_type,once'],
            'day_of_week' => ['nullable', 'integer', 'between:0,6', 'required_if:repeat_type,weekly'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
