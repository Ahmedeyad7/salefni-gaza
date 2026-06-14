{{-- resources/views/admin/ratings/statistics.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إحصائيات التقييمات')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold">📊 إحصائيات التقييمات</h2>
            <a href="{{ route('admin.ratings.index') }}" class="text-gray-500">← العودة</a>
        </div>
    </div>
    
    <!-- Daily Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">📈 التقييمات اليومية (آخر 7 أيام)</h3>
        <canvas id="dailyChart" height="100"></canvas>
    </div>
    
    <!-- Monthly Stats -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">📅 إحصائيات شهرية</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-right">الشهر</th>
                        <th class="px-6 py-3 text-right">عدد التقييمات</th>
                        <th class="px-6 py-3 text-right">متوسط التقييم</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($monthlyStats as $stat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 font-medium">{{ $stat['month'] }}</td>
                        <td class="px-6 py-3">{{ number_format($stat['count']) }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-2">
                                <span class="text-yellow-500">⭐</span>
                                <span>{{ number_format($stat['avg'], 1) }}</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Users -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">🏆 أفضل المستخدمين تقييماً</h3>
            </div>
            <div class="divide-y">
                @foreach($topUsers as $user)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <img src="{{ $user->avatar_url }}" class="w-8 h-8 rounded-full">
                        <span>{{ $user->name }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-yellow-500">⭐</span>
                        <span class="font-bold">{{ number_format($user->rating_avg, 1) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Most Active Raters -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">🏆 أكثر المستخدمين تقييماً للآخرين</h3>
            </div>
            <div class="divide-y">
                @foreach($mostActiveRaters as $rater)
                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <img src="{{ $rater->rater->avatar_url }}" class="w-8 h-8 rounded-full">
                        <span>{{ $rater->rater->name }}</span>
                    </div>
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm">{{ $rater->total }} تقييم</span>
                </div>
                @endforeach
            </div>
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
                    label: 'عدد التقييمات',
                    data: {!! json_encode(array_column($dailyStats, 'count')) !!},
                    borderColor: 'rgb(59,130,246)',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                },
                {
                    label: 'متوسط التقييم',
                    data: {!! json_encode(array_column($dailyStats, 'avg_rating')) !!},
                    borderColor: 'rgb(234,179,8)',
                    backgroundColor: 'rgba(234,179,8,0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { title: { display: true, text: 'عدد التقييمات' } },
                y1: { position: 'right', title: { display: true, text: 'متوسط التقييم' }, min: 0, max: 5 }
            }
        }
    });
</script>
@endpush
@endsection