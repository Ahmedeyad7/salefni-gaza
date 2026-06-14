<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    // معالجة تسجيل الدخول
    public function login(Request $request)
    {
        // التحقق من صحة البيانات
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'remember' => 'boolean',
        ], [
            'login.required' => 'البريد الإلكتروني أو رقم الهاتف مطلوب',
            'password.required' => 'كلمة المرور مطلوبة',
        ]);
        
        // تحديد نوع الإدخال (بريد إلكتروني أم هاتف)
        $login = $request->login;
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        
        // محاولة تسجيل الدخول
        $credentials = [
            $field => $login,
            'password' => $request->password
        ];
        
        if (Auth::attempt($credentials, $request->remember)) {
            $user = Auth::user();
            
            // التحقق من أن المستخدم غير محظور
            if ($user->is_banned) {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'هذا الحساب محظور. يرجى التواصل مع الدعم الفني.',
                ])->onlyInput('login');
            }
            
            // التحقق من أن الحساب نشط
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'هذا الحساب غير نشط. يرجى التواصل مع الدعم الفني.',
                ])->onlyInput('login');
            }
            
            // تحديث آخر ظهور
            $user->update(['last_seen_at' => now()]);
            
            // توجيه الأدمن إلى لوحة تحكم مختلفة
            if ($user->is_admin) {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            // توجيه المستخدم العادي
            return redirect()->intended(route('home'));
        }
        
        // فشل تسجيل الدخول
        return back()->withErrors([
            'login' => 'البيانات المدخلة غير صحيحة',
        ])->onlyInput('login');
    }
}