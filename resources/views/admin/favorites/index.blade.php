{{-- resources/views/admin/favorites/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'المفضلة')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-pink-600">{{ number_format($stats['total']) }}</div>
            <div class="text-sm text-gray-500">إجمالي المفضلات</div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['total_users']) }}</div>
            <div class="text-sm text-gray-500">مستخدم أضاف مفضلات</div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['total_items']) }}</div>
            <div class="text-sm text-gray-500">سلعة في المفضلة</div>
        </div>
    </div>
    
    <!-- Top Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Users -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">🏆 أكثر المستخدمين إضافة للمفضلة</h3>
            </div>
            <div class="divide-y">
                @foreach($stats['top_users'] as $top)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <img src="{{ $top->user->avatar_url }}" class="w-8 h-8 rounded-full">
                        <span>{{ $top->user->name }}</span>
                    </div>
                    <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded-full text-xs">{{ $top->total }} مفضلة</span>
                </div>
                @endforeach
            </div>
            <div class="px-6 py-3 border-t bg-gray-50">
                <a href="{{ route('admin.favorites.top-users') }}" class="text-blue-600 text-sm hover:underline">عرض الكل →</a>
            </div>
        </div>
        
        <!-- Top Items -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">🏆 أكثر السلع تفضيلاً</h3>
            </div>
            <div class="divide-y">
                @foreach($stats['top_items'] as $top)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div>
                        <span>{{ $top->item->name }}</span>
                        <span class="text-xs text-gray-500 block">{{ $top->item->seller->name }}</span>
                    </div>
                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">{{ $top->total }} مفضلة</span>
                </div>
                @endforeach
            </div>
            <div class="px-6 py-3 border-t bg-gray-50">
                <a href="{{ route('admin.favorites.top-items') }}" class="text-blue-600 text-sm hover:underline">عرض الكل →</a>
            </div>
        </div>
    </div>
    
    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">⭐ إدارة المفضلات</h2>
                <p class="text-gray-500 text-sm mt-1">مراقبة السلع التي أضافها المستخدمون للمفضلة</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.favorites.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    📥 تصدير CSV
                </a>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="px-6 py-4 border-b bg-gray-50">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" placeholder="🔍 بحث باسم المستخدم أو السلعة..." 
                           value="{{ request('search') }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <select name="user_id" class="px-4 py-2 border rounded-lg">
                        <option value="">👤 كل المستخدمين</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="item_id" class="px-4 py-2 border rounded-lg">
                        <option value="">📦 كل السلع</option>
                        @foreach($items as $item)
                        <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    فلترة
                </button>
                @if(request()->anyFilled(['search', 'user_id', 'item_id']))
                <a href="{{ route('admin.favorites.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    إلغاء الفلتر
                </a>
                @endif
            </form>
        </div>
        
        <!-- Favorites Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-4 text-right">#ID</th>
                        <th class="px-4 py-4 text-right">المستخدم</th>
                        <th class="px-4 py-4 text-right">السلعة</th>
                        <th class="px-4 py-4 text-right">صاحب السلعة</th>
                        <th class="px-4 py-4 text-right">السعر</th>
                        <th class="px-4 py-4 text-right">تاريخ الإضافة</th>
                        <th class="px-4 py-4 text-center">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($favorites as $favorite)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm font-mono">#{{ $favorite->id }}</td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $favorite->user->avatar_url }}" class="w-8 h-8 rounded-full">
                            <div>
                                <p class="font-medium">{{ $favorite->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $favorite->user->phone }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            @if($favorite->item->first_image)
                            <img src="{{ Storage::url($favorite->item->first_image) }}" class="w-8 h-8 object-cover rounded">
                            @endif
                            <div>
                                <p class="font-medium">{{ $favorite->item->name }}</p>
                                <p class="text-xs text-gray-500">{{ $favorite->item->category->name ?? '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $favorite->item->seller->avatar_url }}" class="w-6 h-6 rounded-full">
                            <span class="text-sm">{{ $favorite->item->seller->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-green-600 font-bold">
                        {{ number_format($favorite->item->requested_points) }} نقطة
                    </td>
                    <td class="px-4 py-4 text-sm">
                        {{ $favorite->created_at->format('Y/m/d') }}
                        <br>
                        <span class="text-xs text-gray-400">{{ $favorite->created_at->diffForHumans() }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.favorites.show', $favorite) }}" class="text-blue-600 hover:text-blue-800">👁️</a>
                            <form action="{{ route('admin.favorites.destroy', $favorite) }}" method="POST" class="inline"
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذه المفضلة؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">⭐</div>
                        <p>لا توجد مفضلات</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t bg-white rounded-xl shadow-md">
        {{ $favorites->appends(request()->query())->links() }}
    </div>
</div>
@endsection