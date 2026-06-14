{{-- resources/views/user/items/my-items.blade.php --}}
@extends('layouts.app')

@section('title', 'سلعاتي')

@section('content')
<div class="bg-white min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8" style="margin-top: 120px">
            <div>
                <h1 class="font-amiri text-4xl font-bold text-pal-black">📦 سلعاتي</h1>
                <p class="text-gray-500 mt-1">إدارة السلع والخدمات التي أضفتها</p>
            </div>
            <a href="{{ route('user.items.test') }}" class="bg-pal-green hover:bg-pal-green-light text-white px-6 py-2 rounded-full transition transform hover:scale-105">
                <i class="fas fa-plus ml-2"></i> إضافة سلعة
            </a>
        </div>
        
        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-pal-green-soft rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-pal-green">{{ $items->total() }}</div>
                <div class="text-sm text-gray-600">إجمالي السلع</div>
            </div>
            <div class="bg-green-50 rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $items->where('status', 'available')->count() }}</div>
                <div class="text-sm text-gray-600">متاحة</div>
            </div>
            <div class="bg-blue-50 rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $items->where('status', 'bartered')->count() }}</div>
                <div class="text-sm text-gray-600">تمت المقايضة</div>
            </div>
            <div class="bg-yellow-50 rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $items->where('status', 'pending')->count() }}</div>
                <div class="text-sm text-gray-600">قيد الانتظار</div>
            </div>
        </div>
        
        <!-- Items Table -->
        @if($items->count() > 0)
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-pal-green-soft">
                        <tr>
                            <th class="px-6 py-4 text-right text-sm font-bold">السلعة</th>
                            {{-- <th class="px-6 py-4 text-right text-sm font-bold">السعر</th> --}}
                            <th class="px-6 py-4 text-right text-sm font-bold">الحالة</th>
                            <th class="px-6 py-4 text-right text-sm font-bold">المشاهدات</th>
                            <th class="px-6 py-4 text-right text-sm font-bold">العروض</th>
                            <th class="px-6 py-4 text-right text-sm font-bold">تاريخ النشر</th>
                            <th class="px-6 py-4 text-center text-sm font-bold">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($items as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($item->first_image)
                                        <img src="{{ Storage::url($item->first_image) }}" class="w-12 h-12 object-cover rounded-lg">
                                    @else
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-box text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold">{{ $item->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $item->category->name ?? 'بدون تصنيف' }}</p>
                                    </div>
                                </div>
                            </td>
                            {{-- <td class="px-6 py-4">
                                <span class="text-pal-green font-bold">{{ number_format($item->requested_points) }} نقطة</span>
                            </td> --}}
                            <td class="px-6 py-4">
                                @if($item->status == 'available')
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">متاحة</span>
                                @elseif($item->status == 'bartered')
                                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs">تمت المقايضة</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ number_format($item->views_count) }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded-full text-xs">{{ $item->offers_count }} عرض</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $item->created_at->format('Y/m/d') }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('user.items.show', $item) }}" class="text-blue-600 hover:text-blue-800" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('user.items.edit', $item) }}" class="text-green-600 hover:text-green-800" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" onclick="confirmDelete({{ $item->id }})" class="text-red-600 hover:text-red-800" title="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $item->id }}" action="{{ route('user.items.destroy', $item) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="mt-6">
            {{ $items->links() }}
        </div>
        @else
        <div class="text-center py-16 bg-pal-cream rounded-2xl">
            <div class="text-6xl mb-4">📦</div>
            <h3 class="text-2xl font-bold text-pal-black mb-2">لا توجد سلع بعد</h3>
            <p class="text-gray-500 mb-6">أضف سلعتك الأولى وابدأ بالمقايضة</p>
            <a href="{{ route('user.items.test') }}" class="bg-pal-green text-white px-6 py-2 rounded-full inline-flex items-center gap-2 hover:bg-pal-green-light transition">
                <i class="fas fa-plus"></i> إضافة سلعة
            </a>
        </div>
        @endif
    </div>
</div>

<script>
function confirmDelete(itemId) {
    if (confirm('هل أنت متأكد من حذف هذه السلعة؟ لا يمكن التراجع عن هذا الإجراء.')) {
        document.getElementById('delete-form-' + itemId).submit();
    }
}
</script>
@endsection