@extends('admin.layouts.app')

@section('title', 'الرئيسية')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">مرحباً {{ auth()->user()->name }} 👋</h1>
                <p class="mt-1 opacity-90">أهلاً بك في لوحة تحكم سلفني</p>
            </div>
            <div class="text-center bg-white bg-opacity-20 rounded-lg px-4 py-2">
                <div class="text-xl font-bold">{{ now()->format('Y/m/d') }}</div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">المستخدمين</p>
                    <p class="text-3xl font-bold">{{ number_format($stats['total_users']) }}</p>
                    <p class="text-sm text-purple-600 mt-1">👑 {{ $stats['total_admins'] }} مدير</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3 text-2xl">👥</div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-blue-600 text-sm hover:underline mt-3 inline-block">عرض الكل →</a>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">السلع المتاحة</p>
                    <p class="text-3xl font-bold">{{ number_format($stats['active_items']) }}</p>
                    <p class="text-sm text-gray-500 mt-1">من أصل {{ $stats['total_items'] }} سلعة</p>
                </div>
                <div class="bg-green-100 rounded-full p-3 text-2xl">📦</div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">العروض المعلقة</p>
                    <p class="text-3xl font-bold {{ $stats['pending_offers'] > 0 ? 'text-yellow-600' : '' }}">
                        {{ number_format($stats['pending_offers']) }}
                    </p>
                    <p class="text-sm text-gray-500 mt-1">إجمالي العروض {{ $stats['total_offers'] }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3 text-2xl">🔄</div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">النقاط المتداولة</p>
                    <p class="text-3xl font-bold">{{ number_format($stats['total_points']) }}</p>
                    <p class="text-sm text-gray-500 mt-1">نقطة في النظام</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3 text-2xl">💰</div>
            </div>
        </div>
    </div>
    
    <!-- Second Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Pending Issues -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4 flex items-center">
                <span class="ml-2">⚠️</span> 
                بحاجة إلى متابعة
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                    <span>نزاعات مفتوحة</span>
                    <span class="font-bold text-red-600">{{ $stats['open_disputes'] }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                    <span>بلاغات pending</span>
                    <span class="font-bold text-yellow-600">{{ $stats['pending_reports'] }}</span>
                </div>
            </div>
        </div>
        
        <!-- Top Users -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4">🏆 أغنى المستخدمين بالنقاط</h3>
            <div class="space-y-3">
                @foreach($topUsers as $index => $user)
                <div class="flex items-center justify-between p-2 {{ $index % 2 == 0 ? 'bg-gray-50' : '' }} rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full {{ $index == 0 ? 'bg-yellow-500' : ($index == 1 ? 'bg-gray-400' : ($index == 2 ? 'bg-amber-600' : 'bg-gray-300')) }} text-white text-xs flex items-center justify-center">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <span class="font-medium">{{ $user->name }}</span>
                            @if($user->is_admin)
                            <span class="text-xs text-purple-600 mr-2">(مدير)</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-green-600 font-bold">{{ number_format($user->points_balance) }} نقطة</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Recent Users Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b flex justify-between items-center">
            <h3 class="font-bold text-lg">📋 أحدث المستخدمين</h3>
            <a href="{{ route('admin.users.index') }}" class="text-blue-600 text-sm hover:underline">عرض الكل →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">الاسم</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">رقم الهاتف</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">النقاط</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">النوع</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500">تاريخ التسجيل</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($recentUsers as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">{{ $user->name }}</td>
                        <td class="px-6 py-4 font-mono text-sm">{{ $user->phone }}</td>
                        <td class="px-6 py-4 text-green-600 font-bold">{{ number_format($user->points_balance) }}</td>
                        <td class="px-6 py-4">
                            @if($user->is_admin)
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">👑 مدير</span>
                            @else
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">👤 مستخدم</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:underline text-sm">عرض</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection