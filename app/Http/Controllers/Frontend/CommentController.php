<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Requests\CommentRequest;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * إضافة تعليق على مقالة معيّنة
     */
    public function store(CommentRequest $request, Article $article)
    {
        $data = $request->validated();

        Comment::create([
            'body'       => $data['body'],
            'user_id'    => Auth::id(),
            'article_id' => $article->id,
        ]);

        return back()->with('success', __('frontend.comments.flash_added'));
    }

    /**
     * حذف تعليق (صاحب التعليق فقط في الـ Frontend)
     * الحذف الكامل والإداري نتركه للـ Dashboard لاحقًا
     */
    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            abort(403);
        }

        $articleId = $comment->article_id;

        $comment->delete();

        return redirect()
            ->route('articles.show', $articleId)
            ->with('success', __('frontend.comments.flash_deleted'));
    }
}
