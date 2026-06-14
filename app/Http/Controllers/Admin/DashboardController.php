<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Item;
use App\Models\Offer;
use App\Models\Transaction;
use App\Models\Dispute;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('is_admin', true)->count(),
            'total_items' => Item::count(),
            'active_items' => Item::where('status', 'available')->count(),
            'total_offers' => Offer::count(),
            'pending_offers' => Offer::where('status', 'pending')->count(),
            'total_transactions' => Transaction::where('status', 'completed')->count(),
            'total_points' => User::sum('points_balance'),
            'total_disputes' => Dispute::count(),
            'open_disputes' => Dispute::where('status', 'open')->count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
        ];
        
        $recentUsers = User::latest()->take(10)->get();
        
        $recentItems = Item::with('seller')->latest()->take(10)->get();
        
        $recentOffers = Offer::with(['item', 'offeredByUser'])->latest()->take(10)->get();
        
        $topUsers = User::orderBy('points_balance', 'desc')->take(5)->get();
        
        return view('admin.dashboard.index', compact(
            'stats',
            'recentUsers',
            'recentItems',
            'recentOffers',
            'topUsers'
        ));
    }
}