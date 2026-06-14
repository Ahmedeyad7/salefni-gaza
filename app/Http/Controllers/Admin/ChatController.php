<?php
// app/Http/Controllers/Admin/ChatController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // عرض صفحة المحادثات الرئيسية
    public function index()
    {
        $adminId = Auth::id();
        
        // جلب جميع المستخدمين الذين لديهم محادثات
        $conversations = Message::where('sender_id', $adminId)
            ->orWhere('receiver_id', $adminId)
            ->with(['sender', 'receiver'])
            ->get()
            ->groupBy(function($message) use ($adminId) {
                return $message->sender_id == $adminId ? $message->receiver_id : $message->sender_id;
            })
            ->map(function($messages) {
                $user = $messages->first()->sender_id == Auth::id() ? $messages->first()->receiver : $messages->first()->sender;
                return [
                    'user' => $user,
                    'last_message' => $messages->last(),
                    'unread_count' => $messages->where('receiver_id', Auth::id())->where('is_read', false)->count(),
                ];
            })
            ->sortByDesc(function($conv) {
                return $conv['last_message']->created_at;
            });
        
        return view('admin.chat.index', compact('conversations'));
    }
    
    // عرض محادثة مع مستخدم
    public function conversation(User $user)
    {
        $adminId = Auth::id();
        
        // جلب الرسائل
        $messages = Message::where(function($q) use ($adminId, $user) {
                $q->where('sender_id', $adminId)->where('receiver_id', $user->id);
            })->orWhere(function($q) use ($adminId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $adminId);
            })
            ->orderBy('created_at', 'asc')
            ->get();
        
        // تحديث القراءة
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $adminId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
        
        // جلب المحادثات للقائمة الجانبية
        $conversations = $this->getConversations();
        
        return view('admin.chat.conversation', compact('user', 'messages', 'conversations'));
    }
    
    // إرسال رسالة
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
        ]);
        
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'is_read' => false,
        ]);
        
        $message->load('sender');
        
        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name,
                'sender_avatar' => $message->sender->avatar_url,
                'message' => $message->message,
                'created_at' => $message->created_at->format('H:i'),
                'is_read' => $message->is_read,
            ]
        ]);
    }
// تحديث دالة getNew
public function getNew(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'last_id' => 'nullable|integer',
    ]);

    $adminId = Auth::id();
    $lastId = $request->last_id ?? 0;

    // استخدام last_id بشكل صحيح
    $messages = Message::where(function($q) use ($adminId, $request) {
            $q->where('sender_id', $request->user_id)->where('receiver_id', $adminId);
        })->orWhere(function($q) use ($adminId, $request) {
            $q->where('sender_id', $adminId)->where('receiver_id', $request->user_id);
        })
        ->where('id', '>', (int)$lastId)  // تأكد من تحويل إلى int
        ->orderBy('created_at', 'asc')
        ->get();

    // تحديث القراءة للرسائل الجديدة فقط
    if ($messages->isNotEmpty()) {
        $newMessageIds = $messages->where('receiver_id', $adminId)->pluck('id');
        if ($newMessageIds->isNotEmpty()) {
            Message::whereIn('id', $newMessageIds)
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
        }
    }

    return response()->json([
        'success' => true,
        'last_id' => $messages->isNotEmpty() ? $messages->last()->id : $lastId,
        'messages' => $messages->map(function($msg) {
            return [
                'id' => $msg->id,
                'sender_id' => $msg->sender_id,
                'sender_name' => $msg->sender->name,
                'sender_avatar' => $msg->sender->avatar_url,
                'message' => $msg->message,
                'created_at' => $msg->created_at->format('H:i'),
                'is_from_me' => $msg->sender_id == Auth::id(),
            ];
        })
    ]);
}
    
    // عدد الرسائل غير المقروءة
    public function unreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();
        
        return response()->json(['count' => $count]);
    }
    
    // حذف محادثة
    public function deleteConversation(User $user)
    {
        $adminId = Auth::id();
        
        Message::where(function($q) use ($adminId, $user) {
                $q->where('sender_id', $adminId)->where('receiver_id', $user->id);
            })->orWhere(function($q) use ($adminId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $adminId);
            })->delete();
        
        return redirect()->route('admin.chat.index')->with('success', 'تم حذف المحادثة');
    }
    
    // حذف رسالة
    public function deleteMessage(Message $message)
    {
        $message->delete();
        return response()->json(['success' => true]);
    }
    
    private function getConversations()
    {
        $adminId = Auth::id();
        
        return Message::where('sender_id', $adminId)
            ->orWhere('receiver_id', $adminId)
            ->with(['sender', 'receiver'])
            ->get()
            ->groupBy(function($message) use ($adminId) {
                return $message->sender_id == $adminId ? $message->receiver_id : $message->sender_id;
            })
            ->map(function($messages) {
                $user = $messages->first()->sender_id == Auth::id() ? $messages->first()->receiver : $messages->first()->sender;
                return [
                    'user' => $user,
                    'last_message' => $messages->last(),
                    'unread_count' => $messages->where('receiver_id', Auth::id())->where('is_read', false)->count(),
                ];
            })
            ->sortByDesc(function($conv) {
                return $conv['last_message']->created_at;
            });
    }
}