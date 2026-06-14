<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\User;
use App\Models\Item;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // عرض قائمة المفضلة
    public function index(Request $request)
    {
        $query = Favorite::with(['user', 'item', 'item.seller', 'item.category']);
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->whereHas('user', function($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->search . '%')
                       ->orWhere('phone', 'like', '%' . $request->search . '%');
                })->orWhereHas('item', function($q2) use ($request) {
                    $q2->where('name', 'like', '%' . $request->search . '%');
                });
            });
        }
        
        // فلتر حسب المستخدم
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        
        // فلتر حسب السلعة
        if ($request->has('item_id') && $request->item_id) {
            $query->where('item_id', $request->item_id);
        }
        
        $favorites = $query->latest()->paginate(20);
        
        // إحصائيات
        $stats = [
            'total' => Favorite::count(),
            'total_users' => Favorite::distinct('user_id')->count('user_id'),
            'total_items' => Favorite::distinct('item_id')->count('item_id'),
            'top_users' => Favorite::select('user_id')
                ->with('user')
                ->selectRaw('count(*) as total')
                ->groupBy('user_id')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get(),
            'top_items' => Favorite::select('item_id')
                ->with('item')
                ->selectRaw('count(*) as total')
                ->groupBy('item_id')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get(),
        ];
        
        $users = User::orderBy('name')->get();
        $items = Item::orderBy('name')->get();
        
        return view('admin.favorites.index', compact('favorites', 'stats', 'users', 'items'));
    }
    
    // عرض تفاصيل مفضلة معينة
    public function show(Favorite $favorite)
    {
        $favorite->load(['user', 'item', 'item.seller', 'item.category']);
        
        return view('admin.favorites.show', compact('favorite'));
    }
    
    // حذف مفضلة
    public function destroy(Favorite $favorite)
    {
        $favorite->delete();
        
        return redirect()->route('admin.favorites.index')
            ->with('success', 'تم حذف المفضلة بنجاح');
    }
    
    // حذف جميع مفضلات مستخدم
    public function clearUserFavorites(User $user)
    {
        Favorite::where('user_id', $user->id)->delete();
        
        return back()->with('success', 'تم حذف جميع مفضلات المستخدم بنجاح');
    }
    
    // عرض أكثر السلع تفضيلاً
    public function topItems()
    {
        $topItems = Favorite::select('item_id')
            ->with('item', 'item.seller', 'item.category')
            ->selectRaw('count(*) as favorites_count')
            ->groupBy('item_id')
            ->orderBy('favorites_count', 'desc')
            ->paginate(20);
        
        return view('admin.favorites.top-items', compact('topItems'));
    }
    
    // عرض أكثر المستخدمين تفضيلاً
    public function topUsers()
    {
        $topUsers = Favorite::select('user_id')
            ->with('user')
            ->selectRaw('count(*) as favorites_count')
            ->groupBy('user_id')
            ->orderBy('favorites_count', 'desc')
            ->paginate(20);
        
        return view('admin.favorites.top-users', compact('topUsers'));
    }
    
    // تصدير المفضلات إلى CSV
    public function export(Request $request)
    {
        $query = Favorite::with(['user', 'item']);
        
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        
        $favorites = $query->get();
        
        $filename = 'favorites_export_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($handle, [
            '#', 'المستخدم', 'رقم الهاتف', 'السلعة', 'سعر السلعة', 'تاريخ الإضافة'
        ]);
        
        foreach ($favorites as $favorite) {
            fputcsv($handle, [
                $favorite->id,
                $favorite->user->name,
                $favorite->user->phone,
                $favorite->item->name,
                $favorite->item->requested_points . ' نقطة',
                $favorite->created_at->format('Y-m-d H:i'),
            ]);
        }
        
        fclose($handle);
        exit;
    }
}