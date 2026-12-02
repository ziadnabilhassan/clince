<?php

namespace App\Http\Requests\MedicalHistory;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMedicalHistoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'diagnosis_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'diagnosis_date' => ['required', 'date'],


            'medical_files' => ['nullable', 'array'],

            'medical_files.*.file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],

            'medical_files.*.notes' => ['nullable', 'string'],
            'medical_files.*.date' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'المريض مطلوب.',
            'patient_id.integer' => 'معرف المريض يجب أن يكون رقم.',
            'patient_id.exists' => 'المريض غير موجود.',

            'diagnosis_name.required' => 'اسم التشخيص مطلوب.',
            'diagnosis_name.string' => 'اسم التشخيص يجب أن يكون نص.',
            'diagnosis_name.max' => 'اسم التشخيص لا يجب أن يتجاوز 255 حرف.',

            'description.string' => 'الوصف يجب أن يكون نص.',

            'diagnosis_date.required' => 'تاريخ التشخيص مطلوب.',
            'diagnosis_date.date' => 'تاريخ التشخيص غير صالح.',
        ];
    }
}
