<?php

namespace App\Http\Requests\Branch;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'address' => ['sometimes', 'required', 'string', 'max:500'],
            'phone' => ['sometimes', 'required', 'string', 'max:20'],
            'second_phone' => ['nullable', 'string', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الفرع مطلوب.',
            'name.string' => 'اسم الفرع يجب أن يكون نص.',
            'name.max' => 'اسم الفرع لا يجب أن يتجاوز 255 حرف.',

            'address.required' => 'عنوان الفرع مطلوب.',
            'address.string' => 'عنوان الفرع يجب أن يكون نص.',
            'address.max' => 'عنوان الفرع لا يجب أن يتجاوز 500 حرف.',

            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.string' => 'رقم الهاتف يجب أن يكون نص.',
            'phone.max' => 'رقم الهاتف لا يجب أن يتجاوز 20 حرف.',

            'second_phone.string' => 'رقم الهاتف الثاني يجب أن يكون نص.',
            'second_phone.max' => 'رقم الهاتف الثاني لا يجب أن يتجاوز 20 حرف.',

            'is_active.boolean' => 'حالة الفرع يجب أن تكون 0 او 1.',
        ];
    }
}
