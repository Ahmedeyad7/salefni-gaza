<?php
// app/Http/Controllers/API/NotificationController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // عرض قائمة الإشعارات
    public function index(Request $request)
    {
        $query = Notification::where('user_id', $request->user()->id);

        if ($request->has('unread_only') && $request->unread_only) {
            $query->where('is_read', false);
        }

        $notifications = $query->latest()->paginate($request->per_page ?? 20);

        return NotificationResource::collection($notifications);
    }

    // تحديث إشعار كمقروء
    public function markAsRead(Notification $notification, Request $request)
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'notification' => new NotificationResource($notification),
            'message' => 'تم تحديث الإشعار كمقروء'
        ]);
    }

    // تحديث جميع الإشعارات كمقروءة
    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث جميع الإشعارات كمقروءة'
        ]);
    }

    // حذف إشعار
    public function destroy(Notification $notification, Request $request)
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الإشعار بنجاح'
        ]);
    }

    // عدد الإشعارات غير المقروءة
    public function unreadCount(Request $request)
    {
        $count = Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count
        ]);
    }
}