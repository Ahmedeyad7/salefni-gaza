{{-- resources/views/admin/layouts/app.blade.php --}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>سلفني - @yield('title', 'لوحة التحكم')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap');

        * {
            font-family: 'Tajawal', sans-serif;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Sidebar Transitions */
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }

        /* Mobile Sidebar */
        .sidebar-mobile {
            transform: translateX(100%);
        }

        .sidebar-mobile.open {
            transform: translateX(0);
        }

        /* Desktop Sidebar */
        @media (min-width: 1024px) {
            .sidebar-desktop {
                transform: translateX(0) !important;
            }
        }

        /* Sidebar Links */
        .sidebar-link {
            transition: all 0.2s ease;
            border-radius: 12px;
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .sidebar-link.active svg {
            color: white;
            stroke: white;
        }

        .sidebar-link:hover:not(.active) {
            background: #f3f4f6;
            transform: translateX(-4px);
        }

        /* Badge Animation */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .badge-pulse {
            animation: pulse 2s infinite;
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            transition: all 0.2s ease;
        }

        .mobile-menu-btn.active {
            background-color: #059669;
        }

        .mobile-menu-btn.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .mobile-menu-btn.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-btn.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-100 overflow-hidden">
    <div class="flex h-screen overflow-hidden">
        <!-- Overlay for mobile -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden transition-opacity duration-300"></div>

        <!-- Sidebar -->
        <aside id="sidebar"
            class="sidebar-mobile fixed top-0 right-0 h-full w-80 bg-white shadow-2xl z-40 flex flex-col overflow-y-auto lg:translate-x-0 lg:relative lg:shadow-xl transition-all duration-300 sidebar-desktop">
            
            <!-- Sidebar Header -->
            <div class="p-6 border-b bg-gradient-to-r from-green-600 to-teal-600">
                <div class="flex items-center gap-3">
                    <div class="text-4xl bg-white bg-opacity-20 rounded-full w-12 h-12 flex items-center justify-center">
                        🤝
                    </div>
                    <div class="text-white">
                        <h1 class="text-xl font-bold">سلفني</h1>
                        <p class="text-xs text-green-100 opacity-90">لوحة التحكم</p>
                    </div>
                </div>
                <div class="mt-3 text-xs text-green-100">
                    <span>مرحباً 👋</span>
                    <span class="font-semibold">{{ auth()->user()->name }}</span>
                </div>
            </div>

            <!-- Close button for mobile -->
            <button id="close-sidebar" class="absolute top-4 left-4 text-gray-500 hover:text-gray-700 lg:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">الرئيسية</span>
                </a>

                <!-- Users -->
                <a href="{{ route('admin.users.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.users*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">المستخدمين</span>
                </a>

                <!-- Verification -->
                <a href="{{ route('admin.verifications.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.verifications*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">توثيق الهوية</span>
                    @php $pendingCount = \App\Models\UserVerification::where('verification_status', 'pending')->count(); @endphp
                    @if ($pendingCount > 0)
                        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full mr-auto">{{ $pendingCount }}</span>
                    @endif
                </a>

                <!-- Categories -->
                <a href="{{ route('admin.categories.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.categories*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <span class="text-sm font-medium">التصنيفات</span>
                </a>

                <!-- Items -->
                <a href="{{ route('admin.items.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.items*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span class="text-sm font-medium">السلع</span>
                </a>

                <!-- Favorites -->
                <a href="{{ route('admin.favorites.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.favorites*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">المفضلة</span>
                </a>

                <!-- Offers -->
                <a href="{{ route('admin.offers.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.offers*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    <span class="text-sm font-medium">العروض</span>
                </a>

                <!-- Ratings -->
                <a href="{{ route('admin.ratings.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.ratings*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">التقييمات</span>
                </a>

                <!-- Reports -->
                <a href="{{ route('admin.reports.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.reports*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">البلاغات</span>
                    @php $pendingReportsCount = \App\Models\Report::where('status', 'pending')->count(); @endphp
                    @if ($pendingReportsCount > 0)
                        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full mr-auto badge-pulse">{{ $pendingReportsCount }}</span>
                    @endif
                </a>

                <!-- Disputes -->
                <a href="{{ route('admin.disputes.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.disputes*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">النزاعات</span>
                </a>

                <!-- Transactions -->
                <a href="{{ route('admin.transactions.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.transactions*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    <span class="text-sm font-medium">المعاملات</span>
                </a>

                <!-- Chat -->
                <a href="{{ route('admin.chat.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.chat*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">المحادثات</span>
                    <span id="unread-badge" class="hidden bg-red-500 text-white text-xs px-2 py-0.5 rounded-full mr-auto">0</span>
                </a>

                <!-- Notifications -->
                <a href="{{ route('admin.notifications.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.notifications*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                        </path>
                    </svg>
                    <span class="text-sm font-medium">الإشعارات</span>
                    @php $unreadCount = \App\Models\Notification::where('is_read', false)->count(); @endphp
                    @if ($unreadCount > 0)
                        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full mr-auto badge-pulse">{{ $unreadCount }}</span>
                    @endif
                </a>

                <!-- Settings -->
                <a href="{{ route('admin.settings.index') }}"
                    class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.settings*') ? 'active' : 'text-gray-700' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">الإعدادات</span>
                </a>
            </nav>

            <!-- User Info Footer -->
            <div class="p-4 border-t bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center text-white font-bold">
                                                        <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="w-full h-full rounded-full object-cover">
                        </div>
                        <div>
                            <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email ?? 'admin@salefni.com' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 transition p-2 rounded-lg hover:bg-red-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto w-full lg:mr-0">
            <!-- Top Navbar (Mobile) -->
            <div class="sticky top-0 z-20 bg-white shadow-sm lg:shadow-none">
                <div class="px-4 py-3 flex items-center justify-between lg:justify-end">
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="mobile-menu-btn w-10 h-10 rounded-lg flex flex-col items-center justify-center gap-1.5 lg:hidden hover:bg-gray-100 transition">
                        <span class="w-5 h-0.5 bg-gray-600 rounded-full transition-all duration-300"></span>
                        <span class="w-5 h-0.5 bg-gray-600 rounded-full transition-all duration-300"></span>
                        <span class="w-5 h-0.5 bg-gray-600 rounded-full transition-all duration-300"></span>
                    </button>

                    <!-- Page Title -->
                    <h1 class="text-lg font-bold text-gray-800 lg:hidden">
                        @yield('title', 'لوحة التحكم')
                    </h1>

                    <!-- Desktop User Info -->
                    <div class="hidden lg:flex items-center gap-4">
                        <div class="text-left">
                            <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">مدير النظام</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-teal-500 rounded-full flex items-center justify-center text-white font-bold shadow-md">
                            {{-- {{ substr(auth()->user()->name, 0, 1) }} --}}
                            <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="w-full h-full rounded-full object-cover">
                        </div>
                    </div>

                    <!-- Mobile Icons -->
                    <div class="flex items-center gap-2 lg:hidden">
                        <a href="{{ route('admin.settings.index') }}" class="p-2 rounded-lg hover:bg-gray-100">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                </path>
                            </svg>
                        </a>
                        <a href="{{ route('admin.notifications.index') }}" class="relative p-2 rounded-lg hover:bg-gray-100">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>
                            @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <div class="p-4 md:p-6 lg:p-8">
                <!-- Alerts -->
                @if (session('success'))
                    <div class="bg-green-50 border-r-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm flex items-center gap-3">
                        <span class="text-xl">✅</span>
                        <span class="flex-1">{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">✕</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-50 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-sm flex items-center gap-3">
                        <span class="text-xl">❌</span>
                        <span class="flex-1">{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">✕</button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const closeSidebarBtn = document.getElementById('close-sidebar');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('open');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            mobileMenuBtn?.classList.add('active');
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
            mobileMenuBtn?.classList.remove('active');
        }

        mobileMenuBtn?.addEventListener('click', openSidebar);
        closeSidebarBtn?.addEventListener('click', closeSidebar);
        overlay?.addEventListener('click', closeSidebar);

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar?.classList.contains('open')) {
                closeSidebar();
            }
        });

        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (window.innerWidth >= 1024) {
                    closeSidebar();
                    sidebar.classList.remove('open');
                    overlay.classList.add('hidden');
                }
            }, 250);
        });
    </script>

    <!-- Update unread count -->
    <script>
        function updateUnreadCount() {
            fetch('{{ route('admin.chat.unread-count') }}')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('unread-badge');
                    if (badge && data.count > 0) {
                        badge.textContent = data.count;
                        badge.classList.remove('hidden');
                    } else if (badge) {
                        badge.classList.add('hidden');
                    }
                })
                .catch(err => console.error('Error fetching unread count:', err));
        }

        updateUnreadCount();
        setInterval(updateUnreadCount, 10000);
    </script>

    @stack('scripts')
</body>

</html>