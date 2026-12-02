<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
            'type' => ['required', 'string', 'in:general,in_branch'],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'role' => ['required', 'exists:roles,name'],
            'specialization' => ['required_if:role,doctor', 'nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المستخدم مطلوب.',
            'name.string' => 'اسم المستخدم يجب أن يكون نص.',
            'name.max' => 'اسم المستخدم لا يجب أن يتجاوز 255 حرف.',

            'email.required' => 'الايميل  مطلوب.',
            'email.string' => 'الايميل يجب أن يكون نص.',
            'email.max' => 'الايميل لا يجب أن يتجاوز 100 حرف.',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل.',
            'password.required' => ' الباسورد مطلوب.',
            'password.string' => 'الباسورد يجب أن يكون نص.',
            'password.max' => 'الباسورد لا يجب أن يتجاوز 100 حرف.',

            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.string' => 'رقم الهاتف يجب أن يكون نص.',
            'phone.max' => 'رقم الهاتف لا يجب أن يتجاوز 20 حرف.',
            'type.required' => 'نوع المستخدم مطلوب.',
            'type.string' => 'نوع المستخدم يجب أن يكون نص.',
            'type.in' => 'نوع المستخدم يجب أن يكون general أو in_branch.',

            'specialization.required' => 'التخصص مطلوب.',
            'specialization.string' => 'التخصص يجب أن يكون نص.',
            'specialization.max' => 'التخصص لا يجب أن يتجاوز 255 حرف.',
            'is_active.boolean' => 'حالة الفرع يجب أن تكون 0 او 1.',
        ];
    }
}
