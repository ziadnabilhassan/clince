<?php

namespace App\Http\Requests\BranchTime;

use App\Enums\DayOfWeek;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateBranchTimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $branchTimeId = $this->route('branch_time');

        return [
            'branch_id' => ['sometimes', 'exists:branches,id'],

            'day' => [
                'sometimes',
                new Enum(DayOfWeek::class),
                Rule::unique('branch_times')
                    ->where(fn ($query) => $query->where('branch_id', $this->input('branch_id')))
                    ->ignore($this->route('branch_time')),
            ],

            'from_time' => ['sometimes', 'date_format:H:i'],

            'to_time' => ['sometimes', 'date_format:H:i', 'after:from_time'],

            'status' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.exists' => 'الفرع المحدد غير موجود.',

            'day.unique' => 'هذا اليوم مسجل بالفعل لهذا الفرع.',

            'from_time.date_format' => 'صيغة وقت البدء يجب أن تكون HH:MM (مثال: 14:00).',

            'to_time.date_format' => 'صيغة وقت النهاية يجب أن تكون HH:MM (مثال: 14:00).',
            'to_time.after' => 'وقت النهاية يجب أن يكون بعد وقت البدء.',

            'status.boolean' => 'حقل الحالة يجب أن يكون true أو false.',
        ];
    }
}
