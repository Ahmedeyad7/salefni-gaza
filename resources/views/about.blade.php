{{-- resources/views/about.blade.php --}}
@extends('layouts.app')

@section('title', 'عن المنصة')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12" style="margin-top: 100px">
            <h1 class="font-amiri text-5xl font-bold text-pal-black mb-4">
                عن <span class="text-pal-red">المنصة</span>
            </h1>
            <div class="w-24 h-1 bg-pal-green mx-auto rounded-full"></div>
            <p class="text-gray-500 mt-4">تعرف على قصة سلفني وفريق العمل</p>
        </div>
        
        <!-- Project Story -->
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-12">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="p-8">
                    <h2 class="font-amiri text-3xl font-bold text-pal-black mb-4">
                        🇵🇸 قصة <span class="text-pal-red">سلفني</span>
                    </h2>
                    <div class="w-16 h-1 bg-pal-green mb-4"></div>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        <strong>سلفني</strong> هي منصة إلكترونية إنسانية أطلقت بهدف تمكين أهالي غزة من تجاوز أزمة السيولة النقدية 
                        الحادة التي يعاني منها القطاع. في ظل انقطاع الكهرباء، شح الإنترنت، وارتفاع الأسعار الجنوني، 
                        تقدم سلفني بديلاً ذكياً وآمناً للتبادل التجاري عبر نظام المقايضة.
                    </p>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        تسمح المنصة للمستخدمين بتبادل السلع والخدمات بدون الحاجة إلى النقود، باستخدام نظام نقاط داخلي 
                        يسهل عملية التبادل ويضمن العدالة بين الأطراف. نؤمن بأن التكافل الاجتماعي هو أقوى سلاح لمواجهة 
                        التحديات الاقتصادية.
                    </p>
                    <div class="bg-pal-green-soft rounded-xl p-4 mt-4">
                        <p class="text-pal-green font-semibold text-center">
                            <i class="fas fa-quote-right ml-2"></i>
                            معاً نتبادل ونتكافل - من أجل غزة
                        </p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-pal-green-soft to-pal-cream p-8 flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-8xl mb-4">🤝</div>
                        <div class="text-2xl font-bold text-pal-green mb-2">سلفني</div>
                        <p class="text-gray-600">منصة المقايضة الإنسانية</p>
                        <div class="flex justify-center gap-4 mt-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-pal-red">+16</div>
                                <div class="text-xs text-gray-500">جدول بيانات</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-pal-green">14</div>
                                <div class="text-xs text-gray-500">موديل</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-pal-red">8</div>
                                <div class="text-xs text-gray-500">أقسام رئيسية</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Features -->
        <div class="mb-12">
            <h2 class="font-amiri text-3xl font-bold text-center text-pal-black mb-8">
                ✨ مميزات <span class="text-pal-red">المنصة</span>
            </h2>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($project['features'] as $feature)
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                    <div class="w-12 h-12 bg-pal-green-soft rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-pal-green text-xl"></i>
                    </div>
                    <p class="text-gray-700 font-medium">{{ $feature }}</p>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Technologies -->
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-12">
            <div class="p-8">
                <h2 class="font-amiri text-3xl font-bold text-center text-pal-black mb-8">
                    🛠️ التقنيات <span class="text-pal-red">المستخدمة</span>
                </h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="text-4xl mb-3">⚙️</div>
                        <h3 class="font-bold text-lg mb-3">Backend</h3>
                        <div class="space-y-1">
                            @foreach($project['technologies']['backend'] as $tech)
                                <span class="inline-block bg-gray-100 px-3 py-1 rounded-full text-sm m-1">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl mb-3">🎨</div>
                        <h3 class="font-bold text-lg mb-3">Frontend</h3>
                        <div class="space-y-1">
                            @foreach($project['technologies']['frontend'] as $tech)
                                <span class="inline-block bg-gray-100 px-3 py-1 rounded-full text-sm m-1">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl mb-3">🔧</div>
                        <h3 class="font-bold text-lg mb-3">Tools</h3>
                        <div class="space-y-1">
                            @foreach($project['technologies']['tools'] as $tech)
                                <span class="inline-block bg-gray-100 px-3 py-1 rounded-full text-sm m-1">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Developer Section -->
        <div class="bg-gradient-to-r from-pal-green to-teal-600 rounded-3xl shadow-xl overflow-hidden mb-12">
            <div class="grid md:grid-cols-3 gap-8">
                <div class="md:col-span-1 bg-white/10 p-8 flex items-center justify-center">
                    <div class="text-center">
<div class="w-32 h-32 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg overflow-hidden">
                    @php
                        // مسار الصورة الشخصية
                        $avatarPath = public_path('storage/developer/avatar.png');
                        $avatarUrl = asset('storage/developer/avatar.png');
                    @endphp
                    
                    @if(file_exists($avatarPath))
                        <img src="{{ $avatarUrl }}" alt="{{ $developer['name'] }}" 
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-5xl">👨‍💻</span>
                    @endif
                </div>
                        <h3 class="text-2xl font-bold text-white">{{ $developer['name'] }}</h3>
                        <p class="text-green-100">{{ $developer['title'] }}</p>
                        <p class="text-green-100 text-sm mt-1">خبرة {{ $developer['experience'] }}</p>
                    </div>
                </div>
                <div class="md:col-span-2 p-8 text-white">
                    <h3 class="font-amiri text-2xl font-bold mb-4">👤 المطور والمصمم</h3>
                    <div class="w-16 h-1 bg-white/50 mb-4"></div>
                    <p class="leading-relaxed mb-4">
                        تم تطوير منصة <strong>سلفني</strong> بالكامل بواسطة <strong>{{ $developer['name'] }}</strong>، 
                        مطور ويب متخصص في تقنيات Laravel و React.js، بهدف خدمة المجتمع الفلسطيني وتقديم حلول تقنية 
                        مبتكرة تساهم في تجاوز التحديات الاقتصادية.
                    </p>
                    <div class="grid md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <p class="flex items-center gap-2">
                                <i class="fas fa-envelope w-5"></i>
                                <span dir="ltr">{{ $developer['email'] }}</span>
                            </p>
                            <p class="flex items-center gap-2 mt-2">
                                <i class="fab fa-github w-5"></i>
                                <a href="{{ $developer['github'] }}" target="_blank" class="hover:underline" dir="ltr">
                                    {{ $developer['github'] }}
                                </a>
                            </p>
                            <p class="flex items-center gap-2 mt-2">
                                <i class="fas fa-globe w-5"></i>
                                <a href="{{ $developer['portfolio'] }}" target="_blank" class="hover:underline" dir="ltr">
                                    {{ $developer['portfolio'] }}
                                </a>
                            </p>
                        </div>
                        <div>
                            <p class="flex items-center gap-2">
                                <i class="fas fa-clock w-5"></i>
                                <span>{{ $developer['availability'] }}</span>
                            </p>
                            <p class="flex items-center gap-2 mt-2">
                                <i class="fas fa-language w-5"></i>
                                <span>{{ $developer['languages'] }}</span>
                            </p>
                            <p class="flex items-center gap-2 mt-2">
                                <i class="fas fa-project-diagram w-5"></i>
                                <span>{{ $developer['projects_count'] }}+ مشروع منفذ</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Skills -->
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden mb-12">
            <div class="p-8">
                <h2 class="font-amiri text-3xl font-bold text-center text-pal-black mb-8">
                    💪 المهارات <span class="text-pal-red">التقنية</span>
                </h2>
                <div class="flex flex-wrap justify-center gap-3">
                    @foreach($developer['skills'] as $skill)
                        <span class="bg-pal-green-soft text-pal-green px-4 py-2 rounded-full text-sm font-semibold">
                            {{ $skill }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Contact CTA -->
        <div class="bg-pal-cream rounded-3xl p-8 text-center">
            <h3 class="font-amiri text-2xl font-bold text-pal-black mb-3">
                🤝 هل تريد التعاون أو لديك استفسار؟
            </h3>
            <p class="text-gray-600 mb-4">
                يمكنك التواصل معي عبر البريد الإلكتروني أو من خلال حساباتي على منصات العمل الحر
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="mailto:{{ $developer['email'] }}" class="bg-pal-green text-white px-6 py-2 rounded-full hover:bg-pal-green-light transition inline-flex items-center gap-2">
                    <i class="fas fa-envelope"></i> {{ $developer['email'] }}
                </a>
                <a href="{{ $developer['github'] }}" target="_blank" class="border-2 border-pal-green text-pal-green px-6 py-2 rounded-full hover:bg-pal-green hover:text-white transition inline-flex items-center gap-2">
                    <i class="fab fa-github"></i> GitHub
                </a>
                <a href="{{ $developer['portfolio'] }}" target="_blank" class="border-2 border-pal-red text-pal-red px-6 py-2 rounded-full hover:bg-pal-red hover:text-white transition inline-flex items-center gap-2">
                    <i class="fas fa-briefcase"></i> Portfolio
                </a>
            </div>
        </div>
    </div>
</div>
@endsection