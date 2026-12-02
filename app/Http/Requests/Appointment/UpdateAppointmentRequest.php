<?php

namespace App\Http\Requests\Appointment;

use App\Enums\AppointmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['sometimes', 'required', 'exists:patients,id'],
            'doctor_id' => ['sometimes', 'required', 'exists:doctors,id'],
            // 'branch_id' => ['sometimes', 'required', 'exists:branches,id'],
            'appointment_date' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', 'required', Rule::enum(AppointmentStatus::class)],
            'type' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.exists' => 'المريض غير موجود.',
            'doctor_id.exists' => 'الطبيب غير موجود.',
            'branch_id.exists' => 'الفرع غير موجود.',
            'appointment_date.date' => 'تاريخ الموعد غير صالح.',
            'status.required' => 'حالة الموعد مطلوبة.',
            'status.enum' => 'حالة الموعد غير صالحة.',
        ];
    }
}
