<?php
// app/Http/Controllers/User/FavoriteController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    // عرض قائمة المفضلات
    public function index()
    {
        $user = Auth::user();
        
        $favorites = Favorite::with(['item', 'item.seller', 'item.category'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);
        
        $stats = [
            'total' => Favorite::where('user_id', $user->id)->count(),
        ];
        
        return view('user.favorites.index', compact('favorites', 'stats'));
    }
    
    // إضافة سلعة إلى المفضلة
    public function add(Item $item)
    {
        $user = Auth::user();
        
        // التحقق من وجودها بالفعل
        $exists = Favorite::where('user_id', $user->id)
            ->where('item_id', $item->id)
            ->exists();
        
        if ($exists) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'السلعة موجودة بالفعل في المفضلة']);
            }
            return back()->with('info', 'هذه السلعة موجودة بالفعل في مفضلتك');
        }
        
        Favorite::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
        ]);
        
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'تم إضافة السلعة إلى المفضلة']);
        }
        
        return back()->with('success', 'تم إضافة السلعة إلى المفضلة');
    }
    
    // إزالة سلعة من المفضلة
    public function remove(Item $item)
    {
        $user = Auth::user();
        
        Favorite::where('user_id', $user->id)
            ->where('item_id', $item->id)
            ->delete();
        
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'تم إزالة السلعة من المفضلة']);
        }
        
        return back()->with('success', 'تم إزالة السلعة من المفضلة');
    }
    
    // تبديل حالة المفضلة (إضافة/إزالة)
    public function toggle(Item $item)
    {
        $user = Auth::user();
        
        $favorite = Favorite::where('user_id', $user->id)
            ->where('item_id', $item->id)
            ->first();
        
        if ($favorite) {
            $favorite->delete();
            $isFavorite = false;
            $message = 'تم إزالة السلعة من المفضلة';
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'item_id' => $item->id,
            ]);
            $isFavorite = true;
            $message = 'تم إضافة السلعة إلى المفضلة';
        }
        
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_favorite' => $isFavorite,
                'message' => $message
            ]);
        }
        
        return back()->with('success', $message);
    }
    
    // حذف مفضلة محددة
    public function destroy(Favorite $favorite)
    {
        // التأكد من أن المفضلة تخص المستخدم الحالي
        if ($favorite->user_id !== Auth::id()) {
            abort(403);
        }
        
        $favorite->delete();
        
        return redirect()->route('user.favorites.index')
            ->with('success', 'تم حذف العنصر من المفضلة');
    }
    
    // التحقق من حالة المفضلة (API)
    public function check(Item $item)
    {
        $user = Auth::user();
        $isFavorite = Favorite::where('user_id', $user->id)
            ->where('item_id', $item->id)
            ->exists();
        
        return response()->json(['is_favorite' => $isFavorite]);
    }
}