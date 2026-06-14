{{-- resources/views/admin/items/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'السلع')

@section('content')
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">📦 إدارة السلع</h2>
            <p class="text-gray-500 text-sm mt-1">إدارة جميع السلع والخدمات المعروضة في المنصة</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.items.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition" target="_blank">
                + إضافة سلعة جديدة
            </a>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="px-6 py-4 border-b bg-gray-50">
        <form method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" placeholder="🔍 بحث باسم السلعة أو وصفها..." 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <select name="category" class="px-4 py-2 border rounded-lg">
                    <option value="">📁 كل التصنيفات</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->icon }} {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="status" class="px-4 py-2 border rounded-lg">
                    <option value="">📊 كل الحالات</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>✅ متاحة</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ قيد الانتظار</option>
                    <option value="bartered" {{ request('status') == 'bartered' ? 'selected' : '' }}>🔄 تمت المقايضة</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>⏰ منتهية</option>
                    <option value="removed" {{ request('status') == 'removed' ? 'selected' : '' }}>🗑️ محذوفة</option>
                </select>
            </div>
            <div>
                <select name="location" class="px-4 py-2 border rounded-lg">
                    <option value="">📍 كل المناطق</option>
                    <option value="شمال غزة" {{ request('location') == 'شمال غزة' ? 'selected' : '' }}>شمال غزة</option>
                    <option value="غزة" {{ request('location') == 'غزة' ? 'selected' : '' }}>غزة</option>
                    <option value="الوسطى" {{ request('location') == 'الوسطى' ? 'selected' : '' }}>الوسطى</option>
                    <option value="خان يونس" {{ request('location') == 'خان يونس' ? 'selected' : '' }}>خان يونس</option>
                    <option value="رفح" {{ request('location') == 'رفح' ? 'selected' : '' }}>رفح</option>
                </select>
            </div>
            <div>
                <select name="is_service" class="px-4 py-2 border rounded-lg">
                    <option value="">🔄 الكل</option>
                    <option value="0" {{ request('is_service') == '0' ? 'selected' : '' }}>📦 سلع</option>
                    <option value="1" {{ request('is_service') == '1' ? 'selected' : '' }}>🔧 خدمات</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                فلترة
            </button>
            @if(request()->anyFilled(['search', 'category', 'status', 'location', 'is_service']))
            <a href="{{ route('admin.items.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                إلغاء الفلتر
            </a>
            @endif
        </form>
    </div>
    
    <!-- Items Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">#ID</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الصورة</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">السلعة</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">البائع</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">التصنيف</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">النقاط</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">المنطقة</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">النوع</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">عدد العروض</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">المشاهدات</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الحالة</th>
                    <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">تاريخ النشر</th>
                    <th class="px-4 py-4 text-center text-xs font-bold text-gray-600">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($items as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-4 text-sm font-mono">#{{ $item->id }}</td>
                    <td class="px-4 py-4">
                        @if($item->first_image)
                        <img src="{{ Storage::url($item->first_image) }}" 
                             alt="{{ $item->name }}"
                             class="w-12 h-12 object-cover rounded-lg border">
                        @else
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-2xl">
                            📦
                        </div>
                        @endif
                    </td>
                    <td class="px-4 py-4">
                        <div>
                            <p class="font-medium">{{ $item->name }}</p>
                            <p class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($item->description, 50) }}</p>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $item->seller->avatar_url }}" class="w-6 h-6 rounded-full">
                            <span class="text-sm">{{ $item->seller->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <span class="text-sm">{{ $item->category->icon }} {{ $item->category->name }}</span>
                    </td>
                    <td class="px-4 py-4">
                        <span class="font-bold text-green-600">{{ number_format($item->requested_points) }}</span>
                    </td>
                    <td class="px-4 py-4 text-sm">{{ $item->seller->location_area }}</td>
                    <td class="px-4 py-4">
                        @if($item->is_service)
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">🔧 خدمة</span>
                        @else
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">📦 سلعة</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-center">{{ $item->offers_count }}</td>
                    <td class="px-4 py-4 text-center">{{ number_format($item->views_count) }}</td>
                    <td class="px-4 py-4">
                        @if($item->status == 'available')
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ متاحة</span>
                        @elseif($item->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⏳ قيد الانتظار</span>
                        @elseif($item->status == 'bartered')
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">🔄 تمت المقايضة</span>
                        @elseif($item->status == 'expired')
                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⏰ منتهية</span>
                        @else
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">🗑️ محذوفة</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm">
                        {{ $item->created_at->format('Y/m/d') }}
                        <br>
                        <span class="text-xs text-gray-400">{{ $item->created_at->diffForHumans() }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.items.show', $item) }}" 
                               class="text-blue-600 hover:text-blue-800" title="عرض">
                                👁️
                            </a>
                            <a href="{{ route('admin.items.edit', $item) }}" 
                               class="text-green-600 hover:text-green-800" title="تعديل">
                                ✏️
                            </a>
                            <button type="button" 
                                    onclick="confirmDelete({{ $item->id }})"
                                    class="text-red-600 hover:text-red-800" title="حذف">
                                🗑️
                            </button>
                        </div>
                        <form id="delete-form-{{ $item->id }}" action="{{ route('admin.items.destroy', $item) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="13" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">📭</div>
                        <p>لا توجد سلع</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t">
        {{ $items->appends(request()->query())->links() }}
    </div>
</div>

<script>
function confirmDelete(itemId) {
    if (confirm('⚠️ هل أنت متأكد من حذف هذه السلعة نهائياً؟ سيتم حذف جميع الصور المرتبطة بها.')) {
        document.getElementById('delete-form-' + itemId).submit();
    }
}
</script>
@endsection