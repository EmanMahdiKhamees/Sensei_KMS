<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RatingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rate' => 'required|integer|min:1|max:5',
        ];
    }

    public function messages(): array
    {
        return [
            'rate.required' => __('Rating is required'),
            'rate.integer'  => __('Rating must be a number'),
            'rate.min'      => __('Rating must be at least 1'),
            'rate.max'      => __('Rating may not be greater than 5'),
        ];
    }
}
