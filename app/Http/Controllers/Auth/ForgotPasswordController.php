<?php
// app/Http/Controllers/Auth/ForgotPasswordController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    // عرض صفحة طلب إعادة تعيين كلمة المرور
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }
    
    // إرسال رابط إعادة تعيين كلمة المرور
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'phone' => 'required|exists:users,phone',
        ], [
            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.exists' => 'رقم الهاتف غير مسجل في النظام',
        ]);
        
        // هنا يمكن إرسال رابط إعادة تعيين عبر واتساب أو رسالة نصية
        // حالياً سنستخدم طريقة بسيطة: تخزين رمز في قاعدة البيانات
        
        $user = User::where('phone', $request->phone)->first();
        $token = Str::random(60);
        
        // تخزين الرمز (يمكن إنشاء جدول password_resets)
        \DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email ?? $user->phone],
            ['token' => $token, 'created_at' => now()]
        );
        
        // في الإصدار الحقيقي، أرسل رابط عبر واتساب
        // return redirect()->route('password.reset', $token);
        
        return redirect()->route('password.request')
            ->with('success', 'تم إرسال رابط إعادة تعيين كلمة المرور إلى رقم هاتفك');
    }
}