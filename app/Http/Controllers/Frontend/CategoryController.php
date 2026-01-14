<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CategoryStoreRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * عرض كل التصنيفات
     */
    public function index(Request $request)
    {
        $query = Category::latest();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->get();

        return view('frontend.categories.index', compact('categories'));
    }
    /**
     * Show the form for creating a new resource.
     * صفحة إنشاء تصنيف جديد
     */
    public function create()
    {
        return view('frontend.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     * حفظ التصنيف الجديد
     */
    public function store(CategoryStoreRequest $request)
    {
        $data = $request->validated();

        Category::create([
            'name'        => $data['name']        ?? null,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', __('frontend.categories.flash_created'));
    }

    /**
     * Display the specified resource.
     * عرض تفاصيل التصنيف
     */
    public function show(Category $category)
    {
        $articles = $category->articles()
            ->with(['comments.user', 'ratings'])
            ->withCount(['comments', 'ratings'])
            ->withAvg('ratings', 'rate')
            ->latest()
            ->get();

        return view('frontend.categories.show', compact('category', 'articles'));
    }

    /**
     * Show the form for editing the specified resource.
     * صفحة تعديل التصنيف
     */
    public function edit(Category $category)
    {
        return view('frontend.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     * حفظ تعديل التصنيف
     */
    public function update(CategoryStoreRequest $request, Category $category)
    {
        $data = $request->validated();

        $category->update([
            'name'        => $data['name']        ?? null,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success',  __('frontend.categories.flash_updated'));
    }
    /**
     * Remove the specified resource from storage.
     * حذف التصنيف
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success',  __('frontend.categories.flash_deleted'));
    }

    public function toggleSubscribe(Category $category)
    {
        Auth::user()
            ->subscribedCategories()
            ->toggle($category->id);

        return back()->with('success', __('frontend.categories.subscription_updated'));
    }
}
