<?php
// app/Http/Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // عرض صفحة التسجيل
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    
    // معالجة التسجيل
    public function register(Request $request)
    {
        // التحقق من صحة البيانات
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'location_area' => 'required|in:شمال غزة,غزة,الوسطى,خان يونس,رفح',
            'neighborhood' => 'nullable|string|max:100',
            'terms' => 'required|accepted',
        ], [
            'name.required' => 'الاسم الكامل مطلوب',
            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.unique' => 'رقم الهاتف مسجل مسبقاً',
            'email.unique' => 'البريد الإلكتروني مسجل مسبقاً',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
            'location_area.required' => 'المنطقة مطلوبة',
            'terms.accepted' => 'يجب الموافقة على الشروط والأحكام',
        ]);
        
        // إنشاء مستخدم جديد
        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'location_area' => $request->location_area,
            'neighborhood' => $request->neighborhood,
            'points_balance' => 50, // 50 نقطة ترحيبية
            'rating_avg' => 0,
            'total_ratings' => 0,
            'successful_barters' => 0,
            'failed_barters' => 0,
            'is_active' => true,
            'is_banned' => false,
            'is_admin' => false,
        ]);
        
        // تسجيل الدخول تلقائياً
        Auth::login($user);
        
        // تحديث آخر ظهور
        $user->update(['last_seen_at' => now()]);
        
        // توجيه المستخدم إلى لوحة التحكم
        return redirect()->route('home')->with('success', 'تم إنشاء الحساب بنجاح! 🎉');
    }
}