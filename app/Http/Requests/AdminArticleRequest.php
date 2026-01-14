<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'content'           => 'required|string',
            'category_id'       => 'required|exists:categories,id',
            'status'            => 'required|in:draft,pending,published,rejected',
            'attachment'        => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg,webp',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => __('admin.Title is required'),
            'title.max'            => __('admin.Title may not exceed 255 characters'),

            'content.required'     => __('admin.Content is required'),

            'category_id.required' => __('admin.Please select a category'),
            'category_id.exists'   => __('admin.Selected category does not exist'),

            'status.required'      => __('admin.Please select article status'),
            'status.in'            => __('admin.Invalid article status'),

            'attachment.mimes'     => __('admin.Attachment must be an image or document'),
        ];
    }
}
