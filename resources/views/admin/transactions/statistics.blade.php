{{-- resources/views/admin/transactions/statistics.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إحصائيات المعاملات')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">📊 إحصائيات المعاملات</h2>
                <p class="text-gray-500 text-sm mt-1">تحليلات وإحصائيات معاملات النقاط</p>
            </div>
            <a href="{{ route('admin.transactions.index') }}" class="text-gray-500 hover:text-gray-700">← العودة</a>
        </div>
    </div>
    
    <!-- Daily Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">📈 المعاملات اليومية (آخر 7 أيام)</h3>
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
                        <th class="px-6 py-3 text-right">عدد المعاملات</th>
                        <th class="px-6 py-3 text-right">إجمالي النقاط</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($monthlyStats as $stat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 font-medium">{{ $stat['month'] }}</td>
                        <td class="px-6 py-3">{{ number_format($stat['count']) }}</td>
                        <td class="px-6 py-3 text-green-600 font-bold">{{ number_format($stat['points']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Top Users -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">🏆 أكثر المستخدمين نشاطاً في المعاملات</h3>
        </div>
        <div class="divide-y">
            @foreach($topUsers as $user)
            <div class="px-6 py-4 flex justify-between items-center hover:bg-gray-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->phone }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-blue-600">{{ number_format($user->total_transactions) }} معاملة</div>
                    <div class="text-sm text-green-600">{{ number_format($user->total_points) }} نقطة</div>
                </div>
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
            datasets: [
                {
                    label: 'عدد المعاملات',
                    data: {!! json_encode(array_column($dailyStats, 'count')) !!},
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                },
                {
                    label: 'إجمالي النقاط',
                    data: {!! json_encode(array_column($dailyStats, 'points')) !!},
                    borderColor: 'rgb(16, 185, 129)',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { title: { display: true, text: 'عدد المعاملات' } },
                y1: { position: 'right', title: { display: true, text: 'إجمالي النقاط' } }
            }
        }
    });
</script>
@endpush
@endsection