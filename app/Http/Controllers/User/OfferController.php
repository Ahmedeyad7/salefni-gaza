<?php
// app/Http/Controllers/User/OfferController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Item;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfferController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    // عرض العروض التي قدمها المستخدم
    public function myOffers()
    {
        $offers = Offer::with(['item', 'item.seller'])
            ->where('offered_by', Auth::id())
            ->latest()
            ->paginate(10);
        
        $stats = [
            'total' => Offer::where('offered_by', Auth::id())->count(),
            'pending' => Offer::where('offered_by', Auth::id())->where('status', 'pending')->count(),
            'accepted' => Offer::where('offered_by', Auth::id())->where('status', 'accepted')->count(),
            'rejected' => Offer::where('offered_by', Auth::id())->where('status', 'rejected')->count(),
        ];
        
        return view('user.offers.my-offers', compact('offers', 'stats'));
    }
    
    // عرض العروض المستلمة (على سلع المستخدم)
    public function receivedOffers()
    {
        $offers = Offer::with(['item', 'offeredByUser'])
            ->whereHas('item', function($q) {
                $q->where('seller_id', Auth::id());
            })
            ->latest()
            ->paginate(10);
        
        $stats = [
            'total' => Offer::whereHas('item', function($q) {
                $q->where('seller_id', Auth::id());
            })->count(),
            'pending' => Offer::whereHas('item', function($q) {
                $q->where('seller_id', Auth::id());
            })->where('status', 'pending')->count(),
            'accepted' => Offer::whereHas('item', function($q) {
                $q->where('seller_id', Auth::id());
            })->where('status', 'accepted')->count(),
            'rejected' => Offer::whereHas('item', function($q) {
                $q->where('seller_id', Auth::id());
            })->where('status', 'rejected')->count(),
        ];
        
        return view('user.offers.received-offers', compact('offers', 'stats'));
    }
    
    // عرض نموذج تقديم عرض جديد
    public function create(Item $item)
    {
        // التحقق من أن السلعة متاحة
        if ($item->status !== 'available') {
            return redirect()->route('user.items.show', $item)
                ->with('error', 'هذه السلعة غير متاحة للمقايضة حالياً');
        }
        
        // التحقق من أن المستخدم ليس صاحب السلعة
        if ($item->seller_id === Auth::id()) {
            return redirect()->route('user.items.show', $item)
                ->with('error', 'لا يمكنك تقديم عرض على سلعتك الخاصة');
        }
        
        // التحقق من وجود عرض سابق معلق
        $existingOffer = Offer::where('item_id', $item->id)
            ->where('offered_by', Auth::id())
            ->where('status', 'pending')
            ->first();
        
        if ($existingOffer) {
            return redirect()->route('user.items.show', $item)
                ->with('error', 'لديك عرض معلق بالفعل على هذه السلعة');
        }
        
        return view('user.offers.create', compact('item'));
    }
    
    // حفظ عرض جديد
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'offered_items_details' => 'required|string|min:10',
            'offered_points' => 'nullable|integer|min:1',
        ]);
        
        $item = Item::find($request->item_id);
        
        // التحقق من أن السلعة متاحة
        if ($item->status !== 'available') {
            return back()->with('error', 'هذه السلعة غير متاحة للمقايضة حالياً');
        }
        
        // التحقق من أن المستخدم ليس صاحب السلعة
        if ($item->seller_id === Auth::id()) {
            return back()->with('error', 'لا يمكنك تقديم عرض على سلعتك الخاصة');
        }
        
        // التحقق من وجود عرض سابق معلق
        $existingOffer = Offer::where('item_id', $item->id)
            ->where('offered_by', Auth::id())
            ->where('status', 'pending')
            ->first();
        
        if ($existingOffer) {
            return back()->with('error', 'لديك عرض معلق بالفعل على هذه السلعة');
        }
        
        // إنشاء العرض
        $offer = Offer::create([
            'item_id' => $request->item_id,
            'offered_by' => Auth::id(),
            'offered_items_details' => $request->offered_items_details,
            'offered_points' => $request->offered_points,
            'status' => 'pending',
            'expires_at' => now()->addDays(7),
        ]);
        
        // تحديث عدد العروض في السلعة
        $item->increment('offers_count');
        
        // إنشاء إشعار لصاحب السلعة
        Notification::create([
            'user_id' => $item->seller_id,
            'type' => 'offer_received',
            'title' => 'عرض جديد على سلعتك',
            'body' => 'قدم ' . Auth::user()->name . ' عرضاً على سلعتك "' . $item->name . '"',
            'data' => [
                'offer_id' => $offer->id,
                'item_id' => $item->id,
                'url' => route('user.items.show', $item),
            ],
            'is_read' => false,
        ]);
        
        return redirect()->route('user.offers.index')
            ->with('success', 'تم إرسال عرضك بنجاح! 🎉');
    }
    
    // قبول عرض
    public function accept(Offer $offer)
    {
        // التحقق من أن المستخدم هو صاحب السلعة
        if ($offer->item->seller_id !== Auth::id()) {
            abort(403);
        }
        
        // التحقق من أن العرض لا يزال معلقاً
        if ($offer->status !== 'pending') {
            return back()->with('error', 'لا يمكن قبول هذا العرض');
        }
        
        // قبول العرض
        $offer->accept();
        
        // إنشاء إشعار لمقدم العرض
        Notification::create([
            'user_id' => $offer->offered_by,
            'type' => 'offer_accepted',
            'title' => 'تم قبول عرضك',
            'body' => 'تم قبول عرضك على سلعة "' . $offer->item->name . '". يمكنك الآن التواصل مع البائع عبر نظام الرسائل.',
            'data' => [
                'offer_id' => $offer->id,
                'item_id' => $offer->item_id,
                'url' => route('user.chat.conversation', $offer->offered_by),
            ],
            'is_read' => false,
        ]);
        
        return redirect()->route('user.offers.received')
            ->with('success', 'تم قبول العرض بنجاح! يمكنك الآن التواصل مع مقدم العرض عبر نظام الرسائل.');
    }
    
    // عرض معلومات التواصل بعد قبول العرض
    public function showContactInfo(Offer $offer)
    {
        // التحقق من أن المستخدم طرف في العرض (مقدم العرض أو صاحب السلعة)
        if ($offer->offered_by !== Auth::id() && $offer->item->seller_id !== Auth::id()) {
            abort(403);
        }
        
        // التحقق من أن العرض مقبول
        if ($offer->status !== 'accepted') {
            return redirect()->route('user.offers.index')
                ->with('error', 'لا يمكن عرض معلومات التواصل إلا بعد قبول العرض');
        }
        
        $otherUser = ($offer->offered_by === Auth::id()) 
            ? $offer->item->seller 
            : $offer->offeredByUser;
        
        return view('user.offers.contact-info', compact('offer', 'otherUser'));
    }
    
    // رفض عرض
    public function reject(Offer $offer)
    {
        // التحقق من أن المستخدم هو صاحب السلعة
        if ($offer->item->seller_id !== Auth::id()) {
            abort(403);
        }
        
        // التحقق من أن العرض لا يزال معلقاً
        if ($offer->status !== 'pending') {
            return back()->with('error', 'لا يمكن رفض هذا العرض');
        }
        
        // رفض العرض
        $offer->reject();
        
        // إنشاء إشعار لمقدم العرض
        Notification::create([
            'user_id' => $offer->offered_by,
            'type' => 'offer_rejected',
            'title' => 'تم رفض عرضك',
            'body' => 'تم رفض عرضك على سلعة "' . $offer->item->name . '"',
            'data' => [
                'offer_id' => $offer->id,
                'item_id' => $offer->item_id,
                'url' => route('user.items.show', $offer->item),
            ],
            'is_read' => false,
        ]);
        
        return redirect()->route('user.offers.received')
            ->with('success', 'تم رفض العرض');
    }
    
    // حذف عرض (من قبل مقدم العرض)
    public function destroy(Offer $offer)
    {
        // التحقق من أن المستخدم هو مقدم العرض
        if ($offer->offered_by !== Auth::id()) {
            abort(403);
        }
        
        // التحقق من أن العرض لا يزال معلقاً
        if ($offer->status !== 'pending') {
            return back()->with('error', 'لا يمكن حذف هذا العرض بعد الرد عليه');
        }
        
        $offer->delete();
        
        return redirect()->route('user.offers.index')
            ->with('success', 'تم حذف العرض بنجاح');
    }
}