<?php
// app/Http/Controllers/User/NotificationController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    // عرض قائمة الإشعارات
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Notification::where('user_id', $user->id);
        
        // فلتر حسب حالة القراءة
        if ($request->has('filter') && $request->filter == 'unread') {
            $query->where('is_read', false);
        } elseif ($request->has('filter') && $request->filter == 'read') {
            $query->where('is_read', true);
        }
        
        // فلتر حسب النوع
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        $notifications = $query->latest()->paginate(20);
        
        // إحصائيات
        $stats = [
            'total' => Notification::where('user_id', $user->id)->count(),
            'unread' => Notification::where('user_id', $user->id)->where('is_read', false)->count(),
            'read' => Notification::where('user_id', $user->id)->where('is_read', true)->count(),
            'by_type' => [
                'offer_received' => Notification::where('user_id', $user->id)->where('type', 'offer_received')->count(),
                'offer_accepted' => Notification::where('user_id', $user->id)->where('type', 'offer_accepted')->count(),
                'offer_rejected' => Notification::where('user_id', $user->id)->where('type', 'offer_rejected')->count(),
                'transaction_completed' => Notification::where('user_id', $user->id)->where('type', 'transaction_completed')->count(),
                'dispute_resolved' => Notification::where('user_id', $user->id)->where('type', 'dispute_resolved')->count(),
                'system' => Notification::where('user_id', $user->id)->where('type', 'system')->count(),
            ],
        ];
        
        return view('user.notifications.index', compact('notifications', 'stats'));
    }
    
    // عرض تفاصيل إشعار معين
    public function show(Notification $notification)
    {
        // التحقق من أن الإشعار يخص المستخدم الحالي
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }
        
        // تحديث حالة القراءة
        if (!$notification->is_read) {
            $notification->markAsRead();
        }
        
        return view('user.notifications.show', compact('notification'));
    }
    
    // تحديث إشعار كمقروء
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['success' => false], 403);
        }
        
        $notification->markAsRead();
        
        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return back()->with('success', 'تم تحديث الإشعار كمقروء');
    }
    
    // تحديث جميع الإشعارات كمقروءة
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
        
        return back()->with('success', 'تم تحديث جميع الإشعارات كمقروءة');
    }
    
    // حذف إشعار
    public function destroy(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }
        
        $notification->delete();
        
        return back()->with('success', 'تم حذف الإشعار بنجاح');
    }
    
    // حذف جميع الإشعارات المقروءة
    public function deleteRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', true)
            ->delete();
        
        return back()->with('success', 'تم حذف جميع الإشعارات المقروءة');
    }
    
    // الحصول على عدد الإشعارات غير المقروءة (API)
    public function getUnreadCount()
    {
        $count = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();
        
        return response()->json(['count' => $count]);
    }
}