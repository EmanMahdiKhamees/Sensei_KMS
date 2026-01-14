<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Rating;
use App\Models\Article;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\RatingRequest;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(RatingRequest $request, Article $article)
    {
        $data = $request->validated();

        Rating::updateOrCreate(
            [
                'user_id'    => Auth::id(),
                'article_id' => $article->id,
            ],
            [
                'rate' => $data['rate'],
            ]
        );

        return back()->with('success', __('frontend.rating.flash_saved'));
    }
}
