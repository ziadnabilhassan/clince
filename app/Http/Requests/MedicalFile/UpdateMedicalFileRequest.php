<?php

namespace App\Http\Requests\MedicalFile;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMedicalFileRequest extends FormRequest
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
            'medical_history_id' => ['required', 'integer', 'exists:medical_histories,id'],

            'medical_files' => ['required', 'array'],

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
            'medical_history_id.required' => 'السجل الطبي مطلوب.',
            'medical_history_id.exists' => 'السجل الطبي غير موجود.',

            'medical_files.required' => 'يجب رفع ملفات طبية.',
            'medical_files.array' => 'الملفات يجب أن تكون مصفوفة.',

            'medical_files.*.file.required' => 'كل ملف يجب رفعه.',
            'medical_files.*.file.file' => 'الملف غير صالح.',
            'medical_files.*.file.mimes' => 'الملف يجب أن يكون صورة أو PDF.',
            'medical_files.*.file.max' => 'حجم الملف لا يجب أن يتجاوز 5 ميجا.',

            'medical_files.*.notes.string' => 'الملاحظات يجب أن تكون نص.',

            'medical_files.*.date.date' => 'التاريخ غير صالح.',
        ];
    }


}
