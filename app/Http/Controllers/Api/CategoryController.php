<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * GET /api/categories
     * عرض كل التصنيفات (مع بحث)
     */
    public function index(Request $request)
    {
        $query = Category::latest();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return response()->json($query->get());
    }

    /**
     * POST /api/categories
     * إنشاء تصنيف جديد (Admin فقط غالبًا)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $category = Category::create($data);

        return response()->json([
            'message' => 'Category created successfully',
            'category' => $category,
        ], 201);
    }

    /**
     * GET /api/categories/{category}
     * عرض تصنيف + مقالاته
     */
    public function show(Category $category)
    {
        $articles = $category->articles()
            ->with(['comments.user', 'ratings'])
            ->withCount(['comments', 'ratings'])
            ->withAvg('ratings', 'rate')
            ->latest()
            ->get();

        return response()->json([
            'category' => $category,
            'articles' => $articles,
        ]);
    }

    /**
     * PUT /api/categories/{category}
     * تعديل تصنيف
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
        ]);

        $category->update($data);

        return response()->json([
            'message' => 'Category updated successfully',
            'category' => $category,
        ]);
    }

    /**
     * DELETE /api/categories/{category}
     * حذف تصنيف (Soft Delete إن وجد)
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully',
        ]);
    }

    /**
     * POST /api/categories/{category}/subscribe
     * اشتراك / إلغاء اشتراك المستخدم في التصنيف
     */
    public function toggleSubscribe(Category $category)
    {
        $user = Auth::user();

        $user->subscribedCategories()->toggle($category->id);

        return response()->json([
            'message' => 'Subscription updated successfully',
        ]);
    }
}
