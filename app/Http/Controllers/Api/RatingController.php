<?php

namespace App\Http\Controllers\Api;

use App\Models\Article;
use App\Models\Rating;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RatingController extends Controller
{
    /**
     * POST /api/articles/{article}/rate
     * إضافة أو تحديث تقييم لمقال
     */
    public function store(Request $request, Article $article)
    {
        $data = $request->validate([
            'rate' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $rating = Rating::updateOrCreate(
            [
                'user_id'    => $request->user()->id,
                'article_id' => $article->id,
            ],
            [
                'rate' => $data['rate'],
            ]
        );

        return response()->json([
            'message' => 'Rating saved successfully',
            'rating'  => $rating,
        ], 200);
    }
}
