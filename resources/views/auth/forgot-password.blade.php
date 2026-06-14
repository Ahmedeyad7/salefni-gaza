{{-- resources/views/auth/forgot-password.blade.php --}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلفني - نسيت كلمة المرور</title>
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
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="text-6xl mb-3">🔐</div>
            <h1 class="text-3xl font-bold text-green-600">نسيت كلمة المرور؟</h1>
            <p class="text-gray-500 mt-1">أدخل رقم هاتفك لإعادة تعيين كلمة المرور</p>
        </div>
        
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="gradient-bg px-6 py-4">
                <h2 class="text-xl font-bold text-white text-center">استعادة كلمة المرور</h2>
            </div>
            
            <div class="p-6">
                @if (session('success'))
                <div class="bg-green-50 border-r-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
                @endif
                
                @if ($errors->any())
                <div class="bg-red-50 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
                @endif
                
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-2">رقم الهاتف</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required dir="ltr"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="059xxxxxxx">
                    </div>
                    
                    <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
                        إرسال رابط إعادة التعيين
                    </button>
                </form>
                
                <div class="text-center mt-6">
                    <a href="{{ route('login') }}" class="text-green-600 hover:underline">
                        <i class="fas fa-arrow-right ml-1"></i> العودة إلى تسجيل الدخول
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>