{{-- resources/views/admin/offers/statistics.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إحصائيات العروض')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">📊 إحصائيات العروض</h2>
                <p class="text-gray-500 text-sm mt-1">تحليلات وإحصائيات عروض المقايضة</p>
            </div>
            <a href="{{ route('admin.offers.index') }}" class="text-gray-500 hover:text-gray-700">
                ← العودة للعروض
            </a>
        </div>
    </div>
    
    <!-- Time Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6 text-center">
            <div class="text-4xl mb-2">📅</div>
            <div class="text-3xl font-bold text-blue-600">{{ number_format($stats['daily']) }}</div>
            <div class="text-sm text-gray-500">عروض اليوم</div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 text-center">
            <div class="text-4xl mb-2">📆</div>
            <div class="text-3xl font-bold text-green-600">{{ number_format($stats['weekly']) }}</div>
            <div class="text-sm text-gray-500">عروض هذا الأسبوع</div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 text-center">
            <div class="text-4xl mb-2">📊</div>
            <div class="text-3xl font-bold text-purple-600">{{ number_format($stats['monthly']) }}</div>
            <div class="text-sm text-gray-500">عروض هذا الشهر</div>
        </div>
    </div>
    
    <!-- Status Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4">📊 توزيع العروض حسب الحالة</h3>
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>⏳ معلقة</span>
                        <span>{{ number_format($stats['by_status']['pending']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $total = array_sum($stats['by_status']); $pendingPercent = $total > 0 ? ($stats['by_status']['pending'] / $total) * 100 : 0; @endphp
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $pendingPercent }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>✅ مقبولة</span>
                        <span>{{ number_format($stats['by_status']['accepted']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $acceptedPercent = $total > 0 ? ($stats['by_status']['accepted'] / $total) * 100 : 0; @endphp
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $acceptedPercent }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>❌ مرفوضة</span>
                        <span>{{ number_format($stats['by_status']['rejected']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $rejectedPercent = $total > 0 ? ($stats['by_status']['rejected'] / $total) * 100 : 0; @endphp
                        <div class="bg-red-500 h-2 rounded-full" style="width: {{ $rejectedPercent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Summary -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4">📈 ملخص سريع</h3>
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-500">إجمالي العروض:</span>
                    <span class="font-bold">{{ number_format(array_sum($stats['by_status'])) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-500">نسبة القبول:</span>
                    <span class="text-green-600">
                        @php $acceptanceRate = $total > 0 ? round(($stats['by_status']['accepted'] / $total) * 100, 1) : 0; @endphp
                        {{ $acceptanceRate }}%
                    </span>
                </div>
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-500">نسبة الرفض:</span>
                    <span class="text-red-600">
                        @php $rejectionRate = $total > 0 ? round(($stats['by_status']['rejected'] / $total) * 100, 1) : 0; @endphp
                        {{ $rejectionRate }}%
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Items -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">🏆 أكثر السلع طلباً</h3>
            </div>
            <div class="divide-y">
                @foreach($stats['top_items'] as $item)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div>
                        <span class="font-medium">{{ $item->item->name }}</span>
                        <span class="text-xs text-gray-500 block">{{ $item->item->category->name ?? '' }}</span>
                    </div>
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">{{ $item->total }} عرض</span>
                </div>
                @endforeach
                @if($stats['top_items']->isEmpty())
                <div class="px-6 py-8 text-center text-gray-500">لا توجد بيانات</div>
                @endif
            </div>
        </div>
        
        <!-- Top Users -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">🏆 أكثر المستخدمين نشاطاً في التقديم</h3>
            </div>
            <div class="divide-y">
                @foreach($stats['top_users'] as $user)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div class="flex items-center gap-2">
                        <img src="{{ $user->offeredByUser->avatar_url }}" class="w-8 h-8 rounded-full">
                        <div>
                            <span class="font-medium">{{ $user->offeredByUser->name }}</span>
                            <span class="text-xs text-gray-500 block">{{ $user->offeredByUser->phone }}</span>
                        </div>
                    </div>
                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">{{ $user->total }} عرض</span>
                </div>
                @endforeach
                @if($stats['top_users']->isEmpty())
                <div class="px-6 py-8 text-center text-gray-500">لا توجد بيانات</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection