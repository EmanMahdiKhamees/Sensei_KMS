<?php

namespace App\Http\Controllers\Api;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CommentController extends Controller
{
    /**
     * POST /api/articles/{article}/comments
     * إضافة تعليق على مقالة
     */
    public function store(Request $request, Article $article)
    {
        $data = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $comment = Comment::create([
            'body'       => $data['body'],
            'user_id'    => $request->user()->id,
            'article_id' => $article->id,
        ]);

        return response()->json([
            'message' => 'Comment added successfully',
            'comment' => $comment->load('user'),
        ], 201);
    }

    /**
     * DELETE /api/comments/{comment}
     * حذف تعليق (صاحب التعليق فقط)
     */
    public function destroy(Request $request, Comment $comment)
    {
        if ($comment->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully'
        ]);
    }
}
