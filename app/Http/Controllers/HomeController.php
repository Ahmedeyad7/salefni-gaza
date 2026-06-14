<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // أحدث السلع المتاحة (بدلاً من العروض)
        $latestItems = Item::with(['seller', 'category'])
            ->where('status', 'available')
            ->latest()
            ->take(6)
            ->get();
        
        // إحصائيات
        $stats = [
            'total_items' => Item::where('status', 'available')->count(),
            'total_users' => User::count(),
            'total_barters' => Transaction::where('status', 'completed')->count(),
        ];
        
        // التصنيفات
        $categories = Category::withCount('items')
            ->where('is_active', true)
            ->take(8)
            ->get();
        
        return view('user.home', compact('latestItems', 'stats', 'categories'));
    }
    
    // دالة البحث
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $items = Item::with(['seller', 'category'])
            ->where('status', 'available')
            ->where(function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%');
            })
            ->paginate(12);
        
        return view('user.search-results', compact('items', 'query'));
    }
    
    // عرض السلع حسب التصنيف
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $items = Item::with(['seller', 'category'])
            ->where('category_id', $category->id)
            ->where('status', 'available')
            ->paginate(12);
        
        return view('user.category-items', compact('category', 'items'));
    }
}