<?php

namespace App\Http\Controllers\Api;

use App\Models\Article;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('status', 'published')
            ->with(['comments.user', 'ratings', 'tags'])
            ->withCount(['comments', 'ratings'])
            ->withAvg('ratings', 'rate')
            ->latest();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(
                fn($q) =>
                $q->where('title', 'like', "%$search%")
                    ->orWhere('short_description', 'like', "%$search%")
                    ->orWhere('content', 'like', "%$search%")
            );
        }

        if ($request->filled('tag')) {
            $query->whereHas(
                'tags',
                fn($q) =>
                $q->where('name', $request->tag)
            );
        }

        return response()->json($query->get());
    }

    public function myArticles(Request $request, $id)
    {
        $authUser = $request->user();

        if ($authUser->id != $id && !$authUser->hasRole('admin')) {
            return response()->json([
                'message' => 'Unauthorized access'
            ], 403);
        }

        $query = Article::where('user_id', $id)->latest();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhere('content', 'like', "%$search%");
            });
        }

        return response()->json($query->get());
    }

    public function store(ArticleRequest $request)
    {
        $user = $request->user();

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        $data = $request->validated();

        // 🔥 احذفي attachment من البيانات
        unset($data['attachment']);

        $status = $user->hasAnyRole(['admin', 'manager'])
            ? 'published'
            : ($request->action === 'submit' ? 'pending' : 'draft');

        $article = Article::create([
            ...$data,
            'user_id' => $user->id,
            'attachment_path' => $attachmentPath,
            'status' => $status,
        ]);

        $article->tags()->sync($request->tags ?? []);

        return response()->json([
            'message' => 'Article created',
            'article' => $article
        ], 201);
    }

    public function show(Request $request, Article $article)
    {
        if ($article->status !== 'published' && $article->user_id !== $request->user()->id) {
            abort(404);
        }

        return response()->json($article->load(['comments.user', 'ratings', 'tags']));
    }

    public function update(Request $request, Article $article)
    {
        // 🔐 صاحب المقال فقط
        if ($article->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        // 🔐 لا تعديل إلا draft / pending
        if (!in_array($article->status, ['draft', 'pending'])) {
            return response()->json([
                'message' => 'Only draft or pending articles can be updated'
            ], 403);
        }

        // ✅ التحقق (جزئي)
        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'short_description' => ['sometimes', 'nullable', 'string'],
            'content' => ['sometimes', 'string'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'attachment' => ['sometimes', 'file'],
            'tags' => ['sometimes', 'array'],
        ]);

        // 📎 رفع صورة (مرة واحدة فقط)
        if ($request->hasFile('attachment')) {

            if ($article->attachment_path) {
                Storage::disk('public')->delete($article->attachment_path);
            }

            $article->attachment_path =
                $request->file('attachment')->store('attachments', 'public');
        }

        // ❌ لا نحاول تحديث attachment كـ column
        unset($data['attachment']);

        // ✏️ تحديث جزئي
        $article->update($data);

        // 🏷️ تحديث التاقات لو موجودة
        if ($request->filled('tags')) {
            $article->tags()->sync($request->tags);
        }

        return response()->json([
            'message' => 'Article updated successfully',
            'article' => $article
        ]);
    }

    public function submit(Article $article, Request $request)
    {
        abort_if($article->user_id !== $request->user()->id, 403);
        abort_if($article->status !== 'draft', 403);

        $article->update(['status' => 'pending']);

        return response()->json(['message' => 'Submitted for review']);
    }

    public function destroy(Request $request, Article $article)
    {
        // صاحب المقال فقط
        if ($article->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        // لا يسمح بحذف إلا draft أو pending
        if (!in_array($article->status, ['draft', 'pending'])) {
            return response()->json([
                'message' => 'Only draft or pending articles can be deleted'
            ], 403);
        }

        $article->delete(); // ✅ soft delete

        return response()->json([
            'message' => 'Article deleted successfully'
        ], 200);
    }
}
