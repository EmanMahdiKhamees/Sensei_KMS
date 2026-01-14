<?php

namespace App\Models;

use App\Models\User;
use App\Models\Rating;
use App\Models\Comment;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'short_description',
        'content',
        'attachment_path',
        'status',
        'category_id',
        'user_id',
    ];

    public function getImageUrlAttribute()
    {
        // لو فيه صورة
        if ($this->attachment_path) {

            // مسار كامل داخل storage
            $path = storage_path('app/public/' . $this->attachment_path);

            // لو الملف موجود فعليًا
            if (file_exists($path)) {
                return asset('storage/' . $this->attachment_path);
            }
        }

        // غير كذا → صورة افتراضية
        return asset('frontend/assets/images/default_article.jpg');
    }


    /* ================= Relations ================= */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    /* ================= Boot ================= */

    protected static function booted()
    {
        static::deleting(function (Article $article) {

            if (! $article->isForceDeleting()) {
                // Soft delete
                $article->comments()->delete();
                $article->ratings()->delete();
            } else {
                // Force delete
                if ($article->attachment_path) {
                    Storage::disk('public')->delete($article->attachment_path);
                }

                $article->comments()->forceDelete();
                $article->ratings()->forceDelete();
            }
        });
    }
}
