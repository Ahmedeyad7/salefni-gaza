{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings['app_name'] ?? 'سلفني' }} - @yield('title', $settings['app_description'] ?? 'منصة المقايضة لأهل غزة')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cairo:wght@300;400;600;700;900&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Favicon -->
    @if (isset($settings['app_favicon']) && $settings['app_favicon'])
        <link rel="icon" type="image/png" href="{{ Storage::url($settings['app_favicon']) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pal-green': '#1a7a4a',
                        'pal-green-light': '#2d9a5f',
                        'pal-green-soft': '#e8f5ee',
                        'pal-red': '#c1121f',
                        'pal-red-soft': '#fde8ea',
                        'pal-black': '#1d1d1d',
                        'pal-cream': '#faf8f3',
                        'pal-beige': '#f5f0e8',
                    },
                    fontFamily: {
                        'cairo': ['Cairo', 'sans-serif'],
                        'amiri': ['Amiri', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }

        .vintage-texture {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100' height='100' filter='url(%23noise)' opacity='0.05'/%3E%3C/svg%3E");
        }

        .hand-drawn-border {
            border-radius: 255px 15px 225px 15px / 15px 225px 15px 255px;
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(2deg);
            }
        }

        .floating-delayed {
            animation: float 6s ease-in-out infinite;
            animation-delay: 3s;
        }

        .gradient-vintage {
            background: linear-gradient(135deg, #faf8f3 0%, #f0ebe0 50%, #e8f5ee 100%);
        }

        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Alert animation */
        .alert-slide {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            animation: slideInRight 0.5s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="bg-pal-cream vintage-texture">

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="alert-slide bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
            <i class="fas fa-check-circle ml-2"></i> {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.alert-slide')?.remove();
            }, 5000);
        </script>
    @endif

    @if (session('error'))
        <div class="alert-slide bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
            <i class="fas fa-exclamation-circle ml-2"></i> {{ session('error') }}
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.alert-slide')?.remove();
            }, 5000);
        </script>
    @endif

    <!-- Navigation -->
    <nav
        class="fixed w-full z-50 bg-pal-cream/90 backdrop-blur-md border-b border-pal-green/10 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-3">
                    @if (isset($settings['app_logo']) && $settings['app_logo'])
                        <img src="{{ Storage::url($settings['app_logo']) }}"
                            class="w-12 h-12 rounded-full object-cover">
                    @else
                        <div class="w-12 h-12 bg-pal-green rounded-full flex items-center justify-center">
                            <i class="fas fa-handshake text-white text-xl"></i>
                        </div>
                    @endif
                    <div>
                        <h1 class="font-amiri text-3xl font-bold text-pal-black">سلف<span class="text-pal-red">ني</span>
                        </h1>

                        <p class="text-xs text-pal-green font-semibold" style="margin-top: 5px">منصة المقايضة</p>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8 space-x-reverse">
                    <a href="/"
                        class="text-pal-black hover:text-pal-green transition-colors font-semibold">الرئيسية</a>
                    <a href="/about" class="text-pal-black hover:text-pal-green transition-colors font-semibold">عن
                        المنصة</a>
                    {{-- <a href="#how" class="text-pal-black hover:text-pal-green transition-colors font-semibold">كيف
                        تعمل</a> --}}
                    <a href="{{ route('items.index') }}"
                        class="text-pal-black hover:text-pal-green transition-colors font-semibold">السلع</a>
                    @auth
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-pal-black hover:text-pal-green font-semibold">
                                <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full object-cover">
                                <span>{{ Str::limit(auth()->user()->name, 15) }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div
                                class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-pal-green/10 hidden group-hover:block">
                                <a href="{{ route('user.dashboard') }}"
                                    class="block px-4 py-2 hover:bg-pal-green-soft rounded-t-xl">
                                    <i class="fas fa-tachometer-alt ml-2"></i> لوحة التحكم
                                </a>
                                <a href="{{ route('user.profile.index') }}"
                                    class="block px-4 py-2 hover:bg-pal-green-soft">
                                    <i class="fas fa-user ml-2"></i> ملفي الشخصي
                                </a>
                                <a href="{{ route('user.items.index') }}" class="block px-4 py-2 hover:bg-pal-green-soft">
                                    <i class="fas fa-box ml-2"></i> سلعاتي
                                </a>
                                <a href="{{ route('user.offers.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fas fa-paper-plane ml-2"></i> عروضي
                                </a>
                                <a href="{{ route('user.offers.received') }}" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fas fa-inbox ml-2"></i> العروض المستلمة
                                </a>
                                <a href="{{ route('user.favorites.index') }}"
                                    class="block px-4 py-2 hover:bg-pal-green-soft">
                                    <i class="fas fa-heart ml-2"></i> المفضلة
                                </a>

                                <hr class="my-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-right px-4 py-2 hover:bg-red-50 text-red-600 rounded-b-xl">
                                        <i class="fas fa-sign-out-alt ml-2"></i> تسجيل خروج
                                    </button>
                                </form>
                            </div>

                        </div>
                        <!-- أيقونة الإشعارات في الهيدر -->
                        <div class="relative">
                            <a href="{{ route('user.notifications.index') }}" class="relative">
                                <i class="fas fa-bell text-gray-600 text-xl hover:text-pal-green transition"></i>
                                <span id="notifications-count"
                                    class="absolute -top-2 -right-3 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden">
                                    0
                                </span>
                            </a>
                        </div>

                        <script>
                            // تحديث عدد الإشعارات غير المقروءة
                            function updateNotificationsCount() {
                                fetch('{{ route('user.notifications.unread-count') }}')
                                    .then(response => response.json())
                                    .then(data => {
                                        const badge = document.getElementById('notifications-count');
                                        if (data.count > 0) {
                                            badge.textContent = data.count > 99 ? '99+' : data.count;
                                            badge.classList.remove('hidden');
                                        } else {
                                            badge.classList.add('hidden');
                                        }
                                    });
                            }

                            updateNotificationsCount();
                            setInterval(updateNotificationsCount, 30000); // تحديث كل 30 ثانية
                        </script>
                        <!-- في القائمة المنسدلة للمستخدم -->
                        <a href="{{ route('user.chat.index') }}"
                            class="flex items-center hover:bg-gray-50 transition">
                            <i class="fas fa-comments text-gray-500 w-5"></i>
                            {{-- <span>المحادثات</span> --}}
                            <span id="chat-unread-badge"
                                class="hidden bg-red-500 text-white text-xs rounded-full px-2 py-0.5">0</span>
                        </a>

                        <script>
                            function updateUnreadCount() {
                                fetch('{{ route('user.chat.unread-count') }}')
                                    .then(res => res.json())
                                    .then(data => {
                                        const badge = document.getElementById('chat-unread-badge');
                                        if (data.count > 0) {
                                            badge.textContent = data.count > 99 ? '99+' : data.count;
                                            badge.classList.remove('hidden');
                                        } else {
                                            badge.classList.add('hidden');
                                        }
                                    });
                            }
                            updateUnreadCount();
                            setInterval(updateUnreadCount, 10000);
                        </script>
                        <a href="{{ route('user.items.test') }}"
                            class="bg-pal-green hover:bg-pal-green-light text-white px-6 py-2.5 rounded-full font-semibold transition-all transform hover:scale-105">
                            <i class="fas fa-plus ml-2"></i> أضف عرضك
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-pal-black hover:text-pal-green font-semibold">تسجيل
                            الدخول</a>
                        <a href="{{ route('register') }}"
                            class="bg-pal-green hover:bg-pal-green-light text-white px-6 py-2.5 rounded-full font-semibold transition-all transform hover:scale-105">
                            <i class="fas fa-user-plus ml-2"></i> انضم الآن
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button onclick="toggleMenu()" class="text-pal-black hover:text-pal-green">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-pal-cream border-t border-pal-green/10">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="#home"
                    class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">الرئيسية</a>
                <a href="#about" class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">عن
                    المنصة</a>
                <a href="#how" class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">كيف
                    تعمل</a>
                <a href="{{ route('user.items.index') }}"
                    class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">السلع</a>
                @auth
                    <hr>
                    <a href="{{ route('user.notifications.index') }}"
                        class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">
                        <i class="fas fa-bell ml-2"></i> الإشعارات
                    </a>
                    <a href="{{ route('user.dashboard') }}"
                        class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">
                        <i class="fas fa-tachometer-alt ml-2"></i> لوحة التحكم
                    </a>
                    <a href="{{ route('user.profile.index') }}"
                        class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">
                        <i class="fas fa-user ml-2"></i> ملفي الشخصي
                    </a>
                    <a href="{{ route('user.items.index') }}"
                        class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">
                        <i class="fas fa-box ml-2"></i> سلعاتي
                    </a>
                    <a href="{{ route('user.offers.index') }}" class="block px-3 py-2 text-pal-black hover:bg-gray-100">
                        <i class="fas fa-paper-plane ml-2"></i> عروضي
                    </a>
                    <a href="{{ route('user.offers.received') }}"
                        class="block px-3 py-2 text-pal-black hover:bg-gray-100">
                        <i class="fas fa-inbox ml-2"></i> العروض المستلمة
                    </a>
                    <a href="{{ route('user.favorites.index') }}"
                        class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">
                        <i class="fas fa-heart ml-2"></i> المفضلة
                    </a>
                    <!-- في القائمة المنسدلة للمستخدم -->
                    <a href="{{ route('user.chat.index') }}"
                        class="flex items-center gap-3 px-4 py-2 hover:bg-gray-50 transition">
                        <i class="fas fa-comments text-gray-500 w-5"></i>
                        <span>المحادثات</span>
                        <span id="chat-unread-badge"
                            class="hidden bg-red-500 text-white text-xs rounded-full px-2 py-0.5">0</span>
                    </a>

                    <script>
                        function updateUnreadCount() {
                            fetch('{{ route('user.chat.unread-count') }}')
                                .then(res => res.json())
                                .then(data => {
                                    const badge = document.getElementById('chat-unread-badge');
                                    if (data.count > 0) {
                                        badge.textContent = data.count > 99 ? '99+' : data.count;
                                        badge.classList.remove('hidden');
                                    } else {
                                        badge.classList.add('hidden');
                                    }
                                });
                        }
                        updateUnreadCount();
                        setInterval(updateUnreadCount, 10000);
                    </script>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit"
                            class="w-full text-right px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg">
                            <i class="fas fa-sign-out-alt ml-2"></i> تسجيل خروج
                        </button>
                    </form>
                @else
                    <hr>
                    <a href="{{ route('login') }}"
                        class="block px-3 py-2 text-pal-black hover:bg-pal-green-soft rounded-lg">تسجيل الدخول</a>
                    <a href="{{ route('register') }}"
                        class="block px-3 py-2 bg-pal-green text-white rounded-lg text-center">انضم الآن</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-pal-black text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="flex items-center justify-center gap-3 mb-4">
                    @if (isset($settings['app_logo']) && $settings['app_logo'])
                        <img src="{{ Storage::url($settings['app_logo']) }}"
                            class="w-12 h-12 rounded-full object-cover">
                    @else
                        <div class="w-12 h-12 bg-pal-green rounded-full flex items-center justify-center">
                            <i class="fas fa-handshake text-white text-xl"></i>
                        </div>
                    @endif
                                        <h2 class="font-amiri text-4xl font-bold">سلف<span class="text-pal-red">ني</span></h2>

                </div>
                <p class="text-gray-400 mb-6 text-lg">
                    {{ $settings['app_footer_text'] ?? 'منصة إنسانية لأهل غزة - معاً نتبادل ونتكافل' }}</p>

                <div class="flex justify-center gap-4 mb-8">
                    @if (isset($settings['facebook_url']) && $settings['facebook_url'] && $settings['facebook_url'] != '#')
                        <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="w-12 h-12 bg-white/10 hover:bg-pal-green rounded-full flex items-center justify-center transition-all transform hover:scale-110">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                    @else
                        <a href="#"
                            class="w-12 h-12 bg-white/10 hover:bg-pal-green rounded-full flex items-center justify-center transition-all transform hover:scale-110">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                    @endif

                    @if (isset($settings['twitter_url']) && $settings['twitter_url'] && $settings['twitter_url'] != '#')
                        <a href="{{ $settings['twitter_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="w-12 h-12 bg-white/10 hover:bg-pal-green rounded-full flex items-center justify-center transition-all transform hover:scale-110">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                    @else
                        <a href="#"
                            class="w-12 h-12 bg-white/10 hover:bg-pal-green rounded-full flex items-center justify-center transition-all transform hover:scale-110">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                    @endif

                    @if (isset($settings['instagram_url']) && $settings['instagram_url'] && $settings['instagram_url'] != '#')
                        <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="w-12 h-12 bg-white/10 hover:bg-pal-green rounded-full flex items-center justify-center transition-all transform hover:scale-110">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    @else
                        <a href="#"
                            class="w-12 h-12 bg-white/10 hover:bg-pal-green rounded-full flex items-center justify-center transition-all transform hover:scale-110">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    @endif

                    @if (isset($settings['whatsapp_url']) && $settings['whatsapp_url'] && $settings['whatsapp_url'] != '#')
                        <a href="{{ $settings['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="w-12 h-12 bg-white/10 hover:bg-pal-green rounded-full flex items-center justify-center transition-all transform hover:scale-110">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </a>
                    @else
                        <a href="#"
                            class="w-12 h-12 bg-white/10 hover:bg-pal-green rounded-full flex items-center justify-center transition-all transform hover:scale-110">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </a>
                    @endif
                </div>

                <div class="border-t border-white/10 pt-6">
                    <p class="text-gray-500">© {{ date('Y') }} {{ $settings['app_name'] ?? 'سلفني' }} - جميع
                        الحقوق محفوظة | صُنع بـ <i class="fas fa-heart text-pal-red"></i> لأهل غزة</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href !== '#home') {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                        document.getElementById('mobile-menu')?.classList.add('hidden');
                    }
                }
            });
        });

        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
