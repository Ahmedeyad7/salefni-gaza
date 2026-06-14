{{-- resources/views/admin/verifications/statistics.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إحصائيات التوثيق')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">📊 إحصائيات توثيق المستخدمين</h2>
                <p class="text-gray-500 text-sm mt-1">تحليلات وإحصائيات طلبات التوثيق</p>
            </div>
            <a href="{{ route('admin.verifications.index') }}" class="text-gray-500 hover:text-gray-700">
                ← العودة
            </a>
        </div>
    </div>
    
    <!-- Verification Rate -->
    <div class="bg-white rounded-xl shadow-md p-6 text-center">
        <h3 class="font-bold text-lg mb-4">📈 نسبة التوثيق</h3>
        <div class="relative w-48 h-48 mx-auto">
            <svg class="w-full h-full" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="45" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                <circle cx="50" cy="50" r="45" fill="none" stroke="#10b981" stroke-width="10"
                        stroke-dasharray="{{ $verificationRate * 2.83 }} 283"
                        stroke-dashoffset="0"
                        transform="rotate(-90 50 50)"/>
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $verificationRate }}%</div>
                    <div class="text-sm text-gray-500">نسبة التوثيق</div>
                </div>
            </div>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-4 max-w-md mx-auto">
            <div class="bg-green-50 rounded-lg p-3">
                <div class="text-2xl font-bold text-green-600">{{ number_format($verifiedUsers) }}</div>
                <div class="text-sm text-gray-500">مستخدم موثق</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-2xl font-bold text-gray-600">{{ number_format($totalUsers - $verifiedUsers) }}</div>
                <div class="text-sm text-gray-500">غير موثق</div>
            </div>
        </div>
    </div>
    
    <!-- Daily Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">📈 طلبات التوثيق اليومية (آخر 7 أيام)</h3>
        <canvas id="dailyChart" height="100"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dailyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($dailyStats, 'date')) !!},
            datasets: [
                {
                    label: 'قيد المراجعة',
                    data: {!! json_encode(array_column($dailyStats, 'pending')) !!},
                    backgroundColor: 'rgba(234, 179, 8, 0.5)',
                    borderColor: 'rgb(234, 179, 8)',
                    borderWidth: 1
                },
                {
                    label: 'موثقين',
                    data: {!! json_encode(array_column($dailyStats, 'verified')) !!},
                    backgroundColor: 'rgba(34, 197, 94, 0.5)',
                    borderColor: 'rgb(34, 197, 94)',
                    borderWidth: 1
                },
                {
                    label: 'مرفوضين',
                    data: {!! json_encode(array_column($dailyStats, 'rejected')) !!},
                    backgroundColor: 'rgba(239, 68, 68, 0.5)',
                    borderColor: 'rgb(239, 68, 68)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
@endsection