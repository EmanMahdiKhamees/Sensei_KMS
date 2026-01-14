<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'password' => $this->isMethod('post')
                ? 'required|min:6'
                : 'nullable|min:6',
            'role' => ['required', 'exists:roles,name'],
        ];
    }

    /**
     * رسائل الأخطاء المخصصة
     */
    public function messages(): array
    {
        return [
            'name.required'  => __('admin.Name is required.'),
            'name.max'       => __('admin.Name must not exceed 255 characters.'),

            'email.required' => __('admin.Email is required.'),
            'email.email'    => __('admin.Please enter a valid email address.'),
            'email.unique'   => __('admin.This email is already in use.'),

            'password.required' => __('admin.Password is required.'),
            'password.min'      => __('admin.Password must be at least 6 characters.'),

            'role.required' => __('admin.Please select a role.'),
            'role.exists'   => __('admin.The selected role is invalid.'),
        ];
    }
}
