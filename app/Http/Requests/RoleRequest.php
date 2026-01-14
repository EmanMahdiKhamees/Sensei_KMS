<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roleId = $this->route('role')?->id;

        return [
            'name' => 'required|string|max:100|unique:roles,name,' . $roleId,
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
            'new_permissions' => 'nullable|array',
            'new_permissions.*' => 'nullable|string|max:100',
        ];
    }

    /**
     * رسائل الأخطاء
     */
    public function messages(): array
    {
        return [
            'name.required' => __('admin.Role name is required.'),
            'name.unique'   => __('admin.This role already exists.'),
            'name.max'      => __('admin.Role name must not exceed 100 characters.'),

            'permissions.array'        => __('admin.Permissions format is invalid.'),
            'permissions.*.exists'     => __('admin.One or more selected permissions are invalid.'),

            'new_permissions.array'    => __('admin.New permissions format is invalid.'),
            'new_permissions.*.max'    => __('admin.Permission name must not exceed 100 characters.'),
        ];
    }
}
