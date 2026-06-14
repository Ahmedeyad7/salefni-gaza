{{-- resources/views/admin/categories/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل التصنيف - ' . $category->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-6 text-white">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div class="flex items-center gap-4">
                    <div class="text-6xl">{{ $category->icon ?? '📁' }}</div>
                    <div>
                        <h1 class="text-2xl font-bold">{{ $category->name }}</h1>
                        <p class="text-purple-100 mt-1">Slug: {{ $category->slug }}</p>
                        <div class="flex gap-2 mt-2">
                            @if($category->is_active)
                            <span class="bg-green-400 text-green-900 px-2 py-1 rounded-full text-xs">✅ مفعل</span>
                            @else
                            <span class="bg-red-400 text-red-900 px-2 py-1 rounded-full text-xs">❌ معطل</span>
                            @endif
                            @if($category->parent)
                            <span class="bg-blue-400 text-blue-900 px-2 py-1 rounded-full text-xs">
                                {{ $category->parent->icon }} {{ $category->parent->name }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="bg-white text-purple-600 px-4 py-2 rounded-lg hover:bg-purple-50 transition">
                        ✏️ تعديل
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['items_count']) }}</div>
                <div class="text-sm text-gray-500">إجمالي السلع</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ number_format($stats['active_items']) }}</div>
                <div class="text-sm text-gray-500">سلع متاحة</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['children_count']) }}</div>
                <div class="text-sm text-gray-500">تصنيفات فرعية</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-gray-600">{{ $category->sort_order }}</div>
                <div class="text-sm text-gray-500">ترتيب العرض</div>
            </div>
        </div>
    </div>
    
    <!-- Two Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Recent Items -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="font-bold text-lg">📦 أحدث السلع في هذا التصنيف</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-right">السلعة</th>
                                <th class="px-4 py-3 text-right">البائع</th>
                                <th class="px-4 py-3 text-right">السعر</th>
                                <th class="px-4 py-3 text-right">الحالة</th>
                                <th class="px-4 py-3 text-center"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($recentItems as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        @if($item->first_image)
                                        <img src="{{ Storage::url($item->first_image) }}" class="w-8 h-8 object-cover rounded">
                                        @endif
                                        <span>{{ $item->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">{{ $item->seller->name }}</td>
                                <td class="px-4 py-3 text-green-600">{{ number_format($item->requested_points) }} نقطة</td>
                                <td class="px-4 py-3">
                                    @if($item->status == 'available')
                                    <span class="text-green-600">✅ متاحة</span>
                                    @else
                                    <span class="text-gray-500">{{ $item->status }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('admin.items.show', $item) }}" class="text-blue-600 hover:underline text-sm">عرض</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    لا توجد سلع في هذا التصنيف
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($stats['items_count'] > 10)
                <div class="px-6 py-3 border-t bg-gray-50 text-center">
                    <a href="{{ route('admin.items.index', ['category' => $category->id]) }}" class="text-blue-600 hover:underline text-sm">
                        عرض جميع السلع ({{ number_format($stats['items_count']) }}) →
                    </a>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Category Details -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>ℹ️</span> معلومات إضافية
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">المعرف:</span>
                        <span class="font-mono">#{{ $category->id }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">الرابط (Slug):</span>
                        <span class="text-sm">{{ $category->slug }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">تاريخ الإضافة:</span>
                        <span>{{ $category->created_at->format('Y/m/d H:i') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">آخر تحديث:</span>
                        <span>{{ $category->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Subcategories -->
            @if($category->children->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>🌳</span> التصنيفات الفرعية
                </h3>
                <div class="space-y-2">
                    @foreach($category->children as $child)
                    <div class="flex justify-between items-center p-2 hover:bg-gray-50 rounded">
                        <div class="flex items-center gap-2">
                            <span>{{ $child->icon ?? '📁' }}</span>
                            <span>{{ $child->name }}</span>
                            <span class="text-xs text-gray-400">({{ $child->items_count }} سلعة)</span>
                        </div>
                        <a href="{{ route('admin.categories.show', $child) }}" class="text-blue-600 text-sm hover:underline">
                            عرض
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Danger Zone -->
            <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                <h3 class="font-bold text-lg text-red-700 mb-4 flex items-center gap-2">
                    <span>⚠️</span> منطقة الخطر
                </h3>
                <form action="{{ route('admin.categories.toggle-active', $category) }}" method="POST" class="mb-3">
                    @csrf
                    @if($category->is_active)
                    <button type="submit" class="w-full bg-yellow-600 text-white py-2 rounded-lg hover:bg-yellow-700">
                        ⛔ تعطيل التصنيف
                    </button>
                    @else
                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
                        ✅ تفعيل التصنيف
                    </button>
                    @endif
                </form>
                <button type="button" 
                        onclick="confirmDelete()"
                        class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">
                    🗑️ حذف التصنيف نهائياً
                </button>
                <p class="text-xs text-red-600 mt-2">
                    ⚠️ لا يمكن حذف التصنيف إذا كان يحتوي على سلع أو تصنيفات فرعية
                </p>
            </div>
        </div>
    </div>
</div>

<form id="delete-form" action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
function confirmDelete() {
    if (confirm('⚠️ تحذير! هل أنت متأكد من حذف هذا التصنيف؟ لا يمكن التراجع عن هذا الإجراء.')) {
        document.getElementById('delete-form').submit();
    }
}
</script>
@endsection