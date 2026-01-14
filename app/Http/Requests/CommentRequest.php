<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'body' => 'required|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => __('Comment text is required'),
            'body.string'   => __('Comment must be a valid text'),
            'body.max'      => __('Comment may not be greater than 2000 characters'),
        ];
    }
}
