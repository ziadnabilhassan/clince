<?php

namespace App\Http\Requests\Analysis;

use Illuminate\Foundation\Http\FormRequest;

class AnalysisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your own auth policy if needed
    }


    protected function prepareForValidation(): void
    {
        $this->merge([
            'branch_id' => auth()->user()->branch_id,
        ]);
    }

    public function rules(): array
    {
        return [
            'period' => ['nullable', 'string', 'in:today,week,month,year'],
            'branch_id'  => ['nullable', 'integer', 'exists:branches,id'],
            'start_date' => ['nullable', 'date', 'before_or_equal:end_date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'period.in'                  => 'Period must be one of: today, week, month, year.',
            'branch_id.exists'           => 'The selected branch does not exist.',
            'start_date.before_or_equal' => 'Start date must be before or equal to end date.',
            'end_date.after_or_equal'    => 'End date must be after or equal to start date.',
        ];
    }
}