<?php

namespace App\Http\Requests\BranchTime;

use App\Enums\DayOfWeek;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreBranchTimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_id' => ['required', 'exists:branches,id'],

            'day' => [
                'required',
                new Enum(DayOfWeek::class),
                Rule::unique('branch_times')
                    ->where(fn ($query) => $query->where('branch_id', $this->input('branch_id'))),
            ],

            'from_time' => ['required', 'date_format:H:i'],

            'to_time' => ['required', 'date_format:H:i', 'after:from_time'],

            'status' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required' => 'حقل الفرع مطلوب.',
            'branch_id.exists' => 'الفرع المحدد غير موجود.',

            'from_time.required' => 'حقل وقت البدء مطلوب.',
            'from_time.date_format' => 'صيغة وقت البدء يجب أن تكون HH:MM (مثال: 14:00).',

            'to_time.required' => 'حقل وقت النهاية مطلوب.',
            'to_time.date_format' => 'صيغة وقت النهاية يجب أن تكون HH:MM (مثال: 14:00).',
            'to_time.after' => 'وقت النهاية يجب أن يكون بعد وقت البدء.',

            'status.boolean' => 'حقل الحالة يجب أن يكون true أو false.',
        ];
    }
}
