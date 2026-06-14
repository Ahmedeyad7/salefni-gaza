<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // عرض قائمة البلاغات
    public function index(Request $request)
    {
        $query = Report::with(['item', 'reportedBy', 'reviewedBy']);

        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%'.$request->search.'%')
                    ->orWhereHas('item', function ($q2) use ($request) {
                        $q2->where('name', 'like', '%'.$request->search.'%');
                    })
                    ->orWhereHas('reportedBy', function ($q2) use ($request) {
                        $q2->where('name', 'like', '%'.$request->search.'%');
                    });
            });
        }

        // فلتر حسب الحالة
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // فلتر حسب سبب البلاغ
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

        $reports = $query->latest()->paginate(20);

        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'reviewed' => Report::where('status', 'reviewed')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
            'action_taken' => Report::where('status', 'action_taken')->count(),
            'by_reason' => [
                'duplicate' => Report::where('reason', 'duplicate')->count(),
                'prohibited_item' => Report::where('reason', 'prohibited_item')->count(),
                'fake_item' => Report::where('reason', 'fake_item')->count(),
                'misleading' => Report::where('reason', 'misleading')->count(),
                'other' => Report::where('reason', 'other')->count(),
            ],
        ];

        return view('admin.reports.index', compact('reports', 'stats'));
    }

    // عرض نموذج إضافة بلاغ جديد
    public function create()
    {
        $items = Item::with('seller')->latest()->get();
        $users = User::where('is_banned', false)->orderBy('name')->get();

        return view('admin.reports.create', compact('items', 'users'));
    }

    // حفظ بلاغ جديد
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'reported_by' => 'required|exists:users,id',
            'reason' => 'required|in:duplicate,prohibited_item,fake_item,misleading,other',
            'description' => 'required|string|min:10',
            'status' => 'required|in:pending,reviewed,dismissed,action_taken',
            'action_taken' => 'nullable|string|required_if:status,action_taken',
        ]);

        $report = Report::create([
            'item_id' => $request->item_id,
            'reported_by' => $request->reported_by,
            'reason' => $request->reason,
            'description' => $request->description,
            'status' => $request->status,
            'action_taken' => $request->action_taken,
            'reviewed_by' => in_array($request->status, ['reviewed', 'dismissed', 'action_taken']) ? auth()->id() : null,
            'reviewed_at' => in_array($request->status, ['reviewed', 'dismissed', 'action_taken']) ? now() : null,
        ]);

        // إذا تم اتخاذ إجراء، قم بتحديث حالة السلعة
        if ($request->status == 'action_taken') {
            $item = $report->item;

            if ($request->action_taken == 'remove_item') {
                $item->update(['status' => 'removed']);
            } elseif ($request->action_taken == 'hide_item') {
                $item->update(['status' => 'pending']);
            } elseif ($request->action_taken == 'ban_seller') {
                $item->seller->update(['is_banned' => true, 'ban_reason' => 'بلاغ: '.$report->reason]);
            }
        }

        return redirect()->route('admin.reports.show', $report)
            ->with('success', 'تم إضافة البلاغ بنجاح');
    }

    // عرض نموذج تعديل بلاغ
    public function edit(Report $report)
    {
        $items = Item::with('seller')->latest()->get();
        $users = User::where('is_banned', false)->orderBy('name')->get();

        return view('admin.reports.edit', compact('report', 'items', 'users'));
    }

    // تحديث بلاغ
    public function update(Request $request, Report $report)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'reported_by' => 'required|exists:users,id',
            'reason' => 'required|in:duplicate,prohibited_item,fake_item,misleading,other',
            'description' => 'required|string|min:10',
            'status' => 'required|in:pending,reviewed,dismissed,action_taken',
            'action_taken' => 'nullable|string',
        ]);

        $oldStatus = $report->status;
        $newStatus = $request->status;

        // تحديث البلاغ
        $report->update([
            'item_id' => $request->item_id,
            'reported_by' => $request->reported_by,
            'reason' => $request->reason,
            'description' => $request->description,
            'status' => $newStatus,
            'action_taken' => $request->action_taken,
            'reviewed_by' => in_array($newStatus, ['reviewed', 'dismissed', 'action_taken']) ? auth()->id() : $report->reviewed_by,
            'reviewed_at' => in_array($newStatus, ['reviewed', 'dismissed', 'action_taken']) && $oldStatus != $newStatus ? now() : $report->reviewed_at,
        ]);

        // معالجة تغيير حالة السلعة بناءً على الإجراء
        $item = $report->item;

        // إذا تم تغيير الحالة إلى action_taken
        if ($newStatus == 'action_taken' && $oldStatus != 'action_taken') {
            if ($request->action_taken == 'remove_item') {
                $item->update(['status' => 'removed']);
            } elseif ($request->action_taken == 'hide_item') {
                $item->update(['status' => 'pending']);
            } elseif ($request->action_taken == 'ban_seller') {
                $item->seller->update(['is_banned' => true, 'ban_reason' => 'بلاغ: '.$report->reason]);
            }
        }

        // إذا تم تغيير الحالة من action_taken إلى شيء آخر، أعد حالة السلعة
        if ($oldStatus == 'action_taken' && $newStatus != 'action_taken') {
            if ($item->status == 'removed' || $item->status == 'pending') {
                $item->update(['status' => 'available']);
            }
        }

        return redirect()->route('admin.reports.show', $report)
            ->with('success', 'تم تحديث البلاغ بنجاح');
    }

    // عرض تفاصيل بلاغ معين
    public function show(Report $report)
    {
        $report->load(['item', 'reportedBy', 'reviewedBy', 'item.seller']);

        // بلاغات أخرى لنفس السلعة
        $otherReports = Report::where('item_id', $report->item_id)
            ->where('id', '!=', $report->id)
            ->with('reportedBy')
            ->get();

        return view('admin.reports.show', compact('report', 'otherReports'));
    }

    // مراجعة البلاغ واتخاذ إجراء
    public function review(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:reviewed,dismissed,action_taken',
            'action_taken' => 'required_if:status,action_taken|nullable|string',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $report->status;

        $report->update([
            'status' => $request->status,
            'action_taken' => $request->action_taken,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // إذا تم اتخاذ إجراء، قم بتحديث حالة السلعة
        if ($request->status == 'action_taken') {
            $item = $report->item;

            if ($request->action_taken == 'remove_item') {
                $item->update(['status' => 'removed']);
            } elseif ($request->action_taken == 'hide_item') {
                $item->update(['status' => 'pending']);
            } elseif ($request->action_taken == 'ban_seller') {
                $item->seller->update(['is_banned' => true, 'ban_reason' => 'بلاغات متكررة: '.$report->reason]);
            }
        }

        $message = $this->getStatusMessage($request->status);

        return redirect()->route('admin.reports.show', $report)
            ->with('success', $message);
    }

    // حذف بلاغ (للبلاغات غير الضرورية)
    public function destroy(Report $report)
    {
        $report->delete();

        return redirect()->route('admin.reports.index')
            ->with('success', 'تم حذف البلاغ بنجاح');
    }

    // إحصائيات مفصلة
    public function statistics()
    {
        // إحصائيات يومية
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dailyStats[] = [
                'date' => $date,
                'count' => Report::whereDate('created_at', $date)->count(),
            ];
        }

        // أكثر السلع بلاغاً
        $topReportedItems = Report::select('item_id', DB::raw('count(*) as total'))
            ->with('item')
            ->groupBy('item_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // أكثر المستخدمين بلاغاً
        $topReporters = Report::select('reported_by', DB::raw('count(*) as total'))
            ->with('reportedBy')
            ->groupBy('reported_by')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // متوسط وقت معالجة البلاغ
        $avgResolutionTime = Report::whereNotNull('reviewed_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, reviewed_at)) as avg_hours'))
            ->first();

        return view('admin.reports.statistics', compact('dailyStats', 'topReportedItems', 'topReporters', 'avgResolutionTime'));
    }

    // تصدير البلاغات إلى CSV
    public function export(Request $request)
    {
        $query = Report::with(['item', 'reportedBy']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $reports = $query->get();

        $filename = 'reports_export_'.date('Y-m-d_His').'.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'"');

        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($handle, [
            '#', 'السلعة', 'المبلغ', 'سبب البلاغ', 'الوصف', 'الحالة', 'الإجراء المتخذ', 'تاريخ البلاغ', 'تاريخ المراجعة',
        ]);

        foreach ($reports as $report) {
            fputcsv($handle, [
                $report->id,
                $report->item->name,
                $report->reportedBy->name.' ('.$report->reportedBy->phone.')',
                $this->getReasonText($report->reason),
                $report->description,
                $this->getStatusText($report->status),
                $report->action_taken ?? '-',
                $report->created_at->format('Y-m-d H:i'),
                $report->reviewed_at ? $report->reviewed_at->format('Y-m-d H:i') : '-',
            ]);
        }

        fclose($handle);
        exit;
    }

    private function getReasonText($reason)
    {
        $reasons = [
            'duplicate' => 'منشور مكرر',
            'prohibited_item' => 'سلعة ممنوعة',
            'fake_item' => 'سلعة مزيفة',
            'misleading' => 'وصف مضلل',
            'other' => 'سبب آخر',
        ];

        return $reasons[$reason] ?? $reason;
    }

    private function getStatusText($status)
    {
        $statuses = [
            'pending' => 'قيد المراجعة',
            'reviewed' => 'تمت المراجعة',
            'dismissed' => 'تم الرفض',
            'action_taken' => 'تم اتخاذ إجراء',
        ];

        return $statuses[$status] ?? $status;
    }

    private function getStatusMessage($status)
    {
        $messages = [
            'reviewed' => 'تمت مراجعة البلاغ، لم يتم اتخاذ إجراء',
            'dismissed' => 'تم رفض البلاغ',
            'action_taken' => 'تم اتخاذ الإجراء المناسب',
        ];

        return $messages[$status] ?? 'تم تحديث حالة البلاغ';
    }
}
