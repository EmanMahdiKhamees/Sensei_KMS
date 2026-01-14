<?php

namespace App\Imports;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ArticleImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        // تأكد من البيانات الأساسية
        if (
            empty($row['title']) ||
            empty($row['content']) ||
            empty($row['category_id']) ||
            empty($row['user_id'])
        ) {
            return null;
        }

        // تأكد من وجود category و user
        if (
            !Category::where('id', $row['category_id'])->exists() ||
            !User::where('id', $row['user_id'])->exists()
        ) {
            return null;
        }

        $attachment = $row['attachment_path'] ?? null;

        if ($attachment && !str_contains($attachment, '/')) {
            $attachment = 'articles/' . $attachment;
        }

        return new Article([
            'title'             => $row['title'],
            'short_description' => $row['short_description'] ?? null,
            'content'           => $row['content'],
            'attachment_path'   => $attachment,
            'status'            => $row['status'] ?? 'draft',
            'category_id'       => $row['category_id'],
            'user_id'           => $row['user_id'],
        ]);
    }
}
