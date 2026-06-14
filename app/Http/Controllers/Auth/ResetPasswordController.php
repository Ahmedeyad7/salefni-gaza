<?php
// app/Http/Controllers/Auth/ResetPasswordController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Models\User;

class ResetPasswordController extends Controller
{
    // عرض صفحة إعادة تعيين كلمة المرور
    public function showResetForm($token)
    {
        return view('auth.reset-password', compact('token'));
    }
    
    // معالجة إعادة تعيين كلمة المرور
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'phone' => 'required|exists:users,phone',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        // التحقق من الرمز
        $reset = \DB::table('password_reset_tokens')
            ->where('token', $request->token)
            ->first();
        
        if (!$reset) {
            return back()->withErrors(['phone' => 'رابط إعادة التعيين غير صالح']);
        }
        
        $user = User::where('phone', $request->phone)->first();
        
        if (!$user) {
            return back()->withErrors(['phone' => 'المستخدم غير موجود']);
        }
        
        // تحديث كلمة المرور
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        
        // حذف الرمز
        \DB::table('password_reset_tokens')->where('token', $request->token)->delete();
        
        return redirect()->route('login')->with('success', 'تم تغيير كلمة المرور بنجاح. يمكنك تسجيل الدخول الآن');
    }
}