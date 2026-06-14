{{-- resources/views/admin/items/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل السلعة - ' . $item->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-teal-600 px-6 py-6 text-white">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div class="flex items-center gap-4">
                    @if($item->first_image)
                    <img src="{{ Storage::url($item->first_image) }}" 
                         alt="{{ $item->name }}"
                         class="w-20 h-20 rounded-xl object-cover border-4 border-white shadow-lg">
                    @else
                    <div class="w-20 h-20 bg-white bg-opacity-30 rounded-xl flex items-center justify-center text-4xl">
                        📦
                    </div>
                    @endif
                    <div>
                        <h1 class="text-2xl font-bold">{{ $item->name }}</h1>
                        <p class="text-green-100 mt-1">بواسطة: {{ $item->seller->name }}</p>
                        <div class="flex gap-2 mt-2">
                            @if($item->status == 'available')
                            <span class="bg-green-400 text-green-900 px-2 py-1 rounded-full text-xs">✅ متاحة</span>
                            @endif
                            @if($item->is_service)
                            <span class="bg-blue-400 text-blue-900 px-2 py-1 rounded-full text-xs">🔧 خدمة</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.items.edit', $item) }}" class="bg-white text-green-600 px-4 py-2 rounded-lg hover:bg-green-50 transition">
                        ✏️ تعديل
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 p-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ number_format($item->requested_points) }}</div>
                <div class="text-sm text-gray-500">السعر (نقاط)</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $stats['offers_count'] }}</div>
                <div class="text-sm text-gray-500">إجمالي العروض</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending_offers'] }}</div>
                <div class="text-sm text-gray-500">عروض معلقة</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-600">{{ number_format($item->views_count) }}</div>
                <div class="text-sm text-gray-500">المشاهدات</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-orange-600">{{ $item->remaining_quantity }}/{{ $item->quantity_available }}</div>
                <div class="text-sm text-gray-500">الكمية المتبقية</div>
            </div>
        </div>
    </div>
    
    <!-- Two Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Description -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>📝</span> وصف السلعة
                </h3>
                <p class="text-gray-700 leading-relaxed">{{ $item->description }}</p>
            </div>
            
            <!-- Images Gallery -->
            @if($item->images && count($item->images) > 0)
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>🖼️</span> معرض الصور
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($item->images as $image)
                    <img src="{{ Storage::url($image) }}" 
                         class="w-full h-32 object-cover rounded-lg cursor-pointer hover:opacity-80 transition"
                         onclick="window.open(this.src)">
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Offers List -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="font-bold text-lg">🔄 العروض المقدمة على هذه السلعة</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-right">مقدم العرض</th>
                                <th class="px-4 py-3 text-right">التفاصيل</th>
                                <th class="px-4 py-3 text-right">نقاط بديلة</th>
                                <th class="px-4 py-3 text-right">الحالة</th>
                                <th class="px-4 py-3 text-right">تاريخ العرض</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($item->offers as $offer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $offer->offeredByUser->avatar_url }}" class="w-6 h-6 rounded-full">
                                        <span>{{ $offer->offeredByUser->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">{{ Str::limit($offer->offered_items_details, 100) }}</td>
                                <td class="px-4 py-3">{{ $offer->offered_points ? number_format($offer->offered_points) . ' نقطة' : '—' }}</td>
                                <td class="px-4 py-3">
                                    @if($offer->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⏳ معلق</span>
                                    @elseif($offer->status == 'accepted')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ مقبول</span>
                                    @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ مرفوض</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">{{ $offer->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">لا توجد عروض على هذه السلعة</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Item Details -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>ℹ️</span> معلومات إضافية
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">المعرف:</span>
                        <span class="font-mono">#{{ $item->id }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">التصنيف:</span>
                        <span>{{ $item->category->icon }} {{ $item->category->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">الحالة:</span>
                        <span>{{ $item->condition }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">تاريخ النشر:</span>
                        <span>{{ $item->created_at->format('Y/m/d H:i') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">آخر تحديث:</span>
                        <span>{{ $item->updated_at->diffForHumans() }}</span>
                    </div>
                    @if($item->expires_at)
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">تاريخ الانتهاء:</span>
                        <span>{{ $item->expires_at->format('Y/m/d') }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Seller Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>👤</span> معلومات البائع
                </h3>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ $item->seller->avatar_url }}" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-medium">{{ $item->seller->name }}</p>
                        <p class="text-sm text-gray-500">{{ $item->seller->phone }}</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-500">المنطقة:</span>
                        <span>{{ $item->seller->location_area }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">التقييم:</span>
                        <span>⭐ {{ number_format($item->seller->rating_avg, 1) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">نقاط البائع:</span>
                        <span class="text-green-600">{{ number_format($item->seller->points_balance) }}</span>
                    </div>
                </div>
                <a href="{{ route('admin.users.show', $item->seller) }}" class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                    عرض تفاصيل البائع →
                </a>
            </div>
            
            <!-- Change Status -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>⚙️</span> تغيير الحالة
                </h3>
                <form action="{{ route('admin.items.change-status', $item) }}" method="POST">
                    @csrf
                    <select name="status" class="w-full px-3 py-2 border rounded-lg mb-3">
                        <option value="available" {{ $item->status == 'available' ? 'selected' : '' }}>✅ متاحة</option>
                        <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>⏳ قيد الانتظار</option>
                        <option value="bartered" {{ $item->status == 'bartered' ? 'selected' : '' }}>🔄 تمت المقايضة</option>
                        <option value="expired" {{ $item->status == 'expired' ? 'selected' : '' }}>⏰ منتهية</option>
                        <option value="removed" {{ $item->status == 'removed' ? 'selected' : '' }}>🗑️ محذوفة</option>
                    </select>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                        تحديث الحالة
                    </button>
                </form>
            </div>
            
            <!-- Danger Zone -->
            <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                <h3 class="font-bold text-lg text-red-700 mb-4 flex items-center gap-2">
                    <span>⚠️</span> منطقة الخطر
                </h3>
                <button type="button" 
                        onclick="confirmDelete()"
                        class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">
                    🗑️ حذف السلعة نهائياً
                </button>
                <p class="text-xs text-red-600 mt-2">سيتم حذف السلعة وجميع الصور المرتبطة بها نهائياً</p>
            </div>
        </div>
    </div>
</div>

<form id="delete-form" action="{{ route('admin.items.destroy', $item) }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
function confirmDelete() {
    if (confirm('⚠️ تحذير! هل أنت متأكد من حذف هذه السلعة نهائياً؟ لا يمكن التراجع عن هذا الإجراء.')) {
        document.getElementById('delete-form').submit();
    }
}
</script>
@endsection