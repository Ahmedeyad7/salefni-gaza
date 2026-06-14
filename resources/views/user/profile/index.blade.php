{{-- resources/views/user/profile/index.blade.php --}}
@extends('layouts.app')

@section('title', 'الملف الشخصي')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" style=" margin-bottom: 80px;">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-lg overflow-hidden">
        <div class="px-8 py-8 text-white"  style="margin-top: 120px;">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <!-- Avatar -->
                <div class="relative">
                    <img src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name }}"
                         class="w-28 h-28 rounded-full border-4 border-white shadow-lg object-cover">
                    <a href="{{ route('user.profile.edit') }}" 
                       class="absolute bottom-0 right-0 bg-white rounded-full p-1 shadow-md">
                        <span class="text-gray-600 text-sm">✏️</span>
                    </a>
                </div>
                
                <!-- Info -->
                <div class="flex-1 text-center md:text-right">
                    <h1 class="text-2xl md:text-3xl font-bold">{{ $user->name }}</h1>
                    <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-2">
                        <span class="flex items-center gap-1">
                            <span>📍</span> {{ $user->location_full }}
                        </span>
                        <span class="flex items-center gap-1">
                            <span>📞</span> {{ $user->phone }}
                        </span>
                        @if($user->email)
                        <span class="flex items-center gap-1">
                            <span>📧</span> {{ $user->email }}
                        </span>
                        @endif
                        <span class="flex items-center gap-1">
                            <span>📅</span> انضم منذ {{ $user->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-3">
                        @if($user->verification && $user->verification->verification_status == 'verified')
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm flex items-center gap-1">
                            <span>✅</span> موثق
                        </span>
                        @endif
                        @if($user->is_admin)
                        <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-sm flex items-center gap-1">
                            <span>👑</span> مدير
                        </span>
                        @endif
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="flex gap-2">
                    <a href="{{ route('user.profile.edit') }}" 
                       class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                        ✏️ تعديل الملف
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['items_count']) }}</div>
            <div class="text-sm text-gray-500">السلع المنشورة</div>
            @if($stats['active_items'] > 0)
            <div class="text-xs text-green-600">{{ $stats['active_items'] }} متاحة</div>
            @endif
        </div>
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['offers_made']) }}</div>
            <div class="text-sm text-gray-500">العروض المقدمة</div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['offers_received']) }}</div>
            <div class="text-sm text-gray-500">العروض المستلمة</div>
        </div>
        {{-- <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-orange-600">{{ number_format($stats['total_points']) }}</div>
            <div class="text-sm text-gray-500">رصيد النقاط</div>
        </div> --}}
    </div>
    
    <!-- Rating Section -->
    {{-- <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">⭐ التقييم</h2>
            <a href="{{ route('user.ratings.index') }}" class="text-blue-600 text-sm hover:underline">عرض جميع التقييمات →</a>
        </div>
        <div class="flex items-center gap-6">
            <div class="text-center">
                <div class="text-4xl font-bold text-yellow-500">{{ number_format($stats['rating'], 1) }}</div>
                <div class="flex text-yellow-500 text-lg">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= round($stats['rating']))
                            ★
                        @else
                            ☆
                        @endif
                    @endfor
                </div>
                <div class="text-sm text-gray-500">من {{ number_format($stats['total_ratings']) }} تقييم</div>
            </div>
            <div class="flex-1">
                <div class="mb-2">
                    <div class="flex justify-between text-sm">
                        <span>مقايضات ناجحة</span>
                        <span class="text-green-600">{{ number_format($stats['successful_barters']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $max = max($stats['successful_barters'], 1); $percent = min(100, ($stats['successful_barters'] / $max) * 100); @endphp
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    
    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Items -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center">
                <h2 class="font-bold text-lg">📦 أحدث سلعك</h2>
                <a href="{{ route('user.items.index') }}" class="text-blue-600 text-sm hover:underline">عرض الكل →</a>
            </div>
            <div class="divide-y">
                @forelse($recentItems as $item)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div>
                        <p class="font-medium">{{ $item->name }}</p>
                        <p class="text-sm text-gray-500">{{ number_format($item->requested_points) }} نقطة</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm {{ $item->status == 'available' ? 'text-green-600' : 'text-gray-500' }}">
                            {{ $item->status == 'available' ? 'متاحة' : 'مقايضة' }}
                        </span>
                        <a href="{{ route('user.items.show', $item) }}" class="text-blue-600 hover:underline text-sm">عرض</a>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    لم تقم بإضافة أي سلع بعد
                    <a href="{{ route('user.items.test') }}" class="block text-green-600 hover:underline mt-2">+ أضف سلعة</a>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Recent Offers -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center">
                <h2 class="font-bold text-lg">🔄 أحدث عروضك</h2>
                <a href="{{ route('user.offers.index') }}" class="text-blue-600 text-sm hover:underline">عرض الكل →</a>
            </div>
            <div class="divide-y">
                @forelse($recentOffers as $offer)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div>
                        <p class="font-medium">عرض على: {{ $offer->item->name }}</p>
                        <p class="text-sm text-gray-500">{{ Str::limit($offer->offered_items_details, 50) }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs px-2 py-1 rounded-full 
                            @if($offer->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($offer->status == 'accepted') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $offer->status == 'pending' ? 'معلق' : ($offer->status == 'accepted' ? 'مقبول' : 'مرفوض') }}
                        </span>
                        <a href="{{ route('user.items.show', $offer->item) }}" class="block text-blue-600 text-xs hover:underline mt-1">عرض التفاصيل</a>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    لم تقدم أي عروض بعد
                </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('user.items.test') }}" 
           class="bg-green-600 text-white text-center py-3 rounded-xl hover:bg-green-700 transition flex items-center justify-center gap-2">
            <span>➕</span> إضافة سلعة
        </a>
        <a href="{{ route('user.profile.change-password') }}" 
           class="bg-gray-600 text-white text-center py-3 rounded-xl hover:bg-gray-700 transition flex items-center justify-center gap-2">
            <span>🔒</span> تغيير كلمة المرور
        </a>
        <a href="{{ route('user.profile.activity') }}" 
           class="bg-blue-600 text-white text-center py-3 rounded-xl hover:bg-blue-700 transition flex items-center justify-center gap-2">
            <span>📊</span> نشاطاتي
        </a>
        {{-- <a href="{{ route('user.verification.create') }}" 
           class="bg-purple-600 text-white text-center py-3 rounded-xl hover:bg-purple-700 transition flex items-center justify-center gap-2">
            <span>🪪</span> توثيق الهوية
        </a> --}}
    </div>
</div>
@endsection