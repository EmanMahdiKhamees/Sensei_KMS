<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    public function index()
    {
        $query = Article::onlyTrashed()->with(['author', 'category']);

        if ($search = request('q')) {
            $query->where('title', 'like', "%{$search}%");
        }

        $trashedArticles = $query
            ->latest('deleted_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.trash.index', compact('trashedArticles'));
    }

    public function restoreArticle($id)
    {
        $article = Article::onlyTrashed()->findOrFail($id);
        $article->restore();
        // also restore comments/ratings if needed:
        $article->comments()->withTrashed()->restore();
        $article->ratings()->withTrashed()->restore();

        return redirect()->route('admin.trash.index')->with('success', __('Article restored.'));
    }

    public function forceDeleteArticle($id)
    {
        $article = Article::onlyTrashed()->findOrFail($id);
        // force delete related first
        $article->comments()->withTrashed()->forceDelete();
        $article->ratings()->withTrashed()->forceDelete();
        $article->forceDelete();

        return redirect()->route('admin.trash.index')->with('success', __('Article permanently deleted.'));
    }
}
