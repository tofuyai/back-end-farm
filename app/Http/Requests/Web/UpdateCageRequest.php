<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1'],
            'cleanliness_status' => ['required', 'in:bersih,perlu_dibersihkan'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
