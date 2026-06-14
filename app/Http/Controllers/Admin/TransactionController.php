<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // عرض قائمة المعاملات
    public function index(Request $request)
    {
        $query = Transaction::with(['fromUser', 'toUser', 'offer', 'offer.item']);
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('id', 'like', '%' . $request->search . '%')
                  ->orWhere('notes', 'like', '%' . $request->search . '%')
                  ->orWhereHas('fromUser', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->search . '%')
                         ->orWhere('phone', 'like', '%' . $request->search . '%');
                  })
                  ->orWhereHas('toUser', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->search . '%')
                         ->orWhere('phone', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // فلتر حسب الحالة
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // فلتر حسب نوع المعاملة
        if ($request->has('transaction_type') && $request->transaction_type) {
            $query->where('transaction_type', $request->transaction_type);
        }
        
        // فلتر حسب نطاق النقاط
        if ($request->has('min_points') && $request->min_points) {
            $query->where('points_amount', '>=', $request->min_points);
        }
        
        if ($request->has('max_points') && $request->max_points) {
            $query->where('points_amount', '<=', $request->max_points);
        }
        
        // فلتر حسب التاريخ
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $transactions = $query->latest()->paginate(20);
        
        $stats = [
            'total' => Transaction::count(),
            'total_points' => Transaction::where('status', 'completed')->sum('points_amount'),
            'completed' => Transaction::where('status', 'completed')->count(),
            'pending' => Transaction::where('status', 'pending')->count(),
            'disputed' => Transaction::where('status', 'disputed')->count(),
            'refunded' => Transaction::where('status', 'refunded')->count(),
            'failed' => Transaction::where('status', 'failed')->count(),
            'by_type' => [
                'points_transfer' => Transaction::where('transaction_type', 'points_transfer')->count(),
                'barter_exchange' => Transaction::where('transaction_type', 'barter_exchange')->count(),
                'admin_adjustment' => Transaction::where('transaction_type', 'admin_adjustment')->count(),
            ],
        ];
        
        return view('admin.transactions.index', compact('transactions', 'stats'));
    }
    
    // عرض تفاصيل معاملة معينة
    public function show(Transaction $transaction)
    {
        $transaction->load(['fromUser', 'toUser', 'offer', 'offer.item', 'offer.offeredByUser', 'dispute', 'ratings']);
        
        // جلب المعاملات الأخرى لنفس المستخدمين
        $userTransactions = Transaction::where(function($q) use ($transaction) {
                $q->where('from_user_id', $transaction->from_user_id)
                  ->orWhere('to_user_id', $transaction->from_user_id);
            })
            ->where('id', '!=', $transaction->id)
            ->latest()
            ->take(10)
            ->get();
        
        return view('admin.transactions.show', compact('transaction', 'userTransactions'));
    }
    
    // تحديث دالة create لعرض العروض المتاحة
public function create()
{
    $users = User::where('is_banned', false)->orderBy('name')->get();
    $offers = Offer::with(['item', 'offeredByUser'])
        ->where('status', 'accepted') // فقط العروض المقبولة
        ->orWhere('status', 'pending')
        ->latest()
        ->get();
    
    return view('admin.transactions.create', compact('users', 'offers'));
}

// تحديث دالة store لحفظ offer_id
public function store(Request $request)
{
    $request->validate([
        'offer_id' => 'nullable|exists:offers,id',
        'from_user_id' => 'required|exists:users,id|different:to_user_id',
        'to_user_id' => 'required|exists:users,id',
        'points_amount' => 'required|integer|min:1',
        'transaction_type' => 'required|in:points_transfer,barter_exchange,admin_adjustment',
        'status' => 'required|in:pending,completed,failed,disputed,refunded',
        'notes' => 'nullable|string',
    ]);
    
    // التحقق من رصيد المستخدم
    $fromUser = User::find($request->from_user_id);
    if ($request->transaction_type == 'points_transfer' && $fromUser->points_balance < $request->points_amount) {
        return back()->with('error', 'رصيد المستخدم المرسل غير كافٍ');
    }
    
    // إذا تم اختيار عرض، التحقق من صحته
    if ($request->offer_id) {
        $offer = Offer::find($request->offer_id);
        if ($offer && $offer->status != 'accepted') {
            return back()->with('error', 'لا يمكن إنشاء معاملة لعرض غير مقبول');
        }
    }
    
    $transaction = Transaction::create([
        'offer_id' => $request->offer_id ?: null,
        'from_user_id' => $request->from_user_id,
        'to_user_id' => $request->to_user_id,
        'points_amount' => $request->points_amount,
        'transaction_type' => $request->transaction_type,
        'status' => $request->status,
        'completed_at' => $request->status == 'completed' ? now() : null,
        'notes' => $request->notes,
    ]);
    
    // إذا كانت المعاملة مكتملة، تحديث رصيد النقاط
    if ($request->status == 'completed') {
        $fromUser->deductPoints($request->points_amount, 'تحويل نقاط إلى ' . User::find($request->to_user_id)->name, $transaction->id);
        User::find($request->to_user_id)->addPoints($request->points_amount, 'استلام نقاط من ' . $fromUser->name, $transaction->id);
        
        // إذا كان هناك عرض مرتبط، تحديث حالة العرض
        if ($request->offer_id) {
            Offer::find($request->offer_id)->update([
    'status' => 'accepted',
    'responded_at' => now(),
]);
        }
    }
    
    return redirect()->route('admin.transactions.show', $transaction)
        ->with('success', 'تم إضافة المعاملة بنجاح');
}

// تحديث دالة edit لعرض العروض المتاحة
public function edit(Transaction $transaction)
{
    $users = User::where('is_banned', false)->orderBy('name')->get();
    $offers = Offer::with(['item', 'offeredByUser'])
        ->where('status', 'accepted')
        ->orWhere('status', 'pending')
        ->latest()
        ->get();
    
    return view('admin.transactions.edit', compact('transaction', 'users', 'offers'));
}

// تحديث دالة update لحفظ offer_id
public function update(Request $request, Transaction $transaction)
{
    $request->validate([
        'offer_id' => 'nullable|exists:offers,id',
        'from_user_id' => 'required|exists:users,id|different:to_user_id',
        'to_user_id' => 'required|exists:users,id',
        'points_amount' => 'required|integer|min:1',
        'transaction_type' => 'required|in:points_transfer,barter_exchange,admin_adjustment',
        'status' => 'required|in:pending,completed,failed,disputed,refunded',
        'notes' => 'nullable|string',
    ]);
    
    $oldStatus = $transaction->status;
    $oldPoints = $transaction->points_amount;
    $oldFromUser = $transaction->from_user_id;
    $oldToUser = $transaction->to_user_id;
    $oldOfferId = $transaction->offer_id;
    
    // إذا كانت المعاملة مكتملة سابقاً، قم باسترجاع النقاط أولاً
    if ($oldStatus == 'completed') {
        User::find($oldFromUser)->addPoints($oldPoints, 'استرجاع نقاط بسبب تعديل المعاملة', $transaction->id);
        User::find($oldToUser)->deductPoints($oldPoints, 'خصم نقاط بسبب تعديل المعاملة', $transaction->id);
        
        // استرجاع حالة العرض القديم
        if ($oldOfferId) {
            Offer::find($oldOfferId)->update(['status' => 'accepted']);
        }
    }
    
    // تحديث المعاملة
    $transaction->update([
        'offer_id' => $request->offer_id ?: null,
        'from_user_id' => $request->from_user_id,
        'to_user_id' => $request->to_user_id,
        'points_amount' => $request->points_amount,
        'transaction_type' => $request->transaction_type,
        'status' => $request->status,
        'completed_at' => $request->status == 'completed' ? now() : null,
        'notes' => $request->notes,
    ]);
    
    // إذا كانت المعاملة مكتملة الآن، قم بتحويل النقاط
    if ($request->status == 'completed') {
        $fromUser = User::find($request->from_user_id);
        if ($fromUser->points_balance < $request->points_amount && $request->transaction_type == 'points_transfer') {
            return back()->with('error', 'رصيد المستخدم المرسل غير كافٍ');
        }
        
        $fromUser->deductPoints($request->points_amount, 'تحويل نقاط إلى ' . User::find($request->to_user_id)->name, $transaction->id);
        User::find($request->to_user_id)->addPoints($request->points_amount, 'استلام نقاط من ' . $fromUser->name, $transaction->id);
        
        // تحديث حالة العرض الجديد
        if ($request->offer_id) {
            Offer::find($request->offer_id)->update([
    'status' => 'accepted',
    'responded_at' => now(),
]);
        }
    }
    
    return redirect()->route('admin.transactions.show', $transaction)
        ->with('success', 'تم تحديث المعاملة بنجاح');
}
    
    // تغيير حالة المعاملة
    public function changeStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,failed,disputed,refunded',
        ]);
        
        $oldStatus = $transaction->status;
        $newStatus = $request->status;
        
        // إذا كانت مكتملة سابقاً ولم تعد كذلك، استرجاع النقاط
        if ($oldStatus == 'completed' && $newStatus != 'completed') {
            User::find($transaction->from_user_id)->addPoints($transaction->points_amount, 'استرجاع نقاط بسبب تغيير حالة المعاملة', $transaction->id);
            User::find($transaction->to_user_id)->deductPoints($transaction->points_amount, 'خصم نقاط بسبب تغيير حالة المعاملة', $transaction->id);
        }
        
        // إذا أصبحت مكتملة الآن
        if ($oldStatus != 'completed' && $newStatus == 'completed') {
            $fromUser = User::find($transaction->from_user_id);
            if ($fromUser->points_balance < $transaction->points_amount && $transaction->transaction_type == 'points_transfer') {
                return back()->with('error', 'رصيد المستخدم المرسل غير كافٍ لإتمام المعاملة');
            }
            
            $fromUser->deductPoints($transaction->points_amount, 'تحويل نقاط إلى ' . User::find($transaction->to_user_id)->name, $transaction->id);
            User::find($transaction->to_user_id)->addPoints($transaction->points_amount, 'استلام نقاط من ' . $fromUser->name, $transaction->id);
        }
        
        $transaction->update([
            'status' => $newStatus,
            'completed_at' => $newStatus == 'completed' ? now() : null,
        ]);
        
        return back()->with('success', 'تم تغيير حالة المعاملة بنجاح');
    }
    
    // حذف معاملة
    public function destroy(Transaction $transaction)
    {
        // إذا كانت المعاملة مكتملة، استرجاع النقاط أولاً
        if ($transaction->status == 'completed') {
            User::find($transaction->from_user_id)->addPoints($transaction->points_amount, 'استرجاع نقاط بسبب حذف المعاملة', $transaction->id);
            User::find($transaction->to_user_id)->deductPoints($transaction->points_amount, 'خصم نقاط بسبب حذف المعاملة', $transaction->id);
        }
        
        $transaction->delete();
        
        return redirect()->route('admin.transactions.index')
            ->with('success', 'تم حذف المعاملة بنجاح');
    }
    
    // إحصائيات المعاملات
    public function statistics()
    {
        // إحصائيات يومية لآخر 7 أيام
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dailyStats[] = [
                'date' => $date,
                'count' => Transaction::whereDate('created_at', $date)->count(),
                'points' => Transaction::whereDate('created_at', $date)->where('status', 'completed')->sum('points_amount'),
            ];
        }
        
        // إحصائيات شهرية
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $monthlyStats[] = [
                'month' => now()->subMonths($i)->format('M Y'),
                'count' => Transaction::whereYear('created_at', now()->subMonths($i)->year)
                    ->whereMonth('created_at', now()->subMonths($i)->month)
                    ->count(),
                'points' => Transaction::whereYear('created_at', now()->subMonths($i)->year)
                    ->whereMonth('created_at', now()->subMonths($i)->month)
                    ->where('status', 'completed')
                    ->sum('points_amount'),
            ];
        }
        
        // أكثر المستخدمين نشاطاً في المعاملات
        $topUsers = DB::table('transactions')
            ->select('users.id', 'users.name', 'users.phone', DB::raw('COUNT(*) as total_transactions'), DB::raw('SUM(points_amount) as total_points'))
            ->join('users', function($join) {
                $join->on('transactions.from_user_id', '=', 'users.id')
                     ->orOn('transactions.to_user_id', '=', 'users.id');
            })
            ->where('transactions.status', 'completed')
            ->groupBy('users.id', 'users.name', 'users.phone')
            ->orderBy('total_transactions', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.transactions.statistics', compact('dailyStats', 'monthlyStats', 'topUsers'));
    }
    
    // تصدير المعاملات إلى CSV
    public function export(Request $request)
    {
        $query = Transaction::with(['fromUser', 'toUser']);
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $transactions = $query->get();
        
        $filename = 'transactions_export_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($handle, [
            '#', 'من', 'إلى', 'عدد النقاط', 'نوع المعاملة', 'الحالة', 'تاريخ الإنشاء', 'تاريخ الإكمال', 'ملاحظات'
        ]);
        
        foreach ($transactions as $transaction) {
            fputcsv($handle, [
                $transaction->id,
                $transaction->fromUser->name . ' (' . $transaction->fromUser->phone . ')',
                $transaction->toUser->name . ' (' . $transaction->toUser->phone . ')',
                $transaction->points_amount,
                $transaction->transaction_type == 'points_transfer' ? 'تحويل نقاط' : ($transaction->transaction_type == 'barter_exchange' ? 'مقايضة' : 'تعديل إداري'),
                $transaction->status,
                $transaction->created_at->format('Y-m-d H:i'),
                $transaction->completed_at ? $transaction->completed_at->format('Y-m-d H:i') : '-',
                $transaction->notes ?? '-',
            ]);
        }
        
        fclose($handle);
        exit;
    }
}