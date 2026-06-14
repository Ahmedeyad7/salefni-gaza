{{-- resources/views/admin/reports/statistics.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إحصائيات البلاغات')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">📊 إحصائيات البلاغات</h2>
                <p class="text-gray-500 text-sm mt-1">تحليلات وإحصائيات بلاغات المستخدمين</p>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="text-gray-500 hover:text-gray-700">
                ← العودة للبلاغات
            </a>
        </div>
    </div>
    
    <!-- Daily Stats Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">📈 البلاغات اليومية (آخر 7 أيام)</h3>
        <canvas id="dailyChart" height="100"></canvas>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Reported Items -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">🏆 أكثر السلع بلاغاً</h3>
            </div>
            <div class="divide-y">
                @forelse($topReportedItems as $item)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div>
                        <span class="font-medium">{{ $item->item->name }}</span>
                        <span class="text-xs text-gray-500 block">{{ $item->item->seller->name }}</span>
                    </div>
                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">{{ $item->total }} بلاغ</span>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">لا توجد بيانات</div>
                @endforelse
            </div>
        </div>
        
        <!-- Top Reporters -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">🏆 أكثر المستخدمين بلاغاً (النشاط)</h3>
            </div>
            <div class="divide-y">
                @forelse($topReporters as $reporter)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div class="flex items-center gap-2">
                        <img src="{{ $reporter->reportedBy->avatar_url }}" class="w-8 h-8 rounded-full">
                        <div>
                            <span class="font-medium">{{ $reporter->reportedBy->name }}</span>
                            <span class="text-xs text-gray-500 block">{{ $reporter->reportedBy->phone }}</span>
                        </div>
                    </div>
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">{{ $reporter->total }} بلاغ</span>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">لا توجد بيانات</div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Average Resolution Time -->
    <div class="bg-white rounded-xl shadow-md p-6 text-center">
        <h3 class="font-bold text-lg mb-2">⏱️ متوسط وقت معالجة البلاغ</h3>
        <div class="text-4xl font-bold text-blue-600">
            {{ number_format($avgResolutionTime->avg_hours ?? 0, 1) }}
        </div>
        <div class="text-sm text-gray-500">ساعة</div>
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
                label: 'عدد البلاغات',
                data: {!! json_encode(array_column($dailyStats, 'count')) !!},
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endpush
@endsection