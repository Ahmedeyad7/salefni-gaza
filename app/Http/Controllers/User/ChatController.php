<?php
// app/Http/Controllers/User/ChatController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    // عرض قائمة المحادثات
    public function index()
    {
        $userId = Auth::id();
        
        // جلب المحادثات النشطة (من العروض المقبولة)
        $acceptedOffers = Offer::where(function($q) use ($userId) {
                $q->where('offered_by', $userId)
                  ->orWhereHas('item', function($q2) use ($userId) {
                      $q2->where('seller_id', $userId);
                  });
            })
            ->where('status', 'accepted')
            ->with(['item', 'offeredByUser', 'item.seller'])
            ->get();
        
        $conversations = [];
        foreach ($acceptedOffers as $offer) {
            $otherUser = ($offer->offered_by == $userId) 
                ? $offer->item->seller 
                : $offer->offeredByUser;
            
            // جلب آخر رسالة
            $lastMessage = Message::where(function($q) use ($userId, $otherUser) {
                    $q->where('sender_id', $userId)->where('receiver_id', $otherUser->id);
                })->orWhere(function($q) use ($userId, $otherUser) {
                    $q->where('sender_id', $otherUser->id)->where('receiver_id', $userId);
                })
                ->latest()
                ->first();
            
            // عدد الرسائل غير المقروءة
            $unreadCount = Message::where('sender_id', $otherUser->id)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->count();
            
            $conversations[] = [
                'offer' => $offer,
                'user' => $otherUser,
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount,
            ];
        }
        
        return view('user.chat.index', compact('conversations'));
    }
    
    // عرض محادثة مع مستخدم محدد
    public function conversation(User $user)
    {
        $userId = Auth::id();
        
        // التحقق من وجود عرض مقبول بين المستخدمين
        $offer = Offer::where('status', 'accepted')
            ->where(function($q) use ($userId, $user) {
                $q->where(function($q2) use ($userId, $user) {
                    $q2->where('offered_by', $userId)->whereHas('item', function($q3) use ($user) {
                        $q3->where('seller_id', $user->id);
                    });
                })->orWhere(function($q2) use ($userId, $user) {
                    $q2->where('offered_by', $user->id)->whereHas('item', function($q3) use ($userId) {
                        $q3->where('seller_id', $userId);
                    });
                });
            })
            ->first();
        
        if (!$offer) {
            return redirect()->route('user.chat.index')
                ->with('error', 'لا توجد محادثة نشطة مع هذا المستخدم');
        }
        
        // جلب الرسائل
        $messages = Message::where(function($q) use ($userId, $user) {
                $q->where('sender_id', $userId)->where('receiver_id', $user->id);
            })->orWhere(function($q) use ($userId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            })
            ->orderBy('created_at', 'asc')
            ->get();
        
        // تحديث حالة القراءة
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
        
        // جلب قائمة المحادثات للقائمة الجانبية
        $conversations = $this->getConversations();
        
        return view('user.chat.conversation', compact('user', 'messages', 'offer', 'conversations'));
    }
    
    // إرسال رسالة
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
            'offer_id' => 'nullable|exists:offers,id',
        ]);
        
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'offer_id' => $request->offer_id,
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
            ]
        ]);
    }
    
    // جلب رسائل جديدة (Polling)
    public function getNewMessages(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'last_id' => 'nullable|integer',
        ]);
        
        $userId = Auth::id();
        $lastId = $request->last_id ?? 0;
        
        $messages = Message::where(function($q) use ($userId, $request) {
                $q->where('sender_id', $request->user_id)->where('receiver_id', $userId);
            })->orWhere(function($q) use ($userId, $request) {
                $q->where('sender_id', $userId)->where('receiver_id', $request->user_id);
            })
            ->where('id', '>', $lastId)
            ->orderBy('created_at', 'asc')
            ->get();
        
        // تحديث القراءة
        Message::where('sender_id', $request->user_id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
        
        return response()->json([
            'success' => true,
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
    public function getUnreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();
        
        return response()->json(['count' => $count]);
    }
    
    private function getConversations()
    {
        $userId = Auth::id();
        
        $acceptedOffers = Offer::where(function($q) use ($userId) {
                $q->where('offered_by', $userId)
                  ->orWhereHas('item', function($q2) use ($userId) {
                      $q2->where('seller_id', $userId);
                  });
            })
            ->where('status', 'accepted')
            ->with(['item', 'offeredByUser', 'item.seller'])
            ->get();
        
        $conversations = [];
        foreach ($acceptedOffers as $offer) {
            $otherUser = ($offer->offered_by == $userId) 
                ? $offer->item->seller 
                : $offer->offeredByUser;
            
            $lastMessage = Message::where(function($q) use ($userId, $otherUser) {
                    $q->where('sender_id', $userId)->where('receiver_id', $otherUser->id);
                })->orWhere(function($q) use ($userId, $otherUser) {
                    $q->where('sender_id', $otherUser->id)->where('receiver_id', $userId);
                })
                ->latest()
                ->first();
            
            $unreadCount = Message::where('sender_id', $otherUser->id)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->count();
            
            $conversations[] = [
                'offer' => $offer,
                'user' => $otherUser,
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount,
            ];
        }
        
        return $conversations;
    }
}