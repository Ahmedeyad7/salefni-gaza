<?php
// app/Http/Controllers/API/CategoryController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // عرض جميع التصنيفات
    public function index(Request $request)
    {
        $query = Category::withCount('items')
            ->where('is_active', true);

        if ($request->has('parent_only')) {
            $query->whereNull('parent_id');
        }

        $categories = $query->orderBy('sort_order')->get();

        return response()->json([
            'success' => true,
            'categories' => CategoryResource::collection($categories)
        ]);
    }

    // عرض تصنيف محدد
    public function show(Category $category)
    {
        $category->load(['parent', 'children']);
        
        return response()->json([
            'success' => true,
            'category' => new CategoryResource($category)
        ]);
    }

    // عرض شجرة التصنيفات
    public function tree()
    {
        $categories = Category::with(['children', 'children.children'])
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'categories' => CategoryResource::collection($categories)
        ]);
    }
}