<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Events\UserRegistered;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\AdminArticleRequest;

class ArticleAdminController extends Controller
{
    public function index()
    {
        $query = Article::with(['author', 'category', 'tags']);

        // 🔍 البحث
        if (request()->filled('q')) {
            $search = request('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas(
                        'author',
                        fn ($q) =>
                        $q->where('name', 'like', "%{$search}%")
                    );
            });
        }

        // 🔖 فلترة التاق
        if (request()->filled('tag')) {
            $tagName = request('tag');
            $query->whereHas('tags', function ($q) use ($tagName) {
                $q->where('name', $tagName);
            });
        }

        $articles = $query->paginate(20)->withQueryString();
        $tags = Tag::orderBy('name')->get();

        return view('admin.articles.index', compact('articles', 'tags'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.articles.create', compact('categories', 'tags'));
    }

    public function store(AdminArticleRequest $request)
    {
        $data = $request->validated();

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('articles', 'public');
        }

        $userId = Auth::id();

        $article = Article::create([
            'title'             => $data['title'],
            'short_description' => $data['short_description'] ?? null,
            'content'           => $data['content'],
            'category_id'       => $data['category_id'],
            'user_id'           => $userId ?? abort(403),
            'status'            => $data['status'],
            'attachment_path'   => $attachmentPath,
        ]);

        if ($request->filled('tags')) {
            $article->tags()->sync($request->tags);
        }

        if ($request->filled('new_tag')) {
            $tag = Tag::firstOrCreate(['name' => $request->new_tag]);
            $article->tags()->syncWithoutDetaching([$tag->id]);
        }

        return redirect()
            ->route('admin.articles.index')
            ->with('success', __('admin.Article created successfully.'));
    }

    public function show(Article $article)
    {
        return view('admin.articles.show', compact('article'));
    }

    /**
     * Show edit form.
     */
    public function edit(Article $article)
    {
        // Load categories for select box
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.articles.edit', compact('article', 'categories', 'tags'));
    }

    /**
     * Validate and update.
     * Uses ArticleRequest for validation.
     */
    public function update(AdminArticleRequest $request, Article $article)
    {
        $data = $request->validated();

        $article->update([
            'title'             => $data['title'],
            'short_description' => $data['short_description'] ?? null,
            'content'           => $data['content'],
            'category_id'       => $data['category_id'],
            'status'            => $data['status'], // ✅ الآن تتغير دائمًا
        ]);

        if ($request->hasFile('attachment')) {
            if ($article->attachment_path) {
                Storage::disk('public')->delete($article->attachment_path);
            }

            $article->attachment_path = $request->file('attachment')->store('articles', 'public');
            $article->save();
        }

        $article->tags()->sync($request->tags ?? []);

        if ($request->filled('new_tag')) {
            $tag = Tag::firstOrCreate(['name' => $request->new_tag]);
            $article->tags()->syncWithoutDetaching([$tag->id]);
        }

        return redirect()
            ->route('admin.articles.index', $article->id)
            ->with('success', __('admin.Article updated successfully.'));
    }

    public function destroy(Article $article)
    {
        // soft delete related optional then article
        $article->comments()->delete();
        $article->ratings()->delete();
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', __('admin.Article moved to trash.'));
    }
}
