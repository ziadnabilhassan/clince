<?php

namespace App\Http\Requests\MedicalHistory;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMedicalHistoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
  public function rules(): array
{
    return [
        'diagnosis_name'              => ['required', 'string', 'max:255'],
        'description'                 => ['nullable', 'string'],
        'diagnosis_date'              => ['required', 'date'],

        'medical_files'               => ['nullable', 'array'],
        'medical_files.*.id'          => ['nullable', 'integer', 'exists:medical_files,id'],
        'medical_files.*.file'        => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,gif,webp', 'max:10240'],
        'medical_files.*.notes'       => ['nullable', 'string'],
        'medical_files.*.date'        => ['nullable', 'date'],
    ];
}
    public function messages(): array
    {
        return [
            // 'patient_id.required' => 'المريض مطلوب.',
            // 'patient_id.integer' => 'معرف المريض يجب أن يكون رقم.',
            // 'patient_id.exists' => 'المريض غير موجود.',

            'diagnosis_name.required' => 'اسم التشخيص مطلوب.',
            'diagnosis_name.string' => 'اسم التشخيص يجب أن يكون نص.',
            'diagnosis_name.max' => 'اسم التشخيص لا يجب أن يتجاوز 255 حرف.',

            'description.string' => 'الوصف يجب أن يكون نص.',

            'diagnosis_date.required' => 'تاريخ التشخيص مطلوب.',
            'diagnosis_date.date' => 'تاريخ التشخيص غير صالح.',
        ];
    }
}
