<?php

namespace App\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'appointment_id' => ['nullable', 'exists:appointments,id', 'unique:visits,appointment_id'],
            'branch_id' => ['required', 'exists:branches,id'],
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'diagnosis' => ['nullable', 'string'],
            'price' => ['required', 'numeric'],
            'type' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'الفرع مطلوب.',
            'branch_id.exists' => 'الفرع غير موجود.',
            'patient_id.required' => 'المريض مطلوب.',
            'patient_id.exists' => 'المريض غير موجود.',
            'doctor_id.required' => 'الطبيب مطلوب.',
            'doctor_id.exists' => 'الطبيب غير موجود.',
            'visit_date.required' => 'تاريخ الزيارة مطلوب.',
            'price.required' => 'السعر مطلوب.',
            'type.required' => 'نوع الزيارة مطلوب (أولى أو متابعة).',
            'type.boolean' => 'نوع الزيارة يجب أن يكون 0 أو 1.',
            'appointment_id.unique' => 'هذا الموعد مرتبط بزيارة سابقة.',
        ];
    }
}
