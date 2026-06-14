{{-- resources/views/admin/offers/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل العرض #' . $offer->id)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 text-white">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold">تفاصيل العرض #{{ $offer->id }}</h1>
                    <p class="text-blue-100 mt-1">عرض على سلعة "{{ $offer->item->name }}"</p>
                </div>
                <div class="flex gap-2">
                    @if($offer->status == 'pending')
                    <form action="{{ route('admin.offers.accept', $offer) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700" onclick="return confirm('قبول هذا العرض؟')">
                            ✅ قبول العرض
                        </button>
                    </form>
                    <form action="{{ route('admin.offers.reject', $offer) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700" onclick="return confirm('رفض هذا العرض؟')">
                            ❌ رفض العرض
                        </button>
                    </form>
                    @endif
                    <a href="{{ route('admin.offers.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                        ← العودة
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Two Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Column 1: Offer Details -->
        <div class="space-y-6">
            <!-- Offer Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>📋</span> معلومات العرض
                </h3>
                <div class="space-y-3">
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">رقم العرض:</span>
                        <span class="font-mono">#{{ $offer->id }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">الحالة:</span>
                        <span>
                            @if($offer->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⏳ معلق</span>
                            @elseif($offer->status == 'accepted')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ مقبول</span>
                            @elseif($offer->status == 'rejected')
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ مرفوض</span>
                            @elseif($offer->status == 'countered')
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">🔄 عرض مضاد</span>
                            @else
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⏰ منتهي</span>
                            @endif
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">تاريخ العرض:</span>
                        <span>{{ $offer->created_at->format('Y/m/d H:i:s') }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">تاريخ الرد:</span>
                        <span>{{ $offer->responded_at ? $offer->responded_at->format('Y/m/d H:i:s') : '—' }}</span>
                    </div>
                    @if($offer->expires_at)
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">تاريخ الانتهاء:</span>
                        <span>{{ $offer->expires_at->format('Y/m/d H:i:s') }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Offered Items Details -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>📦</span> تفاصيل العرض
                </h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="whitespace-pre-wrap">{{ $offer->offered_items_details }}</p>
                </div>
                @if($offer->offered_points)
                <div class="mt-4 bg-green-50 rounded-lg p-4">
                    <p class="text-green-800">
                        <span class="font-bold">💰 عرض بديل بالنقاط:</span>
                        {{ number_format($offer->offered_points) }} نقطة
                    </p>
                </div>
                @endif
            </div>
            
            <!-- Counter Offer Info -->
            @if($offer->counter_offer_details)
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <h3 class="font-bold text-lg text-blue-800 mb-2 flex items-center gap-2">
                    <span>🔄</span> عرض مضاد
                </h3>
                <p class="text-blue-700">{{ $offer->counter_offer_details }}</p>
                @if($offer->parent_offer_id)
                <div class="mt-3">
                    <a href="{{ route('admin.offers.show', $offer->parent_offer_id) }}" class="text-blue-600 hover:underline text-sm">
                        ← عرض العرض الأصلي
                    </a>
                </div>
                @endif
            </div>
            @endif
        </div>
        
        <!-- Column 2: Related Information -->
        <div class="space-y-6">
            <!-- Requester (Offered By) -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>👤</span> مقدم العرض
                </h3>
                <div class="flex items-center gap-4 mb-4">
                    <img src="{{ $offer->offeredByUser->avatar_url }}" class="w-16 h-16 rounded-full">
                    <div>
                        <p class="font-bold text-lg">{{ $offer->offeredByUser->name }}</p>
                        <p class="text-gray-500">{{ $offer->offeredByUser->phone }}</p>
                        <p class="text-sm text-gray-500">{{ $offer->offeredByUser->location_area }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3 border-t">
                    <div>
                        <span class="text-gray-500 text-sm">التقييم:</span>
                        <span>⭐ {{ number_format($offer->offeredByUser->rating_avg, 1) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">رصيد النقاط:</span>
                        <span class="text-green-600">{{ number_format($offer->offeredByUser->points_balance) }}</span>
                    </div>
                </div>
                <a href="{{ route('admin.users.show', $offer->offeredByUser) }}" class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                    عرض ملف المستخدم ←
                </a>
            </div>
            
            <!-- Item Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>🎁</span> السلعة المطلوبة
                </h3>
                <div class="flex gap-4">
                    @if($offer->item->first_image)
                    <img src="{{ Storage::url($offer->item->first_image) }}" class="w-20 h-20 object-cover rounded-lg">
                    @endif
                    <div class="flex-1">
                        <p class="font-bold">{{ $offer->item->name }}</p>
                        <p class="text-sm text-gray-500">{{ $offer->item->category->name ?? '' }}</p>
                        <p class="text-green-600 font-bold mt-1">{{ number_format($offer->item->requested_points) }} نقطة</p>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t">
                    <p class="text-sm text-gray-600">{{ Str::limit($offer->item->description, 150) }}</p>
                </div>
                <div class="mt-3 flex justify-between">
                    <span class="text-sm text-gray-500">صاحب السلعة: {{ $offer->item->seller->name }}</span>
                    <a href="{{ route('admin.items.show', $offer->item) }}" class="text-blue-600 hover:underline text-sm">
                        عرض السلعة ←
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Offers -->
    @if($relatedOffers->count() > 0)
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">🔄 عروض أخرى على نفس السلعة</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-right">مقدم العرض</th>
                        <th class="px-4 py-3 text-right">التفاصيل</th>
                        <th class="px-4 py-3 text-right">الحالة</th>
                        <th class="px-4 py-3 text-right">تاريخ العرض</th>
                        <th class="px-4 py-3 text-center"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($relatedOffers as $relOffer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <img src="{{ $relOffer->offeredByUser->avatar_url }}" class="w-6 h-6 rounded-full">
                                <span>{{ $relOffer->offeredByUser->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm">{{ Str::limit($relOffer->offered_items_details, 80) }}</td>
                        <td class="px-4 py-3">
                            @if($relOffer->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">معلق</span>
                            @elseif($relOffer->status == 'accepted')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">مقبول</span>
                            @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">مرفوض</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">{{ $relOffer->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.offers.show', $relOffer) }}" class="text-blue-600 hover:underline text-sm">عرض</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<script>
function confirmDelete() {
    if (confirm('⚠️ هل أنت متأكد من حذف هذا العرض نهائياً؟')) {
        document.getElementById('delete-form').submit();
    }
}
</script>

<form id="delete-form" action="{{ route('admin.offers.destroy', $offer) }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection