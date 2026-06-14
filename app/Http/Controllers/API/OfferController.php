<?php
// app/Http/Controllers/API/OfferController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Item;
use App\Models\Notification;
use App\Http\Resources\OfferResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OfferController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // العروض التي قدمها المستخدم
    public function myOffers(Request $request)
    {
        $offers = Offer::with(['item', 'item.seller'])
            ->where('offered_by', $request->user()->id)
            ->latest()
            ->paginate($request->per_page ?? 15);

        return OfferResource::collection($offers);
    }

    // العروض المستلمة (على سلع المستخدم)
    public function receivedOffers(Request $request)
    {
        $offers = Offer::with(['item', 'offeredByUser'])
            ->whereHas('item', function($q) use ($request) {
                $q->where('seller_id', $request->user()->id);
            })
            ->latest()
            ->paginate($request->per_page ?? 15);

        return OfferResource::collection($offers);
    }

    // تقديم عرض جديد
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'item_id' => 'required|exists:items,id',
            'offered_items_details' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $item = Item::find($request->item_id);

        if ($item->status !== 'available') {
            return response()->json(['message' => 'هذه السلعة غير متاحة للمقايضة حالياً'], 400);
        }

        if ($item->seller_id === $request->user()->id) {
            return response()->json(['message' => 'لا يمكنك تقديم عرض على سلعتك الخاصة'], 403);
        }

        $existingOffer = Offer::where('item_id', $item->id)
            ->where('offered_by', $request->user()->id)
            ->where('status', 'pending')
            ->first();

        if ($existingOffer) {
            return response()->json(['message' => 'لديك عرض معلق بالفعل على هذه السلعة'], 400);
        }

        $offer = Offer::create([
            'item_id' => $request->item_id,
            'offered_by' => $request->user()->id,
            'offered_items_details' => $request->offered_items_details,
            'offered_points' => null,
            'status' => 'pending',
            'expires_at' => now()->addDays(7),
        ]);

        $item->increment('offers_count');

        Notification::create([
            'user_id' => $item->seller_id,
            'type' => 'offer_received',
            'title' => 'عرض جديد على سلعتك',
            'body' => 'قدم ' . $request->user()->name . ' عرضاً على سلعتك "' . $item->name . '"',
            'data' => ['offer_id' => $offer->id, 'item_id' => $item->id],
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'offer' => new OfferResource($offer),
            'message' => 'تم إرسال عرضك بنجاح'
        ], 201);
    }

    // قبول عرض
    public function accept(Offer $offer, Request $request)
    {
        if ($offer->item->seller_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        if ($offer->status !== 'pending') {
            return response()->json(['message' => 'لا يمكن قبول هذا العرض'], 400);
        }

        $offer->accept();

        Notification::create([
            'user_id' => $offer->offered_by,
            'type' => 'offer_accepted',
            'title' => 'تم قبول عرضك',
            'body' => 'تم قبول عرضك على سلعة "' . $offer->item->name . '"',
            'data' => ['offer_id' => $offer->id, 'item_id' => $offer->item_id],
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'offer' => new OfferResource($offer),
            'message' => 'تم قبول العرض بنجاح'
        ]);
    }

    // رفض عرض
    public function reject(Offer $offer, Request $request)
    {
        if ($offer->item->seller_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        if ($offer->status !== 'pending') {
            return response()->json(['message' => 'لا يمكن رفض هذا العرض'], 400);
        }

        $offer->reject();

        Notification::create([
            'user_id' => $offer->offered_by,
            'type' => 'offer_rejected',
            'title' => 'تم رفض عرضك',
            'body' => 'تم رفض عرضك على سلعة "' . $offer->item->name . '"',
            'data' => ['offer_id' => $offer->id, 'item_id' => $offer->item_id],
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'offer' => new OfferResource($offer),
            'message' => 'تم رفض العرض'
        ]);
    }

    // حذف عرض
    public function destroy(Offer $offer, Request $request)
    {
        if ($offer->offered_by !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        if ($offer->status !== 'pending') {
            return response()->json(['message' => 'لا يمكن حذف هذا العرض بعد الرد عليه'], 400);
        }

        $offer->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف العرض بنجاح'
        ]);
    }
}