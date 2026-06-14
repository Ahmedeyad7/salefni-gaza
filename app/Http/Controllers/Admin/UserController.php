<?php

// app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // عرض قائمة المستخدمين
    public function index(Request $request)
    {
        $query = User::query();

        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            });
        }

        // فلتر حسب النوع
        if ($request->has('type') && $request->type) {
            if ($request->type === 'admin') {
                $query->where('is_admin', true);
            } elseif ($request->type === 'user') {
                $query->where('is_admin', false);
            }
        }

        // فلتر حسب الحالة
        if ($request->has('status') && $request->status) {
            if ($request->status === 'active') {
                $query->where('is_active', true)->where('is_banned', false);
            } elseif ($request->status === 'banned') {
                $query->where('is_banned', true);
            }
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    // عرض تفاصيل مستخدم
    public function show(User $user)
    {
        $stats = [
            'items_count' => $user->items()->count(),
            'offers_made' => $user->offersMade()->count(),
            'offers_received' => $user->offersReceived()->count(),
            'transactions_count' => $user->allTransactions()->count(),
            'successful_barters' => $user->successful_barters,
            'points_balance' => $user->points_balance,
        ];

        $recentItems = $user->items()->latest()->take(10)->get();
        $recentOffers = $user->offersMade()->latest()->take(10)->get();
        $recentTransactions = $user->allTransactions()->latest()->take(10)->get();

        return view('admin.users.show', compact('user', 'stats', 'recentItems', 'recentOffers', 'recentTransactions'));
    }

    // عرض نموذج إضافة أدمن جديد
    public function createAdmin()
    {
        return view('admin.users.create-admin');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'location_area' => 'required|in:شمال غزة,غزة,الوسطى,خان يونس,رفح',
            'neighborhood' => 'nullable|string|max:100',
            'points_balance' => 'integer|min:0',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'location_area' => $request->location_area,
            'neighborhood' => $request->neighborhood,
            'avatar' => $avatarPath,
            'points_balance' => $request->points_balance ?? 50,
            'is_admin' => $request->is_admin ?? false,
            'is_active' => $request->is_active ?? true,
            'is_banned' => false,
        ]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'تم إنشاء المستخدم بنجاح');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
        'email' => 'nullable|email|unique:users,email,' . $user->id,
        'password' => 'nullable|string|min:8|confirmed',
        'location_area' => 'required|in:شمال غزة,غزة,الوسطى,خان يونس,رفح',
        'neighborhood' => 'nullable|string|max:100',
        'points_balance' => 'integer|min:0',
        'is_admin' => 'boolean',
        'is_active' => 'boolean',
        'is_banned' => 'boolean',
        'ban_reason' => 'nullable|string',
        'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'remove_avatar' => 'nullable|boolean',
    ]);
    
    // منع تعطيل أو تغيير صلاحية الأدمن الوحيد
    if ($user->is_admin && User::where('is_admin', true)->count() === 1) {
        if ($request->is_admin == false || $request->is_active == false) {
            return back()->with('error', 'لا يمكنك تعديل صلاحية أو تعطيل المدير الوحيد في النظام');
        }
    }
    
    $data = $request->except(['_token', '_method', 'password', 'avatar', 'remove_avatar']);
    
    // معالجة كلمة المرور
    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }
    
    // معالجة الصورة
    if ($request->hasFile('avatar')) {
        // حذف الصورة القديمة إذا وجدت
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
    
    return redirect()->route('admin.users.show', $user)
        ->with('success', 'تم تحديث بيانات المستخدم بنجاح');
}

    public function toggleAdmin(User $user)
    {
        if ($user->is_admin && User::where('is_admin', true)->count() === 1) {
            return back()->with('error', 'لا يمكنك إزالة صلاحية المدير الوحيد في النظام');
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        $status = $user->is_admin ? 'مدير' : 'مستخدم عادي';

        return back()->with('success', "تم تغيير صلاحية المستخدم إلى: {$status}");
    }

    // حظر/إلغاء حظر مستخدم
    public function toggleBan(Request $request, User $user)
    {
        if ($user->is_admin) {
            return back()->with('error', 'لا يمكنك حظر مدير');
        }

        $user->update([
            'is_banned' => ! $user->is_banned,
            'ban_reason' => $user->is_banned ? null : $request->reason,
        ]);

        $status = $user->is_banned ? 'محظور' : 'تم رفع الحظر';

        return back()->with('success', "تم {$status} بنجاح");
    }

    // تعديل رصيد النقاط
    public function adjustPoints(Request $request, User $user)
    {
        $request->validate([
            'points' => 'required|integer|min:-10000|max:10000',
            'reason' => 'required|string',
        ]);

        $user->addPoints($request->points, 'تعديل إداري: '.$request->reason);

        $message = $request->points > 0
            ? "تم إضافة {$request->points} نقطة للمستخدم"
            : 'تم خصم '.abs($request->points).' نقطة من المستخدم';

        return back()->with('success', $message);
    }

    // حذف مستخدم
    public function destroy(User $user)
    {
        // منع حذف المدير الوحيد
        if ($user->is_admin && User::where('is_admin', true)->count() === 1) {
            return back()->with('error', 'لا يمكنك حذف المدير الوحيد في النظام');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'تم حذف المستخدم بنجاح');
    }
}
