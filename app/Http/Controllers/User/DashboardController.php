<?php
// app/Http/Controllers/User/DashboardController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Offer;
use App\Models\Transaction;
use App\Models\Notification;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $user = Auth::user();
        
        // إحصائيات السلع
        $itemsStats = [
            'total' => Item::where('seller_id', $user->id)->count(),
            'available' => Item::where('seller_id', $user->id)->where('status', 'available')->count(),
            'bartered' => Item::where('seller_id', $user->id)->where('status', 'bartered')->count(),
            'pending' => Item::where('seller_id', $user->id)->where('status', 'pending')->count(),
            'total_views' => Item::where('seller_id', $user->id)->sum('views_count'),
        ];
        
        // إحصائيات العروض
        $offersStats = [
            'sent' => Offer::where('offered_by', $user->id)->count(),
            'received' => Offer::whereHas('item', function($q) use ($user) {
                $q->where('seller_id', $user->id);
            })->count(),
            'accepted_sent' => Offer::where('offered_by', $user->id)->where('status', 'accepted')->count(),
            'accepted_received' => Offer::whereHas('item', function($q) use ($user) {
                $q->where('seller_id', $user->id);
            })->where('status', 'accepted')->count(),
            'pending_received' => Offer::whereHas('item', function($q) use ($user) {
                $q->where('seller_id', $user->id);
            })->where('status', 'pending')->count(),
        ];
        
        // إحصائيات المعاملات
        $transactionsStats = [
            'total' => Transaction::where('from_user_id', $user->id)
                ->orWhere('to_user_id', $user->id)
                ->count(),
            'completed' => Transaction::where(function($q) use ($user) {
                $q->where('from_user_id', $user->id)->orWhere('to_user_id', $user->id);
            })->where('status', 'completed')->count(),
            'points_sent' => Transaction::where('from_user_id', $user->id)
                ->where('status', 'completed')
                ->sum('points_amount'),
            'points_received' => Transaction::where('to_user_id', $user->id)
                ->where('status', 'completed')
                ->sum('points_amount'),
        ];
        
        // أحدث السلع
        $recentItems = Item::where('seller_id', $user->id)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();
        
        // أحدث العروض المستلمة
        $recentOffersReceived = Offer::with(['item', 'offeredByUser'])
            ->whereHas('item', function($q) use ($user) {
                $q->where('seller_id', $user->id);
            })
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
        
        // ========== القسم الجديد: آخر الرسائل ==========
        // جلب آخر المحادثات (من العروض المقبولة)
        $recentMessages = $this->getRecentConversations($user);
        
        // آخر الإشعارات غير المقروءة
        $recentNotifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();
        
        $unreadNotificationsCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        // النشاطات الأخيرة
        $recentActivities = $this->getRecentActivities($user);
        
        return view('user.dashboard', compact(
            'user',
            'itemsStats',
            'offersStats',
            'transactionsStats',
            'recentItems',
            'recentOffersReceived',
            'recentMessages',      // متغير جديد
            'recentNotifications',
            'unreadNotificationsCount',
            'recentActivities'
        ));
    }
    
    // دالة جديدة لجلب آخر المحادثات
    private function getRecentConversations($user)
    {
        $userId = $user->id;
        
        // جلب العروض المقبولة (التي تم فيها قبول العرض)
        $acceptedOffers = Offer::where(function($q) use ($userId) {
                $q->where('offered_by', $userId)
                  ->orWhereHas('item', function($q2) use ($userId) {
                      $q2->where('seller_id', $userId);
                  });
            })
            ->where('status', 'accepted')
            ->with(['item', 'offeredByUser', 'item.seller'])
            ->latest()
            ->take(10)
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
            
            $conversations[] = (object) [
                'offer' => $offer,
                'user' => $otherUser,
                'last_message' => $lastMessage,
                'unread_count' => $unreadCount,
            ];
        }
        
        // ترتيب حسب تاريخ آخر رسالة
        $conversations = collect($conversations)->sortByDesc(function($conv) {
            return $conv->last_message ? $conv->last_message->created_at : $conv->offer->created_at;
        })->take(5);
        
        return $conversations;
    }
    
    private function getRecentActivities($user)
    {
        $activities = [];
        
        // آخر السلع المضافة
        $latestItems = Item::where('seller_id', $user->id)->latest()->take(3)->get();
        foreach ($latestItems as $item) {
            $activities[] = [
                'type' => 'item',
                'icon' => 'fas fa-box',
                'color' => 'text-green-600',
                'bg_color' => 'bg-green-100',
                'title' => 'أضفت سلعة جديدة',
                'description' => $item->name,
                'time' => $item->created_at->diffForHumans(),
                'link' => route('user.items.show', $item),
            ];
        }
        
        // آخر العروض المقدمة
        $latestOffers = Offer::where('offered_by', $user->id)->latest()->take(3)->get();
        foreach ($latestOffers as $offer) {
            $activities[] = [
                'type' => 'offer_sent',
                'icon' => 'fas fa-paper-plane',
                'color' => 'text-blue-600',
                'bg_color' => 'bg-blue-100',
                'title' => 'قدمت عرضاً',
                'description' => 'على سلعة: ' . ($offer->item->name ?? 'غير معروف'),
                'time' => $offer->created_at->diffForHumans(),
                'link' => route('user.items.show', $offer->item),
            ];
        }
        
        // آخر العروض المستلمة
        $latestReceivedOffers = Offer::whereHas('item', function($q) use ($user) {
            $q->where('seller_id', $user->id);
        })->latest()->take(3)->get();
        foreach ($latestReceivedOffers as $offer) {
            $activities[] = [
                'type' => 'offer_received',
                'icon' => 'fas fa-inbox',
                'color' => 'text-purple-600',
                'bg_color' => 'bg-purple-100',
                'title' => 'وصلك عرض',
                'description' => 'من ' . ($offer->offeredByUser->name ?? 'مستخدم') . ' على سلعة: ' . ($offer->item->name ?? 'غير معروف'),
                'time' => $offer->created_at->diffForHumans(),
                'link' => route('user.items.show', $offer->item),
            ];
        }
        
        // آخر الرسائل
        $latestMessages = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->latest()
            ->take(3)
            ->get();
        foreach ($latestMessages as $message) {
            $otherUser = ($message->sender_id == $user->id) ? $message->receiver : $message->sender;
            $activities[] = [
                'type' => 'message',
                'icon' => 'fas fa-comment',
                'color' => 'text-orange-600',
                'bg_color' => 'bg-orange-100',
                'title' => $message->sender_id == $user->id ? 'أرسلت رسالة' : 'استلمت رسالة',
                'description' => 'من ' . $otherUser->name . ': ' . \Str::limit($message->message, 50),
                'time' => $message->created_at->diffForHumans(),
                'link' => route('user.chat.conversation', $otherUser),
            ];
        }
        
        // ترتيب حسب التاريخ
        $activities = collect($activities)->sortByDesc('time')->take(10);
        
        return $activities;
    }
}