<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class StoreVaccineRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bird_id' => ['nullable', 'exists:birds,id'],
            'cage_id' => ['nullable', 'exists:cages,id'],
            'type' => ['required', 'in:vaksin,vitamin'],
            'vaccine_name' => ['required', 'string', 'max:100'],
            'given_date' => ['required', 'date'],
            'next_schedule' => ['nullable', 'date', 'after:given_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
