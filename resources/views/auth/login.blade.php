{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>سلفني - تسجيل دخول</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');
        * { font-family: 'Tajawal', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        .input-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-teal-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="text-7xl mb-3 animate-bounce">🤝</div>
            <h1 class="text-3xl font-bold text-green-700">سلفني</h1>
            <p class="text-gray-600 mt-1">منصة المقايضة في غزة</p>
        </div>
        
        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden transform hover:scale-105 transition duration-300">
            <div class="gradient-bg px-6 py-4">
                <h2 class="text-xl font-bold text-white text-center flex items-center justify-center gap-2">
                    <i class="fas fa-lock"></i>
                    <span>تسجيل الدخول</span>
                </h2>
            </div>
            
            <div class="p-6">
                @if (session('success'))
                <div class="bg-green-50 border-r-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif
                
                @if ($errors->any())
                <div class="bg-red-50 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-exclamation-circle"></i>
                        <span class="font-semibold">خطأ</span>
                    </div>
                    <ul class="text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <!-- البريد الإلكتروني أو رقم الهاتف -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold mb-2 text-gray-700">
                            <i class="fas fa-user ml-1"></i> رقم الهاتف أو البريد الإلكتروني
                        </label>
                        <div class="relative">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="text" name="login" value="{{ old('login') }}" 
                                   class="w-full pr-10 pl-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                                   placeholder="059xxxxxxx أو example@email.com" required>
                        </div>
                    </div>
                    
                    <!-- كلمة المرور -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold mb-2 text-gray-700">
                            <i class="fas fa-lock ml-1"></i> كلمة المرور
                        </label>
                        <div class="relative">
                            <i class="fas fa-key input-icon"></i>
                            <input type="password" name="password" id="password"
                                   class="w-full pr-10 pl-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                                   placeholder="********" required>
                            <button type="button" onclick="togglePassword()" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Remember Me & Forgot Password -->
                    {{-- <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                            <span class="mr-2 text-sm text-gray-600">تذكرني</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm text-green-600 hover:underline">
                            نسيت كلمة المرور؟
                        </a>
                    </div> --}}
                    
                    <!-- Submit Button -->
                    <button type="submit" class="w-full gradient-bg text-white py-3 rounded-xl font-semibold hover:opacity-90 transition transform hover:scale-105">
                        <i class="fas fa-sign-in-alt ml-2"></i> تسجيل دخول
                    </button>
                </form>
                
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        ليس لديك حساب؟
                        <a href="{{ route('register') }}" class="text-green-600 font-semibold hover:underline">
                            إنشاء حساب جديد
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
        
        <!-- Info Box -->
        <div class="mt-6 bg-green-100 rounded-xl p-4 text-center">
            <i class="fas fa-gift text-green-600 text-xl mb-2 block"></i>
            <p class="text-green-800 text-sm">
                🎁 ستحصل على <span class="font-bold">50 نقطة ترحيبية</span> عند إنشاء حساب جديد!
            </p>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>