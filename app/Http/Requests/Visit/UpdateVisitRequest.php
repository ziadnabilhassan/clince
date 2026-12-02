<?php

namespace App\Http\Requests\Visit;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'appointment_id' => ['sometimes', 'nullable', 'exists:appointments,id', 'unique:visits,appointment_id,'.$this->route('id')],
            'branch_id' => ['sometimes', 'required', 'exists:branches,id'],
            'patient_id' => ['sometimes', 'required', 'exists:patients,id'],
            'doctor_id' => ['sometimes', 'required', 'exists:doctors,id'],
            'visit_date' => ['sometimes', 'required', 'date'],
            'diagnosis' => ['nullable', 'string'],
            'price' => ['required', 'numeric'],
            'type' => ['sometimes', 'required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'visit_date.after_or_equal' => 'تاريخ الزيارة يجب أن يكون اليوم أو في المستقبل.',
            'appointment_id.unique' => 'هذا الموعد مرتبط بزيارة سابقة.',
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
        ];
    }
}
