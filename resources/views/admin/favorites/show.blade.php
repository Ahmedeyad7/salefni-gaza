{{-- resources/views/admin/favorites/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل المفضلة #' . $favorite->id)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-pink-600 to-rose-600 px-6 py-6 text-white">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold">تفاصيل المفضلة #{{ $favorite->id }}</h1>
                    <p class="text-pink-100 mt-1">تمت الإضافة في {{ $favorite->created_at->format('Y/m/d H:i') }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.favorites.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                        ← العودة
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- User Information -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg flex items-center gap-2">
                    <span>👤</span> معلومات المستخدم
                </h3>
            </div>
            <div class="p-6">
                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ $favorite->user->avatar_url }}" class="w-16 h-16 rounded-full object-cover border-2 border-pink-200">
                    <div>
                        <p class="font-bold text-lg">{{ $favorite->user->name }}</p>
                        <p class="text-gray-500 text-sm">{{ $favorite->user->phone }}</p>
                        <p class="text-gray-500 text-sm">{{ $favorite->user->email ?? 'لا يوجد بريد إلكتروني' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 pt-4 border-t">
                    <div>
                        <p class="text-gray-500 text-sm">المنطقة</p>
                        <p class="font-medium">{{ $favorite->user->location_area }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">تاريخ التسجيل</p>
                        <p class="font-medium">{{ $favorite->user->created_at->format('Y/m/d') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">رصيد النقاط</p>
                        <p class="font-medium text-green-600">{{ number_format($favorite->user->points_balance) }} نقطة</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">التقييم</p>
                        <p class="font-medium">⭐ {{ number_format($favorite->user->rating_avg, 1) }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.users.show', $favorite->user) }}" class="block text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                        عرض ملف المستخدم الكامل
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Item Information -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg flex items-center gap-2">
                    <span>📦</span> معلومات السلعة
                </h3>
            </div>
            <div class="p-6">
                <div class="flex gap-4 mb-4">
                    @if($favorite->item->first_image)
                    <img src="{{ Storage::url($favorite->item->first_image) }}" class="w-24 h-24 object-cover rounded-lg">
                    @else
                    <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center text-3xl">📦</div>
                    @endif
                    <div class="flex-1">
                        <p class="font-bold text-lg">{{ $favorite->item->name }}</p>
                        <p class="text-gray-500 text-sm">{{ $favorite->item->category->name ?? 'بدون تصنيف' }}</p>
                        <p class="text-green-600 font-bold mt-1">{{ number_format($favorite->item->requested_points) }} نقطة</p>
                    </div>
                </div>
                <div class="space-y-3 pt-4 border-t">
                    <div class="flex justify-between">
                        <span class="text-gray-500">حالة السلعة:</span>
                        <span>
                            @if($favorite->item->status == 'available')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ متاحة</span>
                            @elseif($favorite->item->status == 'bartered')
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">🔄 تمت المقايضة</span>
                            @else
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">{{ $favorite->item->status }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">عدد العروض:</span>
                        <span>{{ number_format($favorite->item->offers_count) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">عدد المشاهدات:</span>
                        <span>{{ number_format($favorite->item->views_count) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">تاريخ النشر:</span>
                        <span>{{ $favorite->item->created_at->format('Y/m/d') }}</span>
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.items.show', $favorite->item) }}" class="flex-1 text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                        عرض تفاصيل السلعة
                    </a>
                    <a href="{{ route('items.show', $favorite->item) }}" target="_blank" class="flex-1 text-center bg-gray-600 text-white py-2 rounded-lg hover:bg-gray-700 transition">
                        عرض في الموقع
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Seller Information -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg flex items-center gap-2">
                <span>🏪</span> معلومات البائع
            </h3>
        </div>
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <img src="{{ $favorite->item->seller->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                <div>
                    <p class="font-bold">{{ $favorite->item->seller->name }}</p>
                    <p class="text-gray-500 text-sm">{{ $favorite->item->seller->phone }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t">
                <div>
                    <p class="text-gray-500 text-sm">المنطقة</p>
                    <p class="font-medium">{{ $favorite->item->seller->location_area }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">رصيد النقاط</p>
                    <p class="font-medium text-green-600">{{ number_format($favorite->item->seller->points_balance) }} نقطة</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">التقييم</p>
                    <p class="font-medium">⭐ {{ number_format($favorite->item->seller->rating_avg, 1) }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">مقايضات ناجحة</p>
                    <p class="font-medium">{{ number_format($favorite->item->seller->successful_barters) }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.users.show', $favorite->item->seller) }}" class="block text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    عرض ملف البائع
                </a>
            </div>
        </div>
    </div>
    
    <!-- Danger Zone -->
    <div class="bg-red-50 border border-red-200 rounded-xl p-6">
        <h3 class="font-bold text-red-700 mb-4 flex items-center gap-2">
            <span>⚠️</span> منطقة الخطر
        </h3>
        <div class="flex flex-wrap gap-3">
            <form action="{{ route('admin.favorites.destroy', $favorite) }}" method="POST" class="inline"
                  onsubmit="return confirm('⚠️ هل أنت متأكد من حذف هذه المفضلة؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
                    🗑️ حذف هذه المفضلة
                </button>
            </form>
            
            <form action="{{ route('admin.favorites.clear-user', $favorite->user) }}" method="POST" class="inline"
                  onsubmit="return confirm('⚠️ هل أنت متأكد من حذف جميع مفضلات هذا المستخدم؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700">
                    🗑️ حذف جميع مفضلات {{ $favorite->user->name }}
                </button>
            </form>
        </div>
        <p class="text-xs text-red-600 mt-3">⚠️ حذف المفضلة لا يؤثر على السلعة أو المستخدم، فقط يزيلها من قائمة المفضلة.</p>
    </div>
</div>
@endsection