<?php
// app/Http/Controllers/Admin/NotificationController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{

public function broadcastForm()
{
    return view('admin.notifications.broadcast');
}
    // عرض قائمة الإشعارات
    public function index(Request $request)
    {
        $query = Notification::with(['user']);
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('body', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->search . '%')
                         ->orWhere('phone', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // فلتر حسب الحالة
        if ($request->has('status') && $request->status !== '') {
            if ($request->status == 'read') {
                $query->where('is_read', true);
            } elseif ($request->status == 'unread') {
                $query->where('is_read', false);
            }
        }
        
        // فلتر حسب النوع
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        // فلتر حسب المستخدم
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        
        // فلتر حسب التاريخ
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $notifications = $query->latest()->paginate(20);
        
        // إحصائيات
        $stats = [
            'total' => Notification::count(),
            'unread' => Notification::where('is_read', false)->count(),
            'read' => Notification::where('is_read', true)->count(),
            'by_type' => [
                'offer_received' => Notification::where('type', 'offer_received')->count(),
                'offer_accepted' => Notification::where('type', 'offer_accepted')->count(),
                'offer_rejected' => Notification::where('type', 'offer_rejected')->count(),
                'transaction_completed' => Notification::where('type', 'transaction_completed')->count(),
                'dispute_resolved' => Notification::where('type', 'dispute_resolved')->count(),
                'system' => Notification::where('type', 'system')->count(),
            ],
        ];
        
        $users = User::orderBy('name')->get();
        
        return view('admin.notifications.index', compact('notifications', 'stats', 'users'));
    }
    
    // عرض تفاصيل إشعار معين
    public function show(Notification $notification)
    {
        $notification->load('user');
        
        // تحديث حالة القراءة إذا كانت غير مقروءة
        if (!$notification->is_read) {
            $notification->markAsRead();
        }
        
        return view('admin.notifications.show', compact('notification'));
    }
    
    // عرض نموذج إرسال إشعار جديد
    public function create()
    {
        $users = User::where('is_banned', false)->orderBy('name')->get();
        
        return view('admin.notifications.create', compact('users'));
    }
    
    // إرسال إشعار جديد
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:offer_received,offer_accepted,offer_rejected,transaction_completed,dispute_resolved,system',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'data' => 'nullable|array',
        ]);
        
        $notification = Notification::create([
            'user_id' => $request->user_id,
            'type' => $request->type,
            'title' => $request->title,
            'body' => $request->body,
            'data' => $request->data,
            'is_read' => false,
        ]);
        
        return redirect()->route('admin.notifications.show', $notification)
            ->with('success', 'تم إرسال الإشعار بنجاح');
    }
    
    // إرسال إشعار لجميع المستخدمين
    public function broadcast(Request $request)
    {
        $request->validate([
            'type' => 'required|in:offer_received,offer_accepted,offer_rejected,transaction_completed,dispute_resolved,system',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'data' => 'nullable|array',
        ]);
        
        $users = User::where('is_banned', false)->get();
        $count = 0;
        
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => $request->type,
                'title' => $request->title,
                'body' => $request->body,
                'data' => $request->data,
                'is_read' => false,
            ]);
            $count++;
        }
        
        return redirect()->route('admin.notifications.index')
            ->with('success', "تم إرسال الإشعار إلى {$count} مستخدم بنجاح");
    }
    
    // تحديث حالة إشعار (قراءة/غير مقروء)
    public function toggleRead(Notification $notification)
    {
        if ($notification->is_read) {
            $notification->markAsUnread();
            $message = 'تم تغيير حالة الإشعار إلى غير مقروء';
        } else {
            $notification->markAsRead();
            $message = 'تم تغيير حالة الإشعار إلى مقروء';
        }
        
        return back()->with('success', $message);
    }
    
    // تحديث حالة جميع الإشعارات
    public function markAllAsRead()
    {
        Notification::where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        
        return back()->with('success', 'تم تحديث جميع الإشعارات كمقروءة');
    }
    
    // حذف إشعار
    public function destroy(Notification $notification)
    {
        $notification->delete();
        
        return redirect()->route('admin.notifications.index')
            ->with('success', 'تم حذف الإشعار بنجاح');
    }
    
    // حذف جميع الإشعارات المقروءة
    public function deleteRead()
    {
        Notification::where('is_read', true)->delete();
        
        return back()->with('success', 'تم حذف جميع الإشعارات المقروءة بنجاح');
    }
    
    // حذف جميع الإشعارات
    public function deleteAll()
    {
        Notification::truncate();
        
        return back()->with('success', 'تم حذف جميع الإشعارات بنجاح');
    }
    
    // إحصائيات الإشعارات
    public function statistics()
    {
        // إحصائيات يومية لآخر 7 أيام
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dailyStats[] = [
                'date' => $date,
                'total' => Notification::whereDate('created_at', $date)->count(),
                'unread' => Notification::whereDate('created_at', $date)->where('is_read', false)->count(),
            ];
        }
        
        // أكثر المستخدمين تلقيًا للإشعارات
        $topUsers = Notification::select('user_id', DB::raw('count(*) as total'))
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.notifications.statistics', compact('dailyStats', 'topUsers'));
    }
    
    // تصدير الإشعارات إلى CSV
    public function export(Request $request)
    {
        $query = Notification::with(['user']);
        
        if ($request->has('status') && $request->status !== '') {
            if ($request->status == 'read') {
                $query->where('is_read', true);
            } elseif ($request->status == 'unread') {
                $query->where('is_read', false);
            }
        }
        
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        $notifications = $query->get();
        
        $filename = 'notifications_export_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($handle, [
            '#', 'المستخدم', 'النوع', 'العنوان', 'المحتوى', 'الحالة', 'تاريخ الإرسال', 'تاريخ القراءة'
        ]);
        
        foreach ($notifications as $notification) {
            fputcsv($handle, [
                $notification->id,
                $notification->user->name . ' (' . $notification->user->phone . ')',
                $notification->type_text,
                $notification->title,
                $notification->body,
                $notification->is_read ? 'مقروء' : 'غير مقروء',
                $notification->created_at->format('Y-m-d H:i'),
                $notification->read_at ? $notification->read_at->format('Y-m-d H:i') : '-',
            ]);
        }
        
        fclose($handle);
        exit;
    }
}