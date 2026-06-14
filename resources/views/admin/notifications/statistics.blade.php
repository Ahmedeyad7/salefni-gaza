{{-- resources/views/admin/notifications/statistics.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إحصائيات الإشعارات')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold">📊 إحصائيات الإشعارات</h2>
            <a href="{{ route('admin.notifications.index') }}" class="text-gray-500">← العودة</a>
        </div>
    </div>
    
    <!-- Daily Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">📈 الإشعارات اليومية (آخر 7 أيام)</h3>
        <canvas id="dailyChart" height="100"></canvas>
    </div>
    
    <!-- Top Users -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">🏆 أكثر المستخدمين تلقيًا للإشعارات</h3>
        </div>
        <div class="divide-y">
            @foreach($topUsers as $user)
            <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                <div class="flex items-center gap-3">
                    <img src="{{ $user->user->avatar_url }}" class="w-8 h-8 rounded-full">
                    <span>{{ $user->user->name }}</span>
                </div>
                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm">{{ $user->total }} إشعار</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($dailyStats, 'date')) !!},
            datasets: [
                {
                    label: 'إجمالي الإشعارات',
                    data: {!! json_encode(array_column($dailyStats, 'total')) !!},
                    borderColor: 'rgb(59,130,246)',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    tension: 0.4
                },
                {
                    label: 'غير مقروءة',
                    data: {!! json_encode(array_column($dailyStats, 'unread')) !!},
                    borderColor: 'rgb(234,179,8)',
                    backgroundColor: 'rgba(234,179,8,0.1)',
                    tension: 0.4
                }
            ]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush
@endsection