<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    // عرض قائمة طلبات التوثيق
    public function index(Request $request)
    {
        $query = UserVerification::with(['user', 'verifiedBy']);
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('id_card_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->search . '%')
                         ->orWhere('phone', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // فلتر حسب الحالة
        if ($request->has('status') && $request->status) {
            $query->where('verification_status', $request->status);
        }
        
        $verifications = $query->latest()->paginate(20);
        
        $stats = [
            'total' => UserVerification::count(),
            'pending' => UserVerification::where('verification_status', 'pending')->count(),
            'verified' => UserVerification::where('verification_status', 'verified')->count(),
            'rejected' => UserVerification::where('verification_status', 'rejected')->count(),
            'pending_users' => User::doesntHave('verification')->count(),
        ];
        
        return view('admin.verifications.index', compact('verifications', 'stats'));
    }
    
    // عرض تفاصيل طلب توثيق
    public function show(UserVerification $verification)
    {
        $verification->load(['user', 'verifiedBy']);
        
        return view('admin.verifications.show', compact('verification'));
    }
    
    // قبول طلب التوثيق
    public function approve(UserVerification $verification)
    {
        $verification->update([
            'verification_status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);
        
        return redirect()->route('admin.verifications.show', $verification)
            ->with('success', 'تم قبول طلب التوثيق بنجاح');
    }
    
    // رفض طلب التوثيق
    public function reject(Request $request, UserVerification $verification)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);
        
        $verification->update([
            'verification_status' => 'rejected',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);
        
        return redirect()->route('admin.verifications.show', $verification)
            ->with('success', 'تم رفض طلب التوثيق');
    }
    
    // حذف طلب توثيق
    public function destroy(UserVerification $verification)
    {
        // حذف الصور المرتبطة
        if ($verification->id_card_image_front) {
            Storage::disk('public')->delete($verification->id_card_image_front);
        }
        if ($verification->id_card_image_back) {
            Storage::disk('public')->delete($verification->id_card_image_back);
        }
        
        $verification->delete();
        
        return redirect()->route('admin.verifications.index')
            ->with('success', 'تم حذف طلب التوثيق بنجاح');
    }
    
    // عرض المستخدمين غير الموثقين
    public function unverified()
    {
        $users = User::whereDoesntHave('verification')
            ->orWhereHas('verification', function($q) {
                $q->where('verification_status', 'rejected');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.verifications.unverified', compact('users'));
    }
    
// تعديل دالة sendRequest
public function sendRequest(User $user)
{
    // التحقق من وجود طلب سابق
    $existing = UserVerification::where('user_id', $user->id)->first();
    
    if ($existing && $existing->verification_status == 'pending') {
        return back()->with('error', 'هذا المستخدم لديه طلب توثيق قيد المراجعة بالفعل');
    }
    
    if ($existing && $existing->verification_status == 'verified') {
        return back()->with('error', 'هذا المستخدم موثق بالفعل');
    }
    
    // حذف الطلب المرفوض القديم إن وجد
    if ($existing && $existing->verification_status == 'rejected') {
        if ($existing->id_card_image_front) {
            Storage::disk('public')->delete($existing->id_card_image_front);
        }
        if ($existing->id_card_image_back) {
            Storage::disk('public')->delete($existing->id_card_image_back);
        }
        $existing->delete();
    }
    
    // إنشاء طلب جديد بحالة pending
    $verification = UserVerification::create([
        'user_id' => $user->id,
        'verification_status' => 'pending',
    ]);
    
    // إعادة توجيه المستخدم إلى صفحة إكمال الطلب
    return redirect()->route('admin.verifications.complete', $verification)
        ->with('success', 'تم إنشاء طلب توثيق جديد، قم بإدخال بيانات المستخدم');
}

// عرض صفحة إكمال بيانات التوثيق (للأدمن)
public function complete(UserVerification $verification)
{
    return view('admin.verifications.complete', compact('verification'));
}

// حفظ بيانات التوثيق (للأدمن)
public function completeStore(Request $request, UserVerification $verification)
{
    $request->validate([
        'id_card_number' => 'required|string|min:9|max:20',
        'id_card_image_front' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'id_card_image_back' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);
    
    // رفع الصور
    $frontImage = $request->file('id_card_image_front')->store('verifications', 'public');
    $backImage = $request->file('id_card_image_back')->store('verifications', 'public');
    
    // تحديث الطلب بالبيانات
    $verification->update([
        'id_card_number' => $request->id_card_number,
        'id_card_image_front' => $frontImage,
        'id_card_image_back' => $backImage,
        'verification_status' => 'pending', // يبقى pending للمراجعة
    ]);
    
    return redirect()->route('admin.verifications.show', $verification)
        ->with('success', 'تم حفظ بيانات التوثيق بنجاح، يمكنك الآن مراجعة الطلب');
}
    
    // إحصائيات التوثيق
    public function statistics()
    {
        // إحصائيات يومية
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dailyStats[] = [
                'date' => $date,
                'pending' => UserVerification::whereDate('created_at', $date)->where('verification_status', 'pending')->count(),
                'verified' => UserVerification::whereDate('verified_at', $date)->where('verification_status', 'verified')->count(),
                'rejected' => UserVerification::whereDate('verified_at', $date)->where('verification_status', 'rejected')->count(),
            ];
        }
        
        // نسبة التوثيق
        $totalUsers = User::count();
        $verifiedUsers = User::whereHas('verification', function($q) {
            $q->where('verification_status', 'verified');
        })->count();
        
        $verificationRate = $totalUsers > 0 ? round(($verifiedUsers / $totalUsers) * 100, 1) : 0;
        
        return view('admin.verifications.statistics', compact('dailyStats', 'verificationRate', 'verifiedUsers', 'totalUsers'));
    }
    
    // تصدير طلبات التوثيق إلى CSV
    public function export(Request $request)
    {
        $query = UserVerification::with(['user']);
        
        if ($request->has('status') && $request->status) {
            $query->where('verification_status', $request->status);
        }
        
        $verifications = $query->get();
        
        $filename = 'verifications_export_' . date('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($handle, [
            '#', 'المستخدم', 'رقم الهاتف', 'رقم الهوية', 'الحالة', 'تاريخ الطلب', 'تاريخ المراجعة', 'سبب الرفض'
        ]);
        
        foreach ($verifications as $verification) {
            fputcsv($handle, [
                $verification->id,
                $verification->user->name,
                $verification->user->phone,
                $verification->id_card_number ?? '-',
                $verification->verification_status == 'pending' ? 'قيد المراجعة' : ($verification->verification_status == 'verified' ? 'موثق' : 'مرفوض'),
                $verification->created_at->format('Y-m-d H:i'),
                $verification->verified_at ? $verification->verified_at->format('Y-m-d H:i') : '-',
                $verification->rejection_reason ?? '-',
            ]);
        }
        
        fclose($handle);
        exit;
    }
}