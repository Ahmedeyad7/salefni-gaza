{{-- resources/views/admin/disputes/statistics.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إحصائيات النزاعات')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">📊 إحصائيات النزاعات</h2>
                <p class="text-gray-500 text-sm mt-1">تحليلات وإحصائيات نزاعات المستخدمين</p>
            </div>
            <a href="{{ route('admin.disputes.index') }}" class="text-gray-500 hover:text-gray-700">← العودة</a>
        </div>
    </div>
    
    <!-- Daily Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">📈 النزاعات اليومية (آخر 7 أيام)</h3>
        <canvas id="dailyChart" height="100"></canvas>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Reasons -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4">📋 أكثر أسباب النزاعات شيوعاً</h3>
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>📦 لم أستلم السلعة</span>
                        <span>{{ number_format($topReasons['item_not_received']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $max = max($topReasons); $percent = $max > 0 ? ($topReasons['item_not_received'] / $max) * 100 : 0; @endphp
                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>📝 غير مطابقة للوصف</span>
                        <span>{{ number_format($topReasons['item_not_as_described']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $percent = $max > 0 ? ($topReasons['item_not_as_described'] / $max) * 100 : 0; @endphp
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>❌ سلعة خاطئة</span>
                        <span>{{ number_format($topReasons['wrong_item']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $percent = $max > 0 ? ($topReasons['wrong_item'] / $max) * 100 : 0; @endphp
                        <div class="bg-orange-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>🎭 احتيال</span>
                        <span>{{ number_format($topReasons['fraud']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $percent = $max > 0 ? ($topReasons['fraud'] / $max) * 100 : 0; @endphp
                        <div class="bg-red-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>❓ سبب آخر</span>
                        <span>{{ number_format($topReasons['other']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php $percent = $max > 0 ? ($topReasons['other'] / $max) * 100 : 0; @endphp
                        <div class="bg-gray-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Avg Resolution Time -->
        <div class="bg-white rounded-xl shadow-md p-6 text-center">
            <h3 class="font-bold text-lg mb-2">⏱️ متوسط وقت حل النزاع</h3>
            <div class="text-4xl font-bold text-blue-600">
                {{ number_format($avgResolutionTime->avg_hours ?? 0, 1) }}
            </div>
            <div class="text-sm text-gray-500">ساعة</div>
        </div>
    </div>
    
    <!-- Top Users Involved -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">👥 أكثر المستخدمين تورطاً في نزاعات</h3>
        </div>
        <div class="divide-y">
            @foreach($topUsers as $user)
            <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->phone }}</p>
                    </div>
                </div>
                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">{{ $user->total }} نزاع</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dailyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($dailyStats, 'date')) !!},
            datasets: [{
                label: 'عدد النزاعات',
                data: {!! json_encode(array_column($dailyStats, 'count')) !!},
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
@endsection