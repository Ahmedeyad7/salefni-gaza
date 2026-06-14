{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>سلفني - إنشاء حساب جديد</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');
        * { font-family: 'Tajawal', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-teal-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
        <!-- Logo -->
        <div class="text-center mb-6">
            <div class="text-6xl mb-2">🤝</div>
            <h1 class="text-3xl font-bold text-green-700">سلفني</h1>
            <p class="text-gray-600">انضم إلى مجتمع المقايضة في غزة</p>
        </div>
        
        <!-- Register Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="gradient-bg px-6 py-4">
                <h2 class="text-xl font-bold text-white text-center flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus"></i>
                    <span>إنشاء حساب جديد</span>
                </h2>
            </div>
            
            <div class="p-6">
                @if ($errors->any())
                <div class="bg-red-50 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-exclamation-circle"></i>
                        <span class="font-semibold">يرجى تصحيح الأخطاء التالية</span>
                    </div>
                    <ul class="text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- الاسم الكامل -->
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">
                                <i class="fas fa-user ml-1"></i> الاسم الكامل *
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="أحمد محمد">
                        </div>
                        
                        <!-- رقم الهاتف -->
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">
                                <i class="fas fa-phone ml-1"></i> رقم الهاتف *
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" required dir="ltr"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="059xxxxxxx">
                            <p class="text-xs text-gray-500 mt-1">مثال: 0591234567</p>
                        </div>
                        
                        <!-- البريد الإلكتروني -->
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">
                                <i class="fas fa-envelope ml-1"></i> البريد الإلكتروني (اختياري)
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" dir="ltr"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="example@email.com">
                        </div>
                        
                        <!-- كلمة المرور -->
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">
                                <i class="fas fa-lock ml-1"></i> كلمة المرور *
                            </label>
                            <input type="password" name="password" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="********">
                            <p class="text-xs text-gray-500 mt-1">يجب أن تكون 8 أحرف على الأقل</p>
                        </div>
                        
                        <!-- تأكيد كلمة المرور -->
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">
                                <i class="fas fa-check-circle ml-1"></i> تأكيد كلمة المرور *
                            </label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="********">
                        </div>
                        
                        <!-- المنطقة -->
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">
                                <i class="fas fa-map-marker-alt ml-1"></i> المنطقة *
                            </label>
                            <select name="location_area" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">اختر المنطقة</option>
                                <option value="شمال غزة" {{ old('location_area') == 'شمال غزة' ? 'selected' : '' }}>شمال غزة</option>
                                <option value="غزة" {{ old('location_area') == 'غزة' ? 'selected' : '' }}>غزة</option>
                                <option value="الوسطى" {{ old('location_area') == 'الوسطى' ? 'selected' : '' }}>الوسطى</option>
                                <option value="خان يونس" {{ old('location_area') == 'خان يونس' ? 'selected' : '' }}>خان يونس</option>
                                <option value="رفح" {{ old('location_area') == 'رفح' ? 'selected' : '' }}>رفح</option>
                            </select>
                        </div>
                        
                        <!-- الحي/المخيم -->
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-gray-700">
                                <i class="fas fa-home ml-1"></i> الحي/المخيم (اختياري)
                            </label>
                            <input type="text" name="neighborhood" value="{{ old('neighborhood') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="مثال: الشجاعية، جباليا">
                        </div>
                    </div>
                    
                    <!-- الشروط والأحكام -->
                    <div class="mt-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="terms" required class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                            <span class="mr-2 text-sm text-gray-600">
                                أوافق على <a href="#" class="text-green-600 hover:underline">الشروط والأحكام</a> وسياسة الخصوصية
                            </span>
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="w-full gradient-bg text-white py-3 rounded-xl font-semibold hover:opacity-90 transition transform hover:scale-105 mt-6">
                        <i class="fas fa-user-plus ml-2"></i> إنشاء حساب
                    </button>
                </form>
                
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        لديك حساب بالفعل؟
                        <a href="{{ route('login') }}" class="text-green-600 font-semibold hover:underline">
                            تسجيل دخول
                        </a>
                    </p>
                </div>
                
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500">أو</span>
                    </div>
                </div>
                
                <a href="{{ route('home') }}" class="block text-center text-gray-500 hover:text-gray-700 transition">
                    <i class="fas fa-arrow-right ml-1"></i> العودة إلى الرئيسية
                </a>
            </div>
        </div>
        
        <!-- Points Info -->
        <div class="mt-6 bg-green-100 rounded-xl p-4 text-center">
            <i class="fas fa-gift text-green-600 text-xl mb-2 block"></i>
            <p class="text-green-800 text-sm">
                🎁 ستحصل على <span class="font-bold">50 نقطة ترحيبية</span> عند إنشاء حساب جديد!
            </p>
        </div>
    </div>
</body>
</html>