<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBirdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cage_id' => ['required', 'exists:cages,id'],
            'bird_type_id' => ['required', 'exists:bird_types,id'],
            'code' => ['required', 'string', 'max:50', Rule::unique('birds', 'code')->ignore($this->route('bird'))],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['required', 'in:jantan,betina,unknown'],
            'health_status' => ['required', 'in:sehat,sakit,perawatan,mati'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
