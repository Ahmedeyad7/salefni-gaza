{{-- resources/views/admin/categories/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'التصنيفات')

@section('content')
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">📁 إدارة التصنيفات</h2>
            <p class="text-gray-500 text-sm mt-1">إدارة تصنيفات السلع والخدمات في المنصة</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.categories.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                + إضافة تصنيف جديد
            </a>
            <a href="{{ route('admin.categories.tree') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                🌳 عرض الشجرة
            </a>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="px-6 py-4 border-b bg-gray-50">
        <form method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" placeholder="🔍 بحث باسم التصنيف..." 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <select name="status" class="px-4 py-2 border rounded-lg">
                    <option value="">📊 كل الحالات</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>✅ مفعل</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>⛔ معطل</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                فلترة
            </button>
            @if(request()->anyFilled(['search', 'status']))
            <a href="{{ route('admin.categories.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                إلغاء الفلتر
            </a>
            @endif
        </form>
    </div>
    
    <!-- Categories Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">#ID</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">الأيقونة</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">الاسم</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">الرابط (Slug)</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">التصنيف الأب</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">عدد السلع</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">الترتيب</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">الحالة</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600">تاريخ الإضافة</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-600">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($categories as $category)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-mono">#{{ $category->id }}</td>
                    <td class="px-6 py-4 text-2xl">{{ $category->icon ?? '📁' }}</td>
                    <td class="px-6 py-4">
                        <div>
                            <span class="font-medium">{{ $category->name }}</span>
                            @if($category->children_count > 0)
                            <span class="text-xs text-gray-400 block">({{ $category->children_count }} تصنيف فرعي)</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $category->slug }}</td>
                    <td class="px-6 py-4">
                        @if($category->parent)
                        <span class="text-sm">{{ $category->parent->icon }} {{ $category->parent->name }}</span>
                        @else
                        <span class="text-gray-400 text-sm">— تصنيف رئيسي —</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-blue-600">{{ number_format($category->items_count) }}</span>
                        <span class="text-xs text-gray-500">سلعة</span>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $category->sort_order }}</td>
                    <td class="px-6 py-4">
                        @if($category->is_active)
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ مفعل</span>
                        @else
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ معطل</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        {{ $category->created_at->format('Y/m/d') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.categories.show', $category) }}" 
                               class="text-blue-600 hover:text-blue-800" title="عرض">
                                👁️
                            </a>
                            <a href="{{ route('admin.categories.edit', $category) }}" 
                               class="text-green-600 hover:text-green-800" title="تعديل">
                                ✏️
                            </a>
                            <button type="button" 
                                    onclick="confirmDelete({{ $category->id }})"
                                    class="text-red-600 hover:text-red-800" title="حذف">
                                🗑️
                            </button>
                        </div>
                        <form id="delete-form-{{ $category->id }}" action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">📭</div>
                        <p>لا توجد تصنيفات</p>
                        <a href="{{ route('admin.categories.create') }}" class="mt-4 inline-block text-blue-600 hover:underline">
                            + إضافة أول تصنيف
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t">
        {{ $categories->appends(request()->query())->links() }}
    </div>
</div>

<script>
function confirmDelete(categoryId) {
    if (confirm('⚠️ هل أنت متأكد من حذف هذا التصنيف؟ لا يمكن حذف التصنيف إذا كان يحتوي على سلع أو تصنيفات فرعية.')) {
        document.getElementById('delete-form-' + categoryId).submit();
    }
}
</script>
@endsection