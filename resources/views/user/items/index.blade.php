{{-- resources/views/user/items/index.blade.php --}}
@extends('layouts.app')

@section('title', 'السلع')

@section('content')
    <div class="container mx-auto px-4 py-8"  >
        <div class="flex flex-col lg:flex-row gap-6" style="margin-top: 90px">
            <!-- Sidebar Filters -->
            <div class="lg:w-80 flex-shrink-0" >
                <div class="bg-white rounded-xl shadow-md p-4 sticky top-20">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <i class="fas fa-filter"></i> فلترة البحث
                    </h3>

                    <form action="{{ route('items.index') }}" method="GET" id="filter-form">
                        <!-- Search -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2">🔍 بحث</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="اسم السلعة...">
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2">📁 التصنيف</label>
                            <select name="category" class="w-full px-3 py-2 border rounded-lg">
                                <option value="">الكل</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->icon }} {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Location -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2">📍 المنطقة</label>
                            <select name="location" class="w-full px-3 py-2 border rounded-lg">
                                <option value="">الكل</option>
                                <option value="شمال غزة" {{ request('location') == 'شمال غزة' ? 'selected' : '' }}>شمال غزة
                                </option>
                                <option value="غزة" {{ request('location') == 'غزة' ? 'selected' : '' }}>غزة</option>
                                <option value="الوسطى" {{ request('location') == 'الوسطى' ? 'selected' : '' }}>الوسطى
                                </option>
                                <option value="خان يونس" {{ request('location') == 'خان يونس' ? 'selected' : '' }}>خان يونس
                                </option>
                                <option value="رفح" {{ request('location') == 'رفح' ? 'selected' : '' }}>رفح</option>
                            </select>
                        </div>

                        <!-- Points Range -->
                        {{-- <div class="mb-4">
                            <label class="block text-sm font-medium mb-2">💰 نطاق النقاط</label>
                            <div class="flex gap-2">
                                <input type="number" name="min_points" placeholder="الحد الأدنى"
                                    value="{{ request('min_points') }}" class="w-1/2 px-3 py-2 border rounded-lg">
                                <input type="number" name="max_points" placeholder="الحد الأقصى"
                                    value="{{ request('max_points') }}" class="w-1/2 px-3 py-2 border rounded-lg">
                            </div>
                        </div> --}}

                        <button type="submit"
                            class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                            تطبيق الفلتر
                        </button>

                        @if (request()->anyFilled(['search', 'category', 'location', 'min_points', 'max_points']))
                            <a href="{{ route('user.items.index') }}"
                                class="block text-center mt-2 text-gray-500 text-sm hover:text-gray-700">
                                إلغاء الفلتر
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Items Grid -->
            <div class="flex-1">
                <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                    <h1 class="text-2xl font-bold">جميع السلع</h1>
                    <span class="text-gray-500 bg-gray-100 px-3 py-1 rounded-full">{{ $items->total() }} سلعة</span>
                </div>

                @if ($items->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($items as $item)
                            <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                                <div class="h-48 bg-gray-200 relative">
                                    @if ($item->first_image)
                                        <img src="{{ Storage::url($item->first_image) }}" alt="{{ $item->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="flex items-center justify-center h-full text-4xl text-gray-400">📦</div>
                                    @endif
                                    <span
                                        class="absolute top-2 right-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded-full">
                                        {{ $item->category->icon ?? '' }} {{ $item->category->name ?? '' }}
                                    </span>
                                    @auth
                                        <button onclick="toggleFavorite({{ $item->id }})"
                                            class="absolute top-2 left-2 bg-white rounded-full p-2 shadow-md hover:scale-110 transition z-10">
                                            <i id="fav-icon-{{ $item->id }}"
                                                class="fas fa-heart {{ $item->isFavoritedByUser() ? 'text-red-500' : 'text-gray-400' }}"></i>
                                        </button>
                                    @endauth
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-lg mb-1 line-clamp-1">
                                        <a href="{{ route('user.items.show', $item) }}" class="hover:text-green-600">
                                            {{ $item->name }}
                                        </a>
                                    </h3>
                                    {{-- <div class="flex justify-between items-center mb-2">
                                        <div class="flex items-center text-yellow-500">
                                            <i class="fas fa-star"></i>
                                            <span
                                                class="text-gray-600 text-sm mr-1">{{ number_format($item->seller->rating_avg, 1) }}</span>
                                        </div>
                                        <div class="text-green-600 font-bold">
                                            {{ number_format($item->requested_points) }} نقطة
                                        </div>
                                    </div> --}}
                                    <div class="flex justify-between items-center text-sm text-gray-500">
                                        <span><i class="fas fa-map-marker-alt ml-1"></i>
                                            {{ $item->seller->location_area }}</span>
                                        <span><i class="fas fa-user ml-1"></i>
                                            {{ Str::limit($item->seller->name, 15) }}</span>
                                    </div>
                                    <a href="{{ route('user.items.show', $item) }}"
                                        class="block mt-4 text-center bg-green-100 text-green-700 py-2 rounded-lg hover:bg-green-200 transition">
                                        عرض التفاصيل
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $items->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-md p-12 text-center">
                        <div class="text-6xl mb-4">🔍</div>
                        <h3 class="text-xl font-bold mb-2">لا توجد نتائج</h3>
                        <p class="text-gray-500">لم نجد أي سلع تطابق معايير البحث</p>
                        <a href="{{ route('user.items.index') }}" class="inline-block mt-4 text-green-600 hover:underline">
                            عرض جميع السلع
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @auth
        <script>
            function toggleFavorite(itemId) {
                fetch(`/favorites/toggle/${itemId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            }
        </script>
    @endauth
@endsection
