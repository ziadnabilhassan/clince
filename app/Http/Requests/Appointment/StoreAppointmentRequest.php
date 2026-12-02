<?php

namespace App\Http\Requests\Appointment;

use App\Enums\AppointmentStatus;
use App\Models\BranchTime;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'branch_id' => ['required', 'exists:branches,id'],
            'appointment_date' => [
                'required',
                'date',
                'after_or_equal:now',
                function ($attribute, $value, $fail) {
                    $this->validateAppointmentTime($value, $fail);
                },
            ],
            'status' => ['sometimes', Rule::enum(AppointmentStatus::class)],
            'type' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Custom validation for Branch Working Hours
     */
    private function validateAppointmentTime($appointmentDate, $fail): void
    {
        $branchId = $this->input('branch_id');
        if (! $branchId) {
            return;
        }

        $date = Carbon::parse($appointmentDate);
        $dayOfWeek = strtolower($date->format('l')); // monday, tuesday... with lowercase like i stored in DB

        $time = $date->format('H:i:s');

        // Check if branch has working time for this day
        $branchTime = BranchTime::where('branch_id', $branchId)
            ->where('day', $dayOfWeek)
            ->where('status', true)
            ->first();

        if (! $branchTime) {
            $fail('هذا الفرع غير متاح في يوم '.$this->getArabicDay($dayOfWeek));

            return;
        }

        $fromTime = $branchTime->from_time->format('H:i:s');
        $toTime = $branchTime->to_time->format('H:i:s');

        if ($time < $fromTime || $time > $toTime) {
            $fail("يجب أن يكون الموعد بين الساعة {$fromTime} و {$toTime} في يوم ".$this->getArabicDay($dayOfWeek));
        }
    }

    /**
     * Convert English day to Arabic for better messages
     */
    private function getArabicDay(string $day): string
    {
        return match ($day) {
            'monday' => 'الاثنين',
            'tuesday' => 'الثلاثاء',
            'wednesday' => 'الأربعاء',
            'thursday' => 'الخميس',
            'friday' => 'الجمعة',
            'saturday' => 'السبت',
            'sunday' => 'الأحد',
            default => $day,
        };
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'المريض مطلوب.',
            'patient_id.exists' => 'المريض غير موجود.',
            'doctor_id.required' => 'الطبيب مطلوب.',
            'doctor_id.exists' => 'الطبيب غير موجود.',
            'branch_id.required' => 'الفرع مطلوب.',
            'branch_id.exists' => 'الفرع غير موجود.',
            'appointment_date.required' => 'تاريخ ووقت الموعد مطلوب.',
            'appointment_date.after_or_equal' => 'يجب أن يكون الموعد في المستقبل أو الآن.',
        ];
    }
}
