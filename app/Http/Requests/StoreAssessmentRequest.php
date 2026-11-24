<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'instrument' => ['required', 'string', 'exists:assessment_instruments,slug'],
            'patient_name' => ['nullable', 'string', 'max:120'],
            'patient_code' => ['nullable', 'string', 'max:60'],
            'puskesmas_id' => ['required', 'integer', 'exists:puskesmas,id'],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*' => ['required', 'in:yes,no'],
        ];
    }
}
