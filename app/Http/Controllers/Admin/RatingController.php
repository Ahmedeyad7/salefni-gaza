<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    // عرض قائمة التقييمات
    public function index(Request $request)
    {
        $query = Rating::with(['rater', 'rated', 'transaction']);
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('comment', 'like', '%' . $request->search . '%')
                  ->orWhereHas('rater', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->search . '%')
                         ->orWhere('phone', 'like', '%' . $request->search . '%');
                  })
                  ->orWhereHas('rated', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->search . '%')
                         ->orWhere('phone', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // فلتر حسب مستوى التقييم
        if ($request->has('rating_level') && $request->rating_level) {
            if ($request->rating_level == 'high') {
                $query->highRated();
            } elseif ($request->rating_level == 'low') {
                $query->lowRated();
            }
        }
        
        // فلتر حسب المستخدم المقيّم (rater)
        if ($request->has('rater_id') && $request->rater_id) {
            $query->where('rater_id', $request->rater_id);
        }
        
        // فلتر حسب المستخدم المُقَيَّم (rated)
        if ($request->has('rated_id') && $request->rated_id) {
            $query->where('rated_id', $request->rated_id);
        }
        
        // فلتر حسب المعاملة
        if ($request->has('transaction_id') && $request->transaction_id) {
            $query->where('transaction_id', $request->transaction_id);
        }
        
        // فلتر حسب التاريخ
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $ratings = $query->latest()->paginate(20);
        
        // إحصائيات
        $stats = [
            'total' => Rating::count(),
            'average' => Rating::avg('rating') ?? 0,
            'high' => Rating::highRated()->count(),
            'low' => Rating::lowRated()->count(),
            'with_comment' => Rating::whereNotNull('comment')->where('comment', '!=', '')->count(),
            'avg_communication' => Rating::avg('communication_score') ?? 0,
            'avg_delivery' => Rating::avg('delivery_score') ?? 0,
            'distribution' => [
                1 => Rating::where('rating', 1)->count(),
                2 => Rating::where('rating', 2)->count(),
                3 => Rating::where('rating', 3)->count(),
                4 => Rating::where('rating', 4)->count(),
                5 => Rating::where('rating', 5)->count(),
            ],
        ];
        
        $users = User::orderBy('name')->get();
        
        return view('admin.ratings.index', compact('ratings', 'stats', 'users'));
    }
    
    // عرض تفاصيل تقييم معين
    public function show(Rating $rating)
    {
        $rating->load(['rater', 'rated', 'transaction', 'transaction.offer', 'transaction.offer.item']);
        
        return view('admin.ratings.show', compact('rating'));
    }
    
    // عرض نموذج إضافة تقييم جديد (يدوي)
    public function create()
    {
        $users = User::where('is_banned', false)->orderBy('name')->get();
        $transactions = Transaction::where('status', 'completed')
            ->with(['fromUser', 'toUser', 'offer.item'])
            ->latest()
            ->get();
        
        return view('admin.ratings.create', compact('users', 'transactions'));
    }
    
    // حفظ تقييم جديد
    public function store(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'rater_id' => 'required|exists:users,id|different:rated_id',
            'rated_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
            'communication_score' => 'nullable|integer|min:1|max:5',
            'delivery_score' => 'nullable|integer|min:1|max:5',
        ]);
        
        // التحقق من عدم وجود تقييم مكرر
        $exists = Rating::where('transaction_id', $request->transaction_id)
            ->where('rater_id', $request->rater_id)
            ->where('rated_id', $request->rated_id)
            ->exists();
        
        if ($exists) {
            return back()->with('error', 'هذا التقييم موجود بالفعل');
        }
        
        $rating = Rating::create([
            'transaction_id' => $request->transaction_id,
            'rater_id' => $request->rater_id,
            'rated_id' => $request->rated_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'communication_score' => $request->communication_score,
            'delivery_score' => $request->delivery_score,
        ]);
        
        return redirect()->route('admin.ratings.show', $rating)
            ->with('success', 'تم إضافة التقييم بنجاح');
    }
    
    // عرض نموذج تعديل تقييم
    public function edit(Rating $rating)
    {
        $users = User::where('is_banned', false)->orderBy('name')->get();
        $transactions = Transaction::where('status', 'completed')
            ->with(['fromUser', 'toUser', 'offer.item'])
            ->latest()
            ->get();
        
        return view('admin.ratings.edit', compact('rating', 'users', 'transactions'));
    }
    
    // تحديث تقييم
    public function update(Request $request, Rating $rating)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'rater_id' => 'required|exists:users,id|different:rated_id',
            'rated_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
            'communication_score' => 'nullable|integer|min:1|max:5',
            'delivery_score' => 'nullable|integer|min:1|max:5',
        ]);
        
        $rating->update([
            'transaction_id' => $request->transaction_id,
            'rater_id' => $request->rater_id,
            'rated_id' => $request->rated_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'communication_score' => $request->communication_score,
            'delivery_score' => $request->delivery_score,
        ]);
        
        // تحديث تقييم المستخدم (سيتم تلقائياً في الموديل)
        
        return redirect()->route('admin.ratings.show', $rating)
            ->with('success', 'تم تحديث التقييم بنجاح');
    }
    
    // حذف تقييم
    public function destroy(Rating $rating)
    {
        $ratedUser = $rating->rated;
        $rating->delete();
        
        // تحديث تقييم المستخدم بعد الحذف
        $ratedUser->updateRating();
        
        return redirect()->route('admin.ratings.index')
            ->with('success', 'تم حذف التقييم بنجاح');
    }
    
    // إحصائيات متقدمة
    public function statistics()
    {
        // إحصائيات يومية لآخر 7 أيام
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dailyStats[] = [
                'date' => $date,
                'count' => Rating::whereDate('created_at', $date)->count(),
                'avg_rating' => Rating::whereDate('created_at', $date)->avg('rating') ?? 0,
            ];
        }
        
        // أفضل المستخدمين تقييماً
        $topUsers = User::where('rating_avg', '>', 0)
            ->orderBy('rating_avg', 'desc')
            ->limit(10)
            ->get();
        
        // أكثر المستخدمين تقييماً للآخرين
        $mostActiveRaters = Rating::select('rater_id', DB::raw('count(*) as total'))
            ->with('rater')
            ->groupBy('rater_id')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();
        
        // توزيع التقييمات حسب الشهر
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $monthlyStats[] = [
                'month' => now()->subMonths($i)->format('M Y'),
                'avg' => Rating::whereYear('created_at', now()->subMonths($i)->year)
                    ->whereMonth('created_at', now()->subMonths($i)->month)
                    ->avg('rating') ?? 0,
                'count' => Rating::whereYear('created_at', now()->subMonths($i)->year)
                    ->whereMonth('created_at', now()->subMonths($i)->month)
                    ->count(),
            ];
        }
        
        return view('admin.ratings.statistics', compact('dailyStats', 'topUsers', 'mostActiveRaters', 'monthlyStats'));
    }
    
    // تصدير التقييمات إلى CSV
    public function export(Request $request)
    {
        $query = Rating::with(['rater', 'rated', 'transaction']);
        
        if ($request->has('rating_level') && $request->rating_level) {
            if ($request->rating_level == 'high') {
                $query->highRated();
            } elseif ($request->rating_level == 'low') {
                $query->lowRated();
            }
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $ratings = $query->get();
        
        $filename = 'ratings_export_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($handle, [
            '#', 'المقيّم', 'المُقيَّم', 'المعاملة', 'التقييم العام', 'التواصل', 'التسليم', 'المتوسط', 'التعليق', 'التاريخ'
        ]);
        
        foreach ($ratings as $rating) {
            fputcsv($handle, [
                $rating->id,
                $rating->rater->name . ' (' . $rating->rater->phone . ')',
                $rating->rated->name . ' (' . $rating->rated->phone . ')',
                '#TRX-' . $rating->transaction_id,
                $rating->rating . ' ★',
                $rating->communication_score ? $rating->communication_score . ' ★' : '-',
                $rating->delivery_score ? $rating->delivery_score . ' ★' : '-',
                $rating->average_score,
                $rating->comment ?? '-',
                $rating->created_at->format('Y-m-d H:i'),
            ]);
        }
        
        fclose($handle);
        exit;
    }
}