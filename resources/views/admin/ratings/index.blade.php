@extends('admin.layouts.app')

@section('title', 'التقييمات')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-gray-800">{{ number_format($stats['total']) }}</div>
            <div class="text-sm text-gray-500">إجمالي التقييمات</div>
        </div>
        <div class="bg-blue-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['average'], 1) }}</div>
            <div class="text-sm text-blue-600">⭐ متوسط التقييم</div>
        </div>
        <div class="bg-green-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['high']) }}</div>
            <div class="text-sm text-green-600">👍 تقييمات عالية</div>
        </div>
        <div class="bg-red-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-red-600">{{ number_format($stats['low']) }}</div>
            <div class="text-sm text-red-600">👎 تقييمات منخفضة</div>
        </div>
        <div class="bg-purple-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['avg_communication'], 1) }}</div>
            <div class="text-sm text-purple-600">💬 متوسط التواصل</div>
        </div>
        <div class="bg-orange-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-orange-600">{{ number_format($stats['avg_delivery'], 1) }}</div>
            <div class="text-sm text-orange-600">📦 متوسط التسليم</div>
        </div>
    </div>
    
    <!-- Rating Distribution -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-bold text-lg mb-4">📊 توزيع التقييمات</h3>
        <div class="space-y-2">
            @for($i = 5; $i >= 1; $i--)
            @php $percent = $stats['total'] > 0 ? ($stats['distribution'][$i] / $stats['total']) * 100 : 0; @endphp
            <div class="flex items-center gap-2">
                <div class="w-16 text-sm">{{ $i }} ★</div>
                <div class="flex-1 bg-gray-200 rounded-full h-6 overflow-hidden">
                    <div class="bg-yellow-500 h-full rounded-full flex items-center justify-end px-2 text-xs text-white" style="width: {{ $percent }}%">
                        @if($percent > 10) {{ number_format($percent, 1) }}% @endif
                    </div>
                </div>
                <div class="w-20 text-sm text-gray-500">{{ number_format($stats['distribution'][$i]) }}</div>
            </div>
            @endfor
        </div>
    </div>
    
    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">⭐ إدارة التقييمات</h2>
                <p class="text-gray-500 text-sm mt-1">مراقبة وإدارة تقييمات المستخدمين</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.ratings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    + إضافة تقييم
                </a>
                <a href="{{ route('admin.ratings.statistics') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    📊 إحصائيات
                </a>
                <a href="{{ route('admin.ratings.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    📥 تصدير CSV
                </a>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="px-6 py-4 border-b bg-gray-50">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" placeholder="🔍 بحث..." 
                           value="{{ request('search') }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <select name="rating_level" class="px-4 py-2 border rounded-lg">
                        <option value="">⭐ كل التقييمات</option>
                        <option value="high" {{ request('rating_level') == 'high' ? 'selected' : '' }}>👍 عالية (4-5)</option>
                        <option value="low" {{ request('rating_level') == 'low' ? 'selected' : '' }}>👎 منخفضة (1-2)</option>
                    </select>
                </div>
                <div>
                    <select name="rater_id" class="px-4 py-2 border rounded-lg">
                        <option value="">👤 المقيّم</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('rater_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="rated_id" class="px-4 py-2 border rounded-lg">
                        <option value="">👥 المُقيَّم</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('rated_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-4 py-2 border rounded-lg">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">فلترة</button>
                @if(request()->anyFilled(['search', 'rating_level', 'rater_id', 'rated_id', 'date_from', 'date_to']))
                <a href="{{ route('admin.ratings.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg">إلغاء</a>
                @endif
            </form>
        </div>
        
        <!-- Ratings Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-4 text-right">#ID</th>
                        <th class="px-4 py-4 text-right">المقيّم</th>
                        <th class="px-4 py-4 text-right">المُقيَّم</th>
                        <th class="px-4 py-4 text-right">المعاملة</th>
                        <th class="px-4 py-4 text-right">التقييم</th>
                        <th class="px-4 py-4 text-right">المتوسط</th>
                        <th class="px-4 py-4 text-right">التعليق</th>
                        <th class="px-4 py-4 text-right">التاريخ</th>
                        <th class="px-4 py-4 text-center">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($ratings as $rating)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 text-sm font-mono">#{{ $rating->id }}</td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $rating->rater->avatar_url }}" class="w-8 h-8 rounded-full">
                            <span>{{ $rating->rater->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $rating->rated->avatar_url }}" class="w-8 h-8 rounded-full">
                            <span>{{ $rating->rated->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <span class="font-mono text-sm">#TRX-{{ $rating->transaction_id }}</span>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex text-yellow-500">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $rating->rating)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <span class="font-bold text-blue-600">{{ number_format($rating->average_score, 1) }}</span>
                    </td>
                    <td class="px-4 py-4 max-w-xs">
                        <p class="text-sm text-gray-600 truncate">{{ Str::limit($rating->comment, 40) ?: '—' }}</p>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        {{ $rating->created_at->format('Y/m/d') }}
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.ratings.show', $rating) }}" class="text-blue-600 hover:text-blue-800">👁️</a>
                            <a href="{{ route('admin.ratings.edit', $rating) }}" class="text-green-600 hover:text-green-800">✏️</a>
                            <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST" class="inline"
                                  onsubmit="return confirm('حذف التقييم؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">⭐</div>
                        <p>لا توجد تقييمات</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t bg-white rounded-xl shadow-md">
        {{ $ratings->appends(request()->query())->links() }}
    </div>
</div>
@endsection