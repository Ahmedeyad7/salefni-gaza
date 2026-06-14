<?php
// app/Http/Controllers/API/FavoriteController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Item;
use App\Http\Resources\FavoriteResource;
use App\Http\Resources\ItemResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // عرض قائمة المفضلة
    public function index(Request $request)
    {
        $favorites = Favorite::with(['item', 'item.seller', 'item.category'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate($request->per_page ?? 15);

        return FavoriteResource::collection($favorites);
    }

    // تبديل حالة المفضلة (إضافة/إزالة)
    public function toggle(Item $item, Request $request)
    {
        $favorite = Favorite::where('user_id', $request->user()->id)
            ->where('item_id', $item->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $is_favorite = false;
            $message = 'تم إزالة السلعة من المفضلة';
        } else {
            Favorite::create([
                'user_id' => $request->user()->id,
                'item_id' => $item->id,
            ]);
            $is_favorite = true;
            $message = 'تم إضافة السلعة إلى المفضلة';
        }

        return response()->json([
            'success' => true,
            'is_favorite' => $is_favorite,
            'message' => $message
        ]);
    }

    // إزالة من المفضلة
    public function destroy(Favorite $favorite, Request $request)
    {
        if ($favorite->user_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم إزالة السلعة من المفضلة'
        ]);
    }

    // التحقق من حالة المفضلة
    public function check(Item $item, Request $request)
    {
        $is_favorite = Favorite::where('user_id', $request->user()->id)
            ->where('item_id', $item->id)
            ->exists();

        return response()->json([
            'success' => true,
            'is_favorite' => $is_favorite
        ]);
    }
}