<?php

namespace App\Http\Requests\Patient;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:male,female'],
            'birth_date' => ['required', 'date', 'before:today'],
            'phone' => ['required','unique:patients,phone', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', 'unique:patients,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'الاسم الأول مطلوب.',
            'full_name.required' => 'الاسم الكامل مطلوب.',
            'gender.required' => 'الجنس مطلوب.',
            'gender.in' => 'الجنس يجب أن يكون ذكر أو أنثى.',
            'birth_date.required' => 'تاريخ الميلاد مطلوب.',
            'birth_date.before' => 'تاريخ الميلاد يجب أن يكون في الماضي.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.unique' => 'رقم الهاتف مستخدم بالفعل.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
        ];
    }
}
