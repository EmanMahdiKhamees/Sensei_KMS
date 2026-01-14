<?php

namespace App\Exports;

use App\Models\Article;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ArticleExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Article::with(['category', 'author'])->get();
    }

    public function headings(): array
    {
        return [
            'title',
            'short_description',
            'content',
            'attachment_path',
            'status',
            'category_id',
            'user_id',
        ];
    }

    public function map($article): array
    {
        return [
            $article->title,
            $article->short_description,
            $article->content,
            $article->attachment_path,
            $article->status,
            optional($article->category)->name, // بدل category_id
            optional($article->author)->name,   // بدل user_id
        ];
    }
}
