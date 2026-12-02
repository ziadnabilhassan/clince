<?php

namespace App\Http\Requests\Prescription;

use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visit_id' => ['required', 'exists:visits,id', 'unique:prescriptions,visit_id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_name' => ['required', 'string', 'max:255'],
            'items.*.dosage' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'visit_id.required' => 'الزيارة مطلوبة.',
            'visit_id.unique' => 'هذه الزيارة لها وصفة طبية بالفعل.',
            'items.required' => 'يجب إدخال على الأقل دواء واحد.',
            'items.min' => 'يجب إدخال على الأقل دواء واحد.',
            'items.*.medicine_name.required' => 'اسم الدواء مطلوب.',
            'items.*.dosage.required' => 'الجرعة مطلوبة.',
        ];
    }
}
