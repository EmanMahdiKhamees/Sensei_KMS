<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\CategoryStoreRequest;

class CategoryAdminController extends Controller
{
    public function index()
    {
        $query = Category::withCount('articles');

        if ($search = request('q')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $categories = $query
            ->paginate(20)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(CategoryStoreRequest $r)
    {
        $data = $r->validated();

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('admin.Category created.'));
    }

    public function show(Category $category)
    {
        // load some relations if needed (e.g., articles)
        $category->load(['articles' => function ($q) {
            $q->latest()->limit(10);
        }]);

        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryStoreRequest $r, Category $category)
    {
        $data = $r->validated();

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('admin.Category updated.'));
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('admin.Category deleted.'));
    }
}
