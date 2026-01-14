<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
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

            'attachment'        => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg,webp',
            'action'            => 'nullable|in:draft,submit',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'   => __('frontend.articles.Article title is required'),
            'content.required' => __('frontend.articles.Article content is required'),
            'category_id.required' => __('frontend.articles.Category is required'),
            'category_id.exists'   => __('frontend.articles.Selected category does not exist'),
        ];
    }
}
