{{-- resources/views/admin/auth/login.blade.php --}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلفني - تسجيل دخول المدير</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap');
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #1e3a5f 0%, #0d2b42 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="text-7xl mb-4">🔐</div>
            <h1 class="text-3xl font-bold text-white">سلفني</h1>
            <p class="text-white opacity-80 mt-2">لوحة تحكم المدير</p>
        </div>
        
        <!-- Login Form -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                <div class="font-bold mb-1">⚠️ خطأ في تسجيل الدخول</div>
                <ul class="text-sm">
                    @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">البريد الإلكتروني</label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                           placeholder="admin@salefni.com"
                           required>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">كلمة المرور</label>
                    <input type="password" 
                           name="password" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                           placeholder="********"
                           required>
                </div>
                
                <button type="submit" 
                        class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                    دخول إلى لوحة التحكم
                </button>
            </form>
            
            {{-- <div class="text-center mt-6">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700 text-sm">
                    ← العودة إلى الموقع الرئيسي
                </a>
            </div> --}}
        </div>
        
        <div class="text-center text-white text-xs opacity-70 mt-6">
            هذه الصفحة مخصصة للمديرين فقط
        </div>
    </div>
</body>
</html>