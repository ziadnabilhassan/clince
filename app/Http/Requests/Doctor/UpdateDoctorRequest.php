<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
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

        'specialization' => ['required', 'string', 'max:255'],
    ];
}
  public function messages(): array
{
    return [


        'specialization.required' => 'التخصص مطلوب.',
        'specialization.string' => 'التخصص يجب أن يكون نص.',
        'specialization.max' => 'التخصص لا يجب أن يتجاوز 255 حرف.',
    ];
}
}
