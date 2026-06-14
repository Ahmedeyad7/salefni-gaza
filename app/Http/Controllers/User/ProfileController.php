<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    // عرض صفحة الملف الشخصي
    public function index()
    {
        $user = auth()->user();
        
        // إحصائيات المستخدم
        $stats = [
            'items_count' => $user->items()->count(),
            'active_items' => $user->items()->where('status', 'available')->count(),
            'offers_made' => $user->offersMade()->count(),
            'offers_received' => $user->offersReceived()->count(),
            'successful_barters' => $user->successful_barters,
            'total_points' => $user->points_balance,
            'rating' => $user->rating_avg,
            'total_ratings' => $user->total_ratings,
        ];
        
        // آخر نشاطات المستخدم
        $recentItems = $user->items()->latest()->take(5)->get();
        $recentOffers = $user->offersMade()->latest()->take(5)->get();
        
        return view('user.profile.index', compact('user', 'stats', 'recentItems', 'recentOffers'));
    }
    
    // عرض نموذج تعديل الملف الشخصي
    public function edit()
    {
        $user = auth()->user();
        return view('user.profile.edit', compact('user'));
    }
    
    // تحديث الملف الشخصي
    public function update(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users')->ignore($user->id),
            ],
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'location_area' => 'required|in:شمال غزة,غزة,الوسطى,خان يونس,رفح',
            'neighborhood' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'remove_avatar' => 'nullable|boolean',
        ]);
        
        $data = $request->except(['_token', '_method', 'avatar', 'remove_avatar']);
        
        // معالجة الصورة
        if ($request->hasFile('avatar')) {
            // حذف الصورة القديمة
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        
        // حذف الصورة إذا طلب المستخدم ذلك
        if ($request->has('remove_avatar') && $request->remove_avatar == true) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = null;
        }
        
        $user->update($data);
        
        return redirect()->route('user.profile.index')
            ->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }
    
    // عرض نموذج تغيير كلمة المرور
    public function changePasswordForm()
    {
        return view('user.profile.change-password');
    }
    
    // تغيير كلمة المرور
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        $user = auth()->user();
        
        // التحقق من كلمة المرور الحالية
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
        }
        
        // تحديث كلمة المرور
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        
        return redirect()->route('user.profile.index')
            ->with('success', 'تم تغيير كلمة المرور بنجاح');
    }
    
    // عرض نشاطات المستخدم
    public function activity()
    {
        $user = auth()->user();
        
        $activities = collect()
            ->merge($user->items()->latest()->take(10)->get()->map(function($item) {
                return [
                    'type' => 'item',
                    'title' => 'أضفت سلعة جديدة: ' . $item->name,
                    'date' => $item->created_at,
                    'link' => route('user.items.show', $item),
                ];
            }))
            ->merge($user->offersMade()->latest()->take(10)->get()->map(function($offer) {
                return [
                    'type' => 'offer',
                    'title' => 'قدمت عرضاً على سلعة: ' . $offer->item->name,
                    'date' => $offer->created_at,
                    'link' => route('user.items.show', $offer->item),
                ];
            }))
            ->merge($user->transactionsFrom()->latest()->take(10)->get()->map(function($transaction) {
                return [
                    'type' => 'transaction',
                    'title' => 'أرسلت ' . $transaction->points_amount . ' نقطة إلى ' . $transaction->toUser->name,
                    'date' => $transaction->created_at,
                    'link' => route('user.transactions.show', $transaction),
                ];
            }))
            ->sortByDesc('date')
            ->take(20);
        
        return view('user.profile.activity', compact('activities'));
    }
    
    // عرض ملف مستخدم آخر (عام)
    public function show(User $user)
    {
        // التحقق من أن المستخدم غير محظور
        if ($user->is_banned) {
            abort(404, 'المستخدم غير متاح');
        }
        
        $stats = [
            'items_count' => $user->items()->where('status', 'available')->count(),
            'successful_barters' => $user->successful_barters,
            'rating' => $user->rating_avg,
            'total_ratings' => $user->total_ratings,
            'joined_date' => $user->created_at->format('M Y'),
        ];
        
        $items = $user->items()->where('status', 'available')->latest()->take(8)->get();
        
        return view('user.profile.show', compact('user', 'stats', 'items'));
    }
}