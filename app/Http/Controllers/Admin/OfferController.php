<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    // عرض قائمة العروض
    public function index(Request $request)
    {
        $query = Offer::with(['item', 'offeredByUser', 'item.seller']);

        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('offered_items_details', 'like', '%'.$request->search.'%')
                    ->orWhereHas('item', function ($q2) use ($request) {
                        $q2->where('name', 'like', '%'.$request->search.'%');
                    })
                    ->orWhereHas('offeredByUser', function ($q2) use ($request) {
                        $q2->where('name', 'like', '%'.$request->search.'%');
                    });
            });
        }

        // فلتر حسب الحالة
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // فلتر حسب التاريخ
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $offers = $query->latest()->paginate(20);

        $stats = [
            'total' => Offer::count(),
            'pending' => Offer::where('status', 'pending')->count(),
            'accepted' => Offer::where('status', 'accepted')->count(),
            'rejected' => Offer::where('status', 'rejected')->count(),
            'countered' => Offer::where('status', 'countered')->count(),
            'expired' => Offer::where('status', 'expired')->count(),
        ];

        return view('admin.offers.index', compact('offers', 'stats'));
    }

    // عرض نموذج إضافة عرض جديد
    public function create()
    {
        $items = Item::where('status', 'available')->with('seller')->latest()->get();
        $users = User::where('is_banned', false)->orderBy('name')->get();

        return view('admin.offers.create', compact('items', 'users'));
    }

    // حفظ عرض جديد
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'offered_by' => 'required|exists:users,id',
            'offered_items_details' => 'required|string|min:10',
            'offered_points' => 'nullable|integer|min:1',
            'status' => 'required|in:pending,accepted,rejected,countered,expired',
        ]);

        // التحقق من أن السلعة لا تزال متاحة
        $item = Item::find($request->item_id);
        if ($item->status !== 'available' && $request->status == 'pending') {
            return back()->with('error', 'هذه السلعة غير متاحة حالياً للمقايضة');
        }

        // التحقق من أن مقدم العرض ليس هو صاحب السلعة
        if ($item->seller_id == $request->offered_by) {
            return back()->with('error', 'لا يمكن للمستخدم تقديم عرض على سلعته الخاصة');
        }

        $offer = Offer::create([
            'item_id' => $request->item_id,
            'offered_by' => $request->offered_by,
            'offered_items_details' => $request->offered_items_details,
            'offered_points' => $request->offered_points,
            'status' => $request->status,
            'responded_at' => in_array($request->status, ['accepted', 'rejected']) ? now() : null,
        ]);

        // إذا كان العرض مقبولاً، تحديث حالة السلعة
        if ($request->status == 'accepted') {
            // رفض العروض الأخرى
            Offer::where('item_id', $item->id)
                ->where('id', '!=', $offer->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);

            $item->update(['status' => 'bartered']);
        }

        return redirect()->route('admin.offers.show', $offer)
            ->with('success', 'تم إضافة العرض بنجاح');
    }

    // عرض نموذج تعديل عرض
    public function edit(Offer $offer)
    {
        $items = Item::with('seller')->latest()->get();
        $users = User::where('is_banned', false)->orderBy('name')->get();

        return view('admin.offers.edit', compact('offer', 'items', 'users'));
    }

    // تحديث عرض
    public function update(Request $request, Offer $offer)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'offered_by' => 'required|exists:users,id',
            'offered_items_details' => 'required|string|min:10',
            'offered_points' => 'nullable|integer|min:1',
            'status' => 'required|in:pending,accepted,rejected,countered,expired',
        ]);

        $item = Item::find($request->item_id);

        // التحقق من أن مقدم العرض ليس هو صاحب السلعة
        if ($item->seller_id == $request->offered_by) {
            return back()->with('error', 'لا يمكن للمستخدم تقديم عرض على سلعته الخاصة');
        }

        $oldStatus = $offer->status;
        $newStatus = $request->status;

        // تحديث العرض
        $offer->update([
            'item_id' => $request->item_id,
            'offered_by' => $request->offered_by,
            'offered_items_details' => $request->offered_items_details,
            'offered_points' => $request->offered_points,
            'status' => $newStatus,
            'responded_at' => in_array($newStatus, ['accepted', 'rejected']) && $oldStatus != $newStatus ? now() : $offer->responded_at,
        ]);

        // إذا تغيرت الحالة إلى مقبول، تحديث حالة السلعة
        if ($newStatus == 'accepted' && $oldStatus != 'accepted') {
            // رفض العروض الأخرى
            Offer::where('item_id', $item->id)
                ->where('id', '!=', $offer->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);

            $item->update(['status' => 'bartered']);
        }

        // إذا تم رفض العرض أو إلغاء قبوله، إعادة حالة السلعة إذا لم يكن هناك عروض مقبولة أخرى
        if (($newStatus != 'accepted' && $oldStatus == 'accepted') || $newStatus == 'rejected') {
            $hasAcceptedOffer = Offer::where('item_id', $item->id)
                ->where('status', 'accepted')
                ->where('id', '!=', $offer->id)
                ->exists();

            if (! $hasAcceptedOffer) {
                $item->update(['status' => 'available']);
            }
        }

        return redirect()->route('admin.offers.show', $offer)
            ->with('success', 'تم تحديث العرض بنجاح');
    }

    // عرض تفاصيل عرض معين
    public function show(Offer $offer)
    {
        $offer->load(['item', 'offeredByUser', 'item.seller', 'offerItems']);

        $relatedOffers = Offer::where('item_id', $offer->item_id)
            ->where('id', '!=', $offer->id)
            ->with('offeredByUser')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.offers.show', compact('offer', 'relatedOffers'));
    }

    // قبول العرض (من لوحة التحكم)
    public function accept(Offer $offer)
    {
        if ($offer->status !== 'pending') {
            return back()->with('error', 'لا يمكن قبول هذا العرض لأنه ليس في حالة انتظار');
        }

        // رفض جميع العروض الأخرى
        Offer::where('item_id', $offer->item_id)
            ->where('id', '!=', $offer->id)
            ->where('status', 'pending')
            ->update(['status' => 'rejected']);

        // قبول هذا العرض
        $offer->update([
            'status' => 'accepted',
            'responded_at' => now(),
        ]);

        // تحديث حالة السلعة
        $offer->item->update(['status' => 'bartered']);

        return redirect()->route('admin.offers.show', $offer)
            ->with('success', 'تم قبول العرض بنجاح');
    }

    // رفض العرض
    public function reject(Offer $offer)
    {
        if ($offer->status !== 'pending') {
            return back()->with('error', 'لا يمكن رفض هذا العرض لأنه ليس في حالة انتظار');
        }

        $offer->update([
            'status' => 'rejected',
            'responded_at' => now(),
        ]);

        return back()->with('success', 'تم رفض العرض');
    }

    // حذف عرض
    public function destroy(Offer $offer)
    {
        $offer->delete();

        return redirect()->route('admin.offers.index')
            ->with('success', 'تم حذف العرض بنجاح');
    }

    // إحصائيات العروض
    public function statistics()
    {
        $stats = [
            'daily' => Offer::whereDate('created_at', today())->count(),
            'weekly' => Offer::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'monthly' => Offer::whereMonth('created_at', now()->month)->count(),
            'by_status' => [
                'pending' => Offer::where('status', 'pending')->count(),
                'accepted' => Offer::where('status', 'accepted')->count(),
                'rejected' => Offer::where('status', 'rejected')->count(),
            ],
            'top_items' => Offer::select('item_id')
                ->with('item')
                ->selectRaw('count(*) as total')
                ->groupBy('item_id')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get(),
            'top_users' => Offer::select('offered_by')
                ->with('offeredByUser')
                ->selectRaw('count(*) as total')
                ->groupBy('offered_by')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get(),
        ];

        return view('admin.offers.statistics', compact('stats'));
    }

    // تصدير العروض (CSV)
    public function export(Request $request)
    {
        $query = Offer::with(['item', 'offeredByUser']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $offers = $query->get();

        $filename = 'offers_export_'.date('Y-m-d_His').'.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        // إضافة BOM للغة العربية
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

        // رؤوس الأعمدة
        fputcsv($handle, [
            '#', 'مقدم العرض', 'السلعة', 'تفاصيل العرض', 'نقاط بديلة',
            'الحالة', 'تاريخ العرض', 'تاريخ الرد',
        ]);

        foreach ($offers as $offer) {
            fputcsv($handle, [
                $offer->id,
                $offer->offeredByUser->name.' ('.$offer->offeredByUser->phone.')',
                $offer->item->name,
                $offer->offered_items_details,
                $offer->offered_points ?? '-',
                $offer->status,
                $offer->created_at->format('Y-m-d H:i'),
                $offer->responded_at ? $offer->responded_at->format('Y-m-d H:i') : '-',
            ]);
        }

        fclose($handle);
        exit;
    }
}
