{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'منصة المقايضة لأهل غزة')

@section('content')
    <!-- Hero Section -->
    <section id="home"
        class="relative min-h-screen flex items-center justify-center gradient-vintage pt-20 overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-20 left-10 opacity-10 floating">
            <svg width="150" height="150" viewBox="0 0 200 200" class="text-pal-green">
                <path d="M100 180 Q95 140 100 100 Q105 60 110 30" stroke="currentColor" stroke-width="3" fill="none" />
                <ellipse cx="85" cy="80" rx="20" ry="10" fill="currentColor"
                    transform="rotate(-30 85 80)" />
                <ellipse cx="115" cy="70" rx="20" ry="10" fill="currentColor"
                    transform="rotate(30 115 70)" />
                <ellipse cx="80" cy="120" rx="20" ry="10" fill="currentColor"
                    transform="rotate(-30 80 120)" />
                <ellipse cx="120" cy="110" rx="20" ry="10" fill="currentColor"
                    transform="rotate(30 120 110)" />
                <circle cx="95" cy="90" r="8" fill="#2d6a4f" />
                <circle cx="105" cy="130" r="8" fill="#2d6a4f" />
            </svg>
        </div>

        <div class="absolute bottom-20 right-10 opacity-10 floating-delayed">
            <svg width="150" height="150" viewBox="0 0 200 200" class="text-pal-green">
                <path d="M100 180 Q95 140 100 100 Q105 60 110 30" stroke="currentColor" stroke-width="3" fill="none" />
                <ellipse cx="85" cy="80" rx="20" ry="10" fill="currentColor"
                    transform="rotate(-30 85 80)" />
                <ellipse cx="115" cy="70" rx="20" ry="10" fill="currentColor"
                    transform="rotate(30 115 70)" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="text-center md:text-right order-2 md:order-1">
                    <div class="inline-block mb-4 px-6 py-2 bg-pal-green-soft rounded-full">
                        <span class="text-pal-green font-bold text-sm">🌿 معاً نبني الأمل</span>
                    </div>

                    <h1 class="font-amiri text-6xl md:text-7xl font-bold text-pal-black mb-6 text-shadow leading-tight">
                        سلف<span class="text-pal-red relative inline-block">
                            ني
                            <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 12" fill="none">
                                <path d="M2 10 Q50 2, 100 6 Q150 10, 198 2" stroke="#c1121f" stroke-width="3"
                                    stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="text-xl md:text-2xl text-gray-600 mb-8 font-light leading-relaxed">
                        منصة المقايضة الإنسانية لأهل غزة<br>
                        <span class="text-pal-green font-semibold">تبادل، ساعد، وكن سنداً لأخيك</span>
                    </p>

                    <!-- Search Box -->
                    <form action="{{ route('search') }}" method="GET" class="relative max-w-xl mx-auto md:mx-0 mb-8">
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="ابحث عن سلعة أو خدمة تحتاجها..."
                            class="w-full px-8 py-4 pr-12 rounded-full border-2 border-pal-green/20 bg-white/80 backdrop-blur focus:border-pal-green focus:outline-none focus:ring-4 focus:ring-pal-green/10 text-lg shadow-lg">
                        <button type="submit"
                            class="absolute left-2 top-2 bottom-2 bg-pal-red hover:bg-red-700 text-white px-6 rounded-full transition-all transform hover:scale-105 flex items-center gap-2">
                            <i class="fas fa-search"></i>
                            <span class="hidden sm:inline">ابحث</span>
                        </button>
                    </form>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4 max-w-lg">
                        <div class="bg-white/60 backdrop-blur rounded-2xl p-4 text-center shadow-md">
                            <div class="text-2xl font-bold text-pal-green">{{ number_format($stats['total_items'] ?? 0) }}
                            </div>
                            <div class="text-sm text-gray-600">عرض متبادل</div>
                        </div>
                        <div class="bg-white/60 backdrop-blur rounded-2xl p-4 text-center shadow-md">
                            <div class="text-2xl font-bold text-pal-red">{{ number_format($stats['total_users'] ?? 0) }}
                            </div>
                            <div class="text-sm text-gray-600">مستفيد</div>
                        </div>
                        <div class="bg-white/60 backdrop-blur rounded-2xl p-4 text-center shadow-md">
                            <div class="text-2xl font-bold text-pal-black">{{ number_format($stats['total_barters'] ?? 0) }}
                            </div>
                            <div class="text-sm text-gray-600">مقايضة ناجحة</div>
                        </div>
                    </div>
                </div>

                <!-- Illustration -->
                <div class="order-1 md:order-2 flex justify-center items-center">
                    <div class="relative w-full max-w-lg">
                        <svg viewBox="0 0 500 500" class="w-full h-auto floating">
                            <circle cx="250" cy="250" r="200" fill="#e8f5ee" opacity="0.5" />
                            <circle cx="250" cy="250" r="180" fill="#fde8ea" opacity="0.3" />

                            <g transform="translate(150, 100) rotate(-15)">
                                <path d="M80 200 Q70 150 80 100 Q90 50 100 20" stroke="#1a7a4a" stroke-width="4"
                                    fill="none" stroke-linecap="round" />
                                <ellipse cx="65" cy="160" rx="25" ry="12" fill="#1a7a4a"
                                    transform="rotate(-40 65 160)" />
                                <ellipse cx="95" cy="140" rx="25" ry="12" fill="#2d9a5f"
                                    transform="rotate(30 95 140)" />
                                <ellipse cx="60" cy="120" rx="25" ry="12" fill="#1a7a4a"
                                    transform="rotate(-40 60 120)" />
                                <ellipse cx="100" cy="100" rx="25" ry="12" fill="#2d9a5f"
                                    transform="rotate(30 100 100)" />
                                <ellipse cx="70" cy="70" rx="25" ry="12" fill="#1a7a4a"
                                    transform="rotate(-40 70 70)" />
                                <ellipse cx="90" cy="50" rx="25" ry="12" fill="#2d9a5f"
                                    transform="rotate(30 90 50)" />
                                <ellipse cx="75" cy="140" rx="10" ry="14" fill="#2d6a4f" />
                                <ellipse cx="85" cy="90" rx="10" ry="14" fill="#2d6a4f" />
                                <ellipse cx="80" cy="40" rx="10" ry="14" fill="#2d6a4f" />
                            </g>

                            <g transform="translate(200, 180)">
                                <path
                                    d="M40 80 Q30 60 50 50 Q70 40 90 50 Q110 60 110 80 Q110 100 90 110 Q70 120 50 110 Q30 100 40 80"
                                    fill="#f5d5c0" stroke="#1d1d1d" stroke-width="2" stroke-linejoin="round" />
                                <path d="M50 50 Q55 35 70 40" fill="none" stroke="#1d1d1d" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M70 42 Q75 30 85 38" fill="none" stroke="#1d1d1d" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M85 40 Q95 32 100 45" fill="none" stroke="#1d1d1d" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M95 50 Q108 48 108 62" fill="none" stroke="#1d1d1d" stroke-width="2"
                                    stroke-linecap="round" />
                            </g>

                            <g transform="translate(180, 280)">
                                <path
                                    d="M50 70 Q40 50 60 40 Q80 30 100 40 Q120 50 120 70 Q120 90 100 100 Q80 110 60 100 Q40 90 50 70"
                                    fill="#f5d5c0" stroke="#1d1d1d" stroke-width="2" stroke-linejoin="round" />
                                <path d="M60 40 Q65 25 80 30" fill="none" stroke="#1d1d1d" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M80 32 Q85 20 95 28" fill="none" stroke="#1d1d1d" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M95 30 Q105 22 110 35" fill="none" stroke="#1d1d1d" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M105 40 Q118 38 118 52" fill="none" stroke="#1d1d1d" stroke-width="2"
                                    stroke-linecap="round" />
                            </g>

                            <g transform="translate(240, 240)">
                                <path d="M0 -30 Q15 -15 0 0 Q-15 15 0 30" fill="none" stroke="#c1121f"
                                    stroke-width="3" stroke-linecap="round" />
                                <polygon points="0,-35 -5,-25 5,-25" fill="#c1121f" />
                            </g>
                        </svg>

                        <div
                            class="absolute -bottom-4 -right-4 bg-pal-green text-white rounded-2xl p-4 shadow-xl floating-delayed">
                            <div class="text-center">
                                <i class="fas fa-heart text-2xl mb-1"></i>
                                <div class="text-sm font-bold">صُنع بحب</div>
                                <div class="text-xs opacity-90">لأهل غزة</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <i class="fas fa-chevron-down text-pal-green text-2xl"></i>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-amiri text-5xl font-bold text-pal-black mb-4">
                    عن <span class="text-pal-green">سلفني</span>
                </h2>
                <div class="w-24 h-1 bg-pal-red mx-auto rounded-full"></div>
            </div>

            <div class="max-w-4xl mx-auto text-center">
                <p class="text-xl text-gray-600 leading-relaxed mb-6">
                    سلفني هي منصة إلكترونية تهدف إلى تمكين أهالي غزة من تبادل السلع والخدمات بدون استخدام النقود،
                    من خلال نظام المقايضة الذكي. نؤمن بأن التكافل الاجتماعي هو أقوى سلاح لمواجهة التحديات الاقتصادية.
                </p>
                <div class="flex flex-wrap justify-center gap-4 mt-8">
                    <div class="flex items-center gap-2 bg-pal-green-soft rounded-full px-4 py-2">
                        <i class="fas fa-check-circle text-pal-green"></i>
                        <span>آمن وموثوق</span>
                    </div>
                    <div class="flex items-center gap-2 bg-pal-red-soft rounded-full px-4 py-2">
                        <i class="fas fa-hand-holding-heart text-pal-red"></i>
                        <span>تكافل اجتماعي</span>
                    </div>
                    <div class="flex items-center gap-2 bg-gray-100 rounded-full px-4 py-2">
                        <i class="fas fa-chart-line text-pal-black"></i>
                        <span>دعم الاقتصاد المحلي</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how" class="py-20 bg-pal-green-soft/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-amiri text-5xl font-bold text-pal-black mb-4">
                    كيف يعمل <span class="text-pal-red">سلفني</span>؟
                </h2>
                <div class="w-24 h-1 bg-pal-green mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="relative group">
                    <div
                        class="bg-pal-cream rounded-3xl p-8 text-center transition-all duration-300 transform group-hover:-translate-y-2 group-hover:shadow-2xl hand-drawn-border border-2 border-pal-green/20">
                        <div
                            class="w-20 h-20 bg-pal-green rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl font-bold shadow-lg">
                            1
                        </div>
                        <div class="text-5xl mb-4">📸</div>
                        <h3 class="font-bold text-2xl text-pal-black mb-3">أضف عرضك</h3>
                        <p class="text-gray-600 leading-relaxed">صور السلعة أو الخدمة التي تريد مقايضتها وأضفها للمنصة
                            بسهولة</p>
                    </div>
                </div>

                <div class="relative group">
                    <div
                        class="bg-pal-cream rounded-3xl p-8 text-center transition-all duration-300 transform group-hover:-translate-y-2 group-hover:shadow-2xl hand-drawn-border border-2 border-pal-red/20">
                        <div
                            class="w-20 h-20 bg-pal-red rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl font-bold shadow-lg">
                            2
                        </div>
                        <div class="text-5xl mb-4">🔍</div>
                        <h3 class="font-bold text-2xl text-pal-black mb-3">ابحث واطلب</h3>
                        <p class="text-gray-600 leading-relaxed">تصفح العروض المتاحة واطلب المقايضة بما يناسب احتياجاتك</p>
                    </div>
                </div>

                <div class="relative group">
                    <div
                        class="bg-pal-cream rounded-3xl p-8 text-center transition-all duration-300 transform group-hover:-translate-y-2 group-hover:shadow-2xl hand-drawn-border border-2 border-pal-black/20">
                        <div
                            class="w-20 h-20 bg-pal-black rounded-full flex items-center justify-center mx-auto mb-6 text-white text-3xl font-bold shadow-lg">
                            3
                        </div>
                        <div class="text-5xl mb-4">🤝</div>
                        <h3 class="font-bold text-2xl text-pal-black mb-3">تبادل وتواصل</h3>
                        <p class="text-gray-600 leading-relaxed">اتفق مع الطرف الآخر على تفاصيل التبادل والتسليم بسهولة</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-amiri text-5xl font-bold text-pal-black mb-4">
                    تصفح <span class="text-pal-green">التصنيفات</span>
                </h2>
                <div class="w-24 h-1 bg-pal-red mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($categories as $category)
                    <a href="{{ route('category.show', $category->slug) }}"
                        class="bg-white rounded-3xl p-6 text-center cursor-pointer transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 group border-2 border-pal-green/10">
                        <div
                            class="w-16 h-16 bg-pal-green-soft rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                            @php
                                // تحديد الأيقونة المناسبة حسب اسم التصنيف
                                $iconMap = [
                                    'مواد غذائية' => 'fas fa-utensils',
                                    'ملابس' => 'fas fa-tshirt',
                                    'أحذية' => 'fas fa-shoe-prints',
                                    'أدوات منزلية' => 'fas fa-home',
                                    'أجهزة' => 'fas fa-mobile-alt',
                                    'خدمات' => 'fas fa-tools',
                                    'مهارات' => 'fas fa-chalkboard-user',
                                    'تعليم' => 'fas fa-graduation-cap',
                                    'كتب' => 'fas fa-book',
                                    'ألعاب' => 'fas fa-gamepad',
                                    'طبية' => 'fas fa-notes-medical',
                                    'بناء' => 'fas fa-hard-hat',
                                    'زراعية' => 'fas fa-seedling',
                                    'مواصلات' => 'fas fa-car',
                                    'حيوانات' => 'fas fa-paw',
                                ];

                                $categoryIcon = $category->icon ?? '';

                                // إذا كانت الأيقونة موجودة في الـ iconMap حسب الاسم
                                if (isset($iconMap[$category->name])) {
                                    $icon = $iconMap[$category->name];
                                }
                                // إذا كانت الأيقونة مخزنة كـ "fas fa-folder" أو قيمة صحيحة
                                elseif (
                                    ($categoryIcon && str_starts_with($categoryIcon, 'fas ')) ||
                                    str_starts_with($categoryIcon, 'far ')
                                ) {
                                    $icon = $categoryIcon;
                                }
                                // أيقونات افتراضية حسب الاسم (بدائل)
                                elseif (str_contains($category->name, 'غذاء')) {
                                    $icon = 'fas fa-apple-alt';
                                } elseif (str_contains($category->name, 'ملابس')) {
                                    $icon = 'fas fa-tshirt';
                                } elseif (str_contains($category->name, 'منزل')) {
                                    $icon = 'fas fa-couch';
                                } elseif (str_contains($category->name, 'خدمة')) {
                                    $icon = 'fas fa-hand-sparkles';
                                } elseif (str_contains($category->name, 'طبية')) {
                                    $icon = 'fas fa-stethoscope';
                                } else {
                                    $icon = 'fas fa-folder';
                                }
                            @endphp
                            <i class="{{ $icon }} text-3xl text-pal-green"></i>
                        </div>
                        <h3 class="font-bold text-lg text-pal-black">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $category->items_count ?? 0 }} سلعة</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

<!-- Latest Items (السلع المتاحة) -->
    <section id="offers" class="py-20 bg-pal-green-soft/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-amiri text-5xl font-bold text-pal-black mb-4">
                    أحدث <span class="text-pal-red">السلع</span>
                </h2>
                <div class="w-24 h-1 bg-pal-green mx-auto rounded-full"></div>
                <p class="text-gray-500 mt-4">أحدث السلع المتاحة للمقايضة</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($latestItems as $item)
                    <div
                        class="group bg-pal-cream rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <!-- صورة السلعة -->
                        <div
                            class="h-48 bg-gradient-to-br from-pal-green-soft to-pal-green/20 flex items-center justify-center relative">
                            @if($item->first_image)
                                <img src="{{ Storage::url($item->first_image) }}" alt="{{ $item->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-box-open text-6xl text-pal-green"></i>
                            @endif

                            <!-- حالة السلعة -->
                            <div class="absolute top-3 left-3">
                                @if($item->status == 'available')
                                    <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                                        <i class="fas fa-check ml-1"></i> متاحة
                                    </span>
                                @else
                                    <span class="bg-gray-500 text-white text-xs px-2 py-1 rounded-full">
                                        <i class="fas fa-clock ml-1"></i> غير متاحة
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-6">
                            <!-- اسم السلعة -->
                            <div class="mb-4">
                                <div class="text-sm text-gray-500 mb-1">
                                    <i class="fas fa-tag text-pal-green ml-1"></i> السلعة:
                                </div>
                                <h3 class="font-bold text-xl text-pal-black mb-1 group-hover:text-pal-green transition">
                                    {{ $item->name }}
                                </h3>
                                <div class="flex items-center gap-2 text-gray-600 text-sm">
                                    <i class="fas fa-map-marker-alt text-pal-red"></i>
                                    <span>{{ $item->seller->location_area ?? 'غزة' }}</span>
                                </div>
                            </div>

                            <!-- وصف السلعة -->
                            <div class="bg-pal-green-soft rounded-xl p-3 mb-4">
                                <div class="text-sm text-pal-green mb-1">
                                    <i class="fas fa-align-left ml-1"></i> الوصف:
                                </div>
                                <p class="text-pal-black text-sm font-medium line-clamp-2">
                                    {{ Str::limit($item->description, 80) }}
                                </p>
                            </div>

                            <!-- معلومات البائع -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $item->seller->avatar_url ?? asset('images/default-avatar.png') }}"
                                        class="w-8 h-8 rounded-full object-cover">
                                    <span class="text-sm text-gray-600">{{ $item->seller->name ?? 'مستخدم' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    {{-- <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star text-sm"></i>
                                        <span class="text-xs text-gray-600 mr-1">{{ number_format($item->seller->rating_avg, 1) }}</span>
                                    </div> --}}
                                    <a href="{{ route('user.items.show', $item) }}"
                                        class="text-pal-green hover:underline text-sm">
                                        عرض التفاصيل <i class="fas fa-arrow-left mr-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <div class="text-6xl mb-4">📦</div>
                        <h3 class="text-2xl font-bold text-pal-black mb-2">لا توجد سلع حالياً</h3>
                        <p class="text-gray-500 mb-6">كن أول من يضيف سلعة للمقايضة</p>
                        @auth
                            <a href="{{ route('user.items.test') }}"
                                class="inline-block bg-pal-green text-white px-6 py-2 rounded-full hover:bg-pal-green-light transition">
                                <i class="fas fa-plus ml-2"></i> أضف سلعة
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                                class="inline-block bg-pal-green text-white px-6 py-2 rounded-full hover:bg-pal-green-light transition">
                                <i class="fas fa-user-plus ml-2"></i> انضم الآن وأضف سلعتك
                            </a>
                        @endauth
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('items.index') }}"
                    class="bg-pal-green hover:bg-pal-green-light text-white px-8 py-3 rounded-full font-bold text-lg transition-all transform hover:scale-105 inline-flex items-center gap-2">
                    عرض جميع السلع
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </section>
    <!-- Call to Action -->
    @guest
        <section class="py-20 bg-gradient-to-r from-pal-green to-pal-green-light text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="font-amiri text-4xl md:text-5xl font-bold mb-4">انضم إلى مجتمع سلفني</h2>
                <p class="text-xl mb-8 opacity-90">كن جزءاً من شبكة المقايضة في غزة وساعد في بناء مجتمع متكافل</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('register') }}"
                        class="bg-white text-pal-green px-8 py-3 rounded-full font-bold text-lg hover:bg-gray-100 transition transform hover:scale-105">
                        <i class="fas fa-user-plus ml-2"></i> إنشاء حساب جديد
                    </a>
                    <a href="#offers"
                        class="border-2 border-white text-white px-8 py-3 rounded-full font-bold text-lg hover:bg-white/10 transition">
                        <i class="fas fa-search ml-2"></i> تصفح العروض
                    </a>
                </div>
            </div>
        </section>
    @endguest
@endsection

@push('scripts')
    <script>
        // Add any additional JavaScript here
    </script>
@endpush
