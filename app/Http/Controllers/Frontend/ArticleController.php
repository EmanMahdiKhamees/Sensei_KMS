<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tag;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Exports\ArticleExport;
use App\Imports\ArticleImport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\ArticleRequest;
use Illuminate\Support\Facades\Storage;
use App\Notifications\NewArticleInCategory;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     * عرض المقالات المنشورة فقط (Knowledge Base)
     */
    public function index(Request $request)
    {
        $search = $request->get('q');
        $tag = $request->get('tag');

        $query = Article::where('status', 'published')
            ->with(['tags', 'comments.user', 'ratings'])
            ->withCount(['comments', 'ratings'])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($tag) {
            $query->whereHas('tags', function ($q) use ($tag) {
                $q->where('name', $tag);
            });
        }

        $articles = $query->paginate(9)->withQueryString();
        $tags = Tag::orderBy('name')->get();

        return view('frontend.articles.index', compact('articles', 'tags', 'search', 'tag'));
    }


    /**
     * عرض مقالات المستخدم نفسه بكل الحالات (draft, pending, published, rejected)
     */

    public function myArticles(Request $request)
    {
        $query = Article::where('user_id', Auth::id())
            ->latest();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->get();

        return view('frontend.articles.my', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     * صفحة إضافة مقالة جديدة
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::orderBy('name')->get();

        return view('frontend.articles.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     * حفظ المقالة الجديدة (draft أو pending)
     */
    public function store(ArticleRequest $request)
    {
        $data = $request->validated();

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'manager'])) {
            $status = 'published';
        } else {
            $action = $request->input('action');
            $status = $action === 'submit' ? 'pending' : 'draft';
        }

        $article = Article::create([
            'title'             => $data['title'],
            'short_description' => $data['short_description'] ?? null,
            'content'           => $data['content'],
            'category_id'       => $data['category_id'],
            'user_id'           => $user->id,
            'attachment_path'   => $attachmentPath,
            'status'            => $status,
        ]);

        if ($request->filled('tags')) {
            $article->tags()->sync($request->tags);
        }

        if ($request->filled('new_tag')) {
            $tag = Tag::firstOrCreate(['name' => $request->new_tag]);
            $article->tags()->syncWithoutDetaching($tag->id);
        }

        $subscribers = $article->category->subscribers;

        foreach ($subscribers as $user) {
            $user->notify(new NewArticleInCategory($article));
        }

        return redirect()
            ->route('articles.my')
            ->with('success', __('frontend.articles.flash_created'));
    }

    /**
     * Display the specified resource.
     * صفحة تفاصيل المقال
     */
    public function show(Article $article)
    {
        // لو المقال غير منشور، لا نعرضه إلا لصاحبه
        if ($article->status !== 'published' && $article->user_id !== Auth::id()) {
            abort(404);
        }

        return view('frontend.articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     * تعديل المقال (مسودة أو مرفوضة فقط)
     */
    public function edit(Article $article)
    {
        // بس صاحب المقال
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        // مسموح التعديل فقط لو المقال draft أو pending
        if (!in_array($article->status, ['draft', 'pending'])) {
            return redirect()
                ->route('articles.my')
                ->with('success', __('frontend.articles.only_editable_draft_pending'));
        }

        $categories = Category::all();
        $tags = Tag::orderBy('name')->get();

        return view('frontend.articles.edit', compact('article', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     * حفظ تعديل المقال (مع إمكانية إعادة الإرسال للمراجعة)
     */
    public function update(ArticleRequest $request, Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($article->status, ['draft', 'pending'])) {
            return redirect()
                ->route('articles.my')
                ->with('success', __('frontend.articles.only_editable_draft_pending'));
        }

        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            if ($article->attachment_path) {
                Storage::disk('public')->delete($article->attachment_path);
            }

            $article->attachment_path = $request->file('attachment')->store('attachments', 'public');
        }

        $article->title             = $data['title'] ?? null;
        $article->short_description = $data['short_description'] ?? null;
        $article->content           = $data['content'] ?? null;
        $article->category_id       = $data['category_id'];

        $article->tags()->sync($request->tags ?? []);
        if ($request->filled('new_tag')) {
            $tag = Tag::firstOrCreate(['name' => $request->new_tag]);
            $article->tags()->syncWithoutDetaching($tag->id);
        }

        $action = $request->input('action');

        if ($article->status === 'draft') {
            $article->status = ($action === 'submit') ? 'pending' : 'draft';
        } elseif ($article->status === 'pending') {
            $article->status = 'pending';
        }

        $article->save();

        return redirect()
            ->route('articles.my')
            ->with('success', __('frontend.articles.flash_updated'));
    }

    /**
     * إرسال المقال من Draft/Rejected إلى Pending
     */
    public function submitForReview(Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        // نسمح بالإرسال فقط لو المقال draft
        if ($article->status !== 'draft') {
            return redirect()
                ->route('articles.my')
                ->with('success', __('frontend.articles.only_draft_can_submit'));
        }

        $article->status = 'pending';
        $article->save();

        return redirect()
            ->route('articles.my')
            ->with('success',  __('frontend.articles.flash_submitted'));
    }

    public function destroy(Article $article)
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        // تقدر تغيّر السياسة هنا:
        // هل تسمح فقط بحذف draft + pending ؟
        if (!in_array($article->status, ['draft', 'pending'])) {
            return redirect()
                ->route('articles.my')
                ->with('success', __('frontend.articles.cannot_delete_published'));
        }

        // هذا الآن سوفت ديليت + سوفت ديليت للتعليقات والتقييم (بفضل booted في المودل)
        $article->delete();
        $article->comments()->delete();
        $article->ratings()->delete();

        return redirect()
            ->route('articles.my')
            ->with('success', __('frontend.articles.flash_deleted'));
    }

    public function uploadExcel(Request $r)
    {
        Excel::import(new ArticleImport, $r->file('up'));
        return redirect()->route('articles.index')
            ->with('success', __('frontend.excel.import_success'));
    }

    public function export()
    {
        return Excel::download(new ArticleExport, 'articles.xlsx');
    }
}
