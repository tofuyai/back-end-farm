<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreHealthReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bird_id' => ['required', 'exists:birds,id'],
            'cage_id' => ['required', 'exists:cages,id'],
            'condition' => ['required', 'in:sakit,cedera,mati'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
