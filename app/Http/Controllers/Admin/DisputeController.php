<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DisputeController extends Controller
{
    // عرض قائمة النزاعات
    public function index(Request $request)
    {
        $query = Dispute::with(['transaction', 'reportedBy', 'resolvedBy', 'transaction.fromUser', 'transaction.toUser']);
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhere('resolution_notes', 'like', '%' . $request->search . '%')
                  ->orWhereHas('transaction', function($q2) use ($request) {
                      $q2->where('id', 'like', '%' . $request->search . '%');
                  })
                  ->orWhereHas('reportedBy', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // فلتر حسب الحالة
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // فلتر حسب سبب النزاع
        if ($request->has('reason') && $request->reason) {
            $query->where('reason', $request->reason);
        }
        
        // فلتر حسب التاريخ
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $disputes = $query->latest()->paginate(20);
        
        $stats = [
            'total' => Dispute::count(),
            'open' => Dispute::where('status', 'open')->count(),
            'under_review' => Dispute::where('status', 'under_review')->count(),
            'resolved' => Dispute::where('status', 'resolved')->count(),
            'closed' => Dispute::where('status', 'closed')->count(),
            'by_reason' => [
                'item_not_received' => Dispute::where('reason', 'item_not_received')->count(),
                'item_not_as_described' => Dispute::where('reason', 'item_not_as_described')->count(),
                'wrong_item' => Dispute::where('reason', 'wrong_item')->count(),
                'fraud' => Dispute::where('reason', 'fraud')->count(),
                'other' => Dispute::where('reason', 'other')->count(),
            ],
        ];
        
        return view('admin.disputes.index', compact('disputes', 'stats'));
    }
    
    // عرض تفاصيل نزاع معين
    public function show(Dispute $dispute)
    {
        $dispute->load(['transaction', 'reportedBy', 'resolvedBy', 
                       'transaction.fromUser', 'transaction.toUser', 
                       'transaction.offer', 'transaction.offer.item']);
        
        // سجل حركات النقاط للمعاملتين
        $transaction = $dispute->transaction;
        
        return view('admin.disputes.show', compact('dispute', 'transaction'));
    }
    
    // عرض نموذج إضافة نزاع جديد (يدوي)
    public function create()
    {
        $transactions = Transaction::where('status', 'completed')
            ->with(['fromUser', 'toUser', 'offer.item'])
            ->latest()
            ->get();
        
        $users = User::where('is_banned', false)->orderBy('name')->get();
        
        return view('admin.disputes.create', compact('transactions', 'users'));
    }
    
    // حفظ نزاع جديد
    public function store(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'reported_by' => 'required|exists:users,id',
            'reason' => 'required|in:item_not_received,item_not_as_described,wrong_item,fraud,other',
            'description' => 'required|string|min:10',
            'evidence_images' => 'nullable|array|max:5',
            'evidence_images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:open,under_review,resolved,closed',
            'resolution' => 'nullable|in:refund_points,compromise,ban_user,dismiss,partial_refund',
            'resolution_notes' => 'nullable|string',
        ]);
        
        // معالجة رفع الصور
        $images = [];
        if ($request->hasFile('evidence_images')) {
            foreach ($request->file('evidence_images') as $image) {
                $path = $image->store('disputes/evidence', 'public');
                $images[] = $path;
            }
        }
        
        $dispute = Dispute::create([
            'transaction_id' => $request->transaction_id,
            'reported_by' => $request->reported_by,
            'reason' => $request->reason,
            'description' => $request->description,
            'evidence_images' => $images,
            'status' => $request->status,
            'resolution' => $request->resolution,
            'resolution_notes' => $request->resolution_notes,
            'resolved_by' => in_array($request->status, ['resolved', 'closed']) ? auth()->id() : null,
            'resolved_at' => in_array($request->status, ['resolved', 'closed']) ? now() : null,
        ]);
        
        // إذا تم حل النزاع فوراً، تطبيق القرار
        if (in_array($request->status, ['resolved', 'closed'])) {
            $this->applyResolution($dispute);
        }
        
        return redirect()->route('admin.disputes.show', $dispute)
            ->with('success', 'تم إضافة النزاع بنجاح');
    }
    
    // عرض نموذج تعديل نزاع
    public function edit(Dispute $dispute)
    {
        $transactions = Transaction::where('status', 'completed')
            ->with(['fromUser', 'toUser', 'offer.item'])
            ->latest()
            ->get();
        
        $users = User::where('is_banned', false)->orderBy('name')->get();
        
        return view('admin.disputes.edit', compact('dispute', 'transactions', 'users'));
    }
    
    // تحديث نزاع
    public function update(Request $request, Dispute $dispute)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'reported_by' => 'required|exists:users,id',
            'reason' => 'required|in:item_not_received,item_not_as_described,wrong_item,fraud,other',
            'description' => 'required|string|min:10',
            'evidence_images' => 'nullable|array|max:5',
            'evidence_images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:open,under_review,resolved,closed',
            'resolution' => 'nullable|in:refund_points,compromise,ban_user,dismiss,partial_refund',
            'resolution_notes' => 'nullable|string',
            'remove_images' => 'nullable|array',
        ]);
        
        $images = $dispute->evidence_images ?? [];
        
        // حذف الصور المختارة
        if ($request->has('remove_images')) {
            foreach ($request->remove_images as $imagePath) {
                if (Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $images = array_values(array_diff($images, [$imagePath]));
            }
        }
        
        // إضافة صور جديدة
        if ($request->hasFile('evidence_images')) {
            foreach ($request->file('evidence_images') as $image) {
                $path = $image->store('disputes/evidence', 'public');
                $images[] = $path;
            }
        }
        
        $oldStatus = $dispute->status;
        $newStatus = $request->status;
        
        $dispute->update([
            'transaction_id' => $request->transaction_id,
            'reported_by' => $request->reported_by,
            'reason' => $request->reason,
            'description' => $request->description,
            'evidence_images' => $images,
            'status' => $newStatus,
            'resolution' => $request->resolution,
            'resolution_notes' => $request->resolution_notes,
            'resolved_by' => in_array($newStatus, ['resolved', 'closed']) && $oldStatus != $newStatus ? auth()->id() : $dispute->resolved_by,
            'resolved_at' => in_array($newStatus, ['resolved', 'closed']) && $oldStatus != $newStatus ? now() : $dispute->resolved_at,
        ]);
        
        // إذا تم حل النزاع، تطبيق القرار
        if (in_array($newStatus, ['resolved', 'closed']) && $oldStatus != $newStatus) {
            $this->applyResolution($dispute);
        }
        
        return redirect()->route('admin.disputes.show', $dispute)
            ->with('success', 'تم تحديث النزاع بنجاح');
    }
    
    // حل النزاع (من صفحة التفاصيل)
    public function resolve(Request $request, Dispute $dispute)
    {
        $request->validate([
            'resolution' => 'required|in:refund_points,compromise,ban_user,dismiss,partial_refund',
            'resolution_notes' => 'required|string|min:5',
        ]);
        
        $dispute->resolve($request->resolution, $request->resolution_notes, auth()->id());
        
        // تطبيق القرار على المعاملة والمستخدمين
        $this->applyResolution($dispute);
        
        return redirect()->route('admin.disputes.show', $dispute)
            ->with('success', 'تم حل النزاع بنجاح وتطبيق القرار');
    }
    
    // رفع النزاع للمراجعة
    public function escalate(Dispute $dispute)
    {
        $dispute->escalateToReview();
        
        return back()->with('success', 'تم رفع النزاع للمراجعة');
    }
    
    // حذف نزاع
    public function destroy(Dispute $dispute)
    {
        // حذف الصور المرتبطة
        if ($dispute->evidence_images) {
            foreach ($dispute->evidence_images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                }
            }
        }
        
        $dispute->delete();
        
        return redirect()->route('admin.disputes.index')
            ->with('success', 'تم حذف النزاع بنجاح');
    }
    
    // إحصائيات النزاعات
    public function statistics()
    {
        // إحصائيات يومية لآخر 7 أيام
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dailyStats[] = [
                'date' => $date,
                'count' => Dispute::whereDate('created_at', $date)->count(),
            ];
        }
        
        // أكثر الأسباب شيوعاً
        $topReasons = [
            'item_not_received' => Dispute::where('reason', 'item_not_received')->count(),
            'item_not_as_described' => Dispute::where('reason', 'item_not_as_described')->count(),
            'wrong_item' => Dispute::where('reason', 'wrong_item')->count(),
            'fraud' => Dispute::where('reason', 'fraud')->count(),
            'other' => Dispute::where('reason', 'other')->count(),
        ];
        
        // متوسط وقت حل النزاع
        $avgResolutionTime = Dispute::whereNotNull('resolved_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, resolved_at)) as avg_hours'))
            ->first();
        
        // أكثر المستخدمين تورطاً في نزاعات (كمشتركين)
        $topUsers = DB::table('disputes')
            ->select('users.id', 'users.name', 'users.phone', DB::raw('COUNT(*) as total'))
            ->join('transactions', 'disputes.transaction_id', '=', 'transactions.id')
            ->join('users', function($join) {
                $join->on('transactions.from_user_id', '=', 'users.id')
                     ->orOn('transactions.to_user_id', '=', 'users.id');
            })
            ->groupBy('users.id', 'users.name', 'users.phone')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.disputes.statistics', compact('dailyStats', 'topReasons', 'avgResolutionTime', 'topUsers'));
    }
    
    // تصدير النزاعات إلى CSV
    public function export(Request $request)
    {
        $query = Dispute::with(['transaction', 'reportedBy', 'resolvedBy']);
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $disputes = $query->get();
        
        $filename = 'disputes_export_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($handle, [
            '#', 'المعاملة', 'مقدم النزاع', 'السبب', 'الوصف', 'الحالة', 'القرار', 'تاريخ النزاع', 'تاريخ الحل'
        ]);
        
        foreach ($disputes as $dispute) {
            fputcsv($handle, [
                $dispute->id,
                '#TRX-' . $dispute->transaction_id,
                $dispute->reportedBy->name . ' (' . $dispute->reportedBy->phone . ')',
                $dispute->reason_text,
                $dispute->description,
                $dispute->status,
                $dispute->resolution_text ?? '-',
                $dispute->created_at->format('Y-m-d H:i'),
                $dispute->resolved_at ? $dispute->resolved_at->format('Y-m-d H:i') : '-',
            ]);
        }
        
        fclose($handle);
        exit;
    }
    
    // تطبيق قرار النزاع
    private function applyResolution(Dispute $dispute)
    {
        $transaction = $dispute->transaction;
        $pointsAmount = $transaction->points_amount;
        
        switch ($dispute->resolution) {
            case 'refund_points':
                // استرجاع النقاط بالكامل للمشتري
                $transaction->fromUser->addPoints($pointsAmount, 'استرجاع نقاط بسبب نزاع', $transaction->id);
                $transaction->toUser->deductPoints($pointsAmount, 'خصم نقاط بسبب نزاع', $transaction->id);
                $transaction->update(['status' => 'refunded']);
                break;
                
            case 'partial_refund':
                // استرجاع 50% من النقاط
                $halfPoints = floor($pointsAmount / 2);
                $transaction->fromUser->addPoints($halfPoints, 'استرجاع جزئي للنقاط بسبب نزاع', $transaction->id);
                $transaction->toUser->deductPoints($halfPoints, 'خصم جزئي للنقاط بسبب نزاع', $transaction->id);
                $transaction->update(['notes' => 'نزاع: تم استرجاع جزئي للنقاط']);
                break;
                
            case 'compromise':
                // حل وسط: منح 50% لكل طرف
                $halfPoints = floor($pointsAmount / 2);
                $transaction->fromUser->addPoints($halfPoints, 'تسوية نزاع - استرجاع جزئي', $transaction->id);
                $transaction->update(['notes' => 'نزاع: تم حل الوسط']);
                break;
                
            case 'ban_user':
                // حظر المستخدم المبلغ عنه
                $reportedUser = $dispute->reportedBy;
                $reportedUser->update([
                    'is_banned' => true,
                    'ban_reason' => 'نزاع: ' . $dispute->reason_text . ' - ' . $dispute->resolution_notes
                ]);
                break;
                
            case 'dismiss':
                // رفض النزاع، لا شيء يتغير
                $transaction->update(['notes' => 'نزاع: تم رفض الشكوى']);
                break;
        }
    }
}