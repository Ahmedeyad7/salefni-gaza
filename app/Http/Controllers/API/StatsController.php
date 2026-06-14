<?php
// app/Http/Controllers/API/StatsController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    // إحصائيات عامة
    public function general()
    {
        return response()->json([
            'success' => true,
            'stats' => [
                'total_users' => User::count(),
                'total_items' => Item::where('status', 'available')->count(),
                'total_barters' => Transaction::where('status', 'completed')->count(),
                'total_points' => User::sum('points_balance'),
                'total_categories' => Category::where('is_active', true)->count(),
            ]
        ]);
    }

    // إحصائيات المستخدم (للمستخدم المسجل)
    public function userStats(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'غير مصرح'], 401);
        }

        return response()->json([
            'success' => true,
            'stats' => [
                'my_items_count' => Item::where('seller_id', $user->id)->count(),
                'my_offers_count' => \App\Models\Offer::where('offered_by', $user->id)->count(),
                'received_offers_count' => \App\Models\Offer::whereHas('item', function($q) use ($user) {
                    $q->where('seller_id', $user->id);
                })->count(),
                'completed_barters' => Transaction::where(function($q) use ($user) {
                    $q->where('from_user_id', $user->id)->orWhere('to_user_id', $user->id);
                })->where('status', 'completed')->count(),
                'points_balance' => $user->points_balance,
                'rating' => $user->rating_avg,
            ]
        ]);
    }
}