{{-- resources/views/admin/disputes/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'النزاعات')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-gray-800">{{ number_format($stats['total']) }}</div>
            <div class="text-sm text-gray-500">إجمالي النزاعات</div>
        </div>
        <div class="bg-red-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-red-600">{{ number_format($stats['open']) }}</div>
            <div class="text-sm text-red-600">🔴 مفتوحة</div>
        </div>
        <div class="bg-yellow-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['under_review']) }}</div>
            <div class="text-sm text-yellow-600">🟡 قيد المراجعة</div>
        </div>
        <div class="bg-green-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['resolved']) }}</div>
            <div class="text-sm text-green-600">🟢 تم الحل</div>
        </div>
        <div class="bg-gray-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-gray-600">{{ number_format($stats['closed']) }}</div>
            <div class="text-sm text-gray-600">⚫ مغلقة</div>
        </div>
    </div>
    
    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">⚖️ إدارة النزاعات</h2>
                <p class="text-gray-500 text-sm mt-1">إدارة وحل نزاعات المستخدمين</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.disputes.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    + إضافة نزاع جديد
                </a>
                <a href="{{ route('admin.disputes.statistics') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    📊 إحصائيات
                </a>
                <a href="{{ route('admin.disputes.export') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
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
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <select name="status" class="px-4 py-2 border rounded-lg">
                        <option value="">📊 كل الحالات</option>
                        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>🔴 مفتوحة</option>
                        <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>🟡 قيد المراجعة</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>🟢 تم الحل</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>⚫ مغلقة</option>
                    </select>
                </div>
                <div>
                    <select name="reason" class="px-4 py-2 border rounded-lg">
                        <option value="">📋 كل الأسباب</option>
                        <option value="item_not_received" {{ request('reason') == 'item_not_received' ? 'selected' : '' }}>📦 لم أستلم السلعة</option>
                        <option value="item_not_as_described" {{ request('reason') == 'item_not_as_described' ? 'selected' : '' }}>📝 غير مطابقة للوصف</option>
                        <option value="wrong_item" {{ request('reason') == 'wrong_item' ? 'selected' : '' }}>❌ سلعة خاطئة</option>
                        <option value="fraud" {{ request('reason') == 'fraud' ? 'selected' : '' }}>🎭 احتيال</option>
                        <option value="other" {{ request('reason') == 'other' ? 'selected' : '' }}>❓ سبب آخر</option>
                    </select>
                </div>
                <div>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" placeholder="من تاريخ"
                           class="px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" placeholder="إلى تاريخ"
                           class="px-4 py-2 border rounded-lg">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    فلترة
                </button>
                @if(request()->anyFilled(['search', 'status', 'reason', 'date_from', 'date_to']))
                <a href="{{ route('admin.disputes.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    إلغاء الفلتر
                </a>
                @endif
            </form>
        </div>
        
        <!-- Disputes Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">#ID</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">المعاملة</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">مقدم النزاع</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">السبب</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الوصف</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الحالة</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">القرار</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">تاريخ النزاع</th>
                        <th class="px-4 py-4 text-center text-xs font-bold text-gray-600">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($disputes as $dispute)
                <tr class="hover:bg-gray-50 transition {{ $dispute->status == 'open' ? 'bg-red-50' : ($dispute->status == 'under_review' ? 'bg-yellow-50' : '') }}">
                    <td class="px-4 py-4 text-sm font-mono">#{{ $dispute->id }}</td>
                    <td class="px-4 py-4">
                        <span class="font-mono text-sm">#TRX-{{ $dispute->transaction_id }}</span>
                        <p class="text-xs text-gray-500">{{ $dispute->transaction->fromUser->name }} ↔ {{ $dispute->transaction->toUser->name }}</p>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $dispute->reportedBy->avatar_url }}" class="w-8 h-8 rounded-full">
                            <div>
                                <p class="font-medium">{{ $dispute->reportedBy->name }}</p>
                                <p class="text-xs text-gray-500">{{ $dispute->reportedBy->phone }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        @if($dispute->reason == 'item_not_received')
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">📦 لم أستلم السلعة</span>
                        @elseif($dispute->reason == 'item_not_as_described')
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">📝 غير مطابقة للوصف</span>
                        @elseif($dispute->reason == 'wrong_item')
                        <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs">❌ سلعة خاطئة</span>
                        @elseif($dispute->reason == 'fraud')
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">🎭 احتيال</span>
                        @else
                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">❓ سبب آخر</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 max-w-xs">
                        <p class="text-sm line-clamp-2">{{ Str::limit($dispute->description, 60) }}</p>
                    </td>
                    <td class="px-4 py-4">
                        @if($dispute->status == 'open')
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">🔴 مفتوحة</span>
                        @elseif($dispute->status == 'under_review')
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">🟡 قيد المراجعة</span>
                        @elseif($dispute->status == 'resolved')
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">🟢 تم الحل</span>
                        @else
                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⚫ مغلقة</span>
                        @endif
                    </td>
                    <td class="px-4 py-4">
                        @if($dispute->resolution)
                        <span class="text-sm">{{ $dispute->resolution_text }}</span>
                        @else
                        <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm">
                        {{ $dispute->created_at->format('Y/m/d') }}
                        <br>
                        <span class="text-xs text-gray-400">{{ $dispute->created_at->diffForHumans() }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.disputes.show', $dispute) }}" 
                               class="text-blue-600 hover:text-blue-800" title="عرض التفاصيل">
                                👁️
                            </a>
                            <a href="{{ route('admin.disputes.edit', $dispute) }} "
                               class="text-green-600 hover:text-green-800" title="تعديل">
                                ✏️
                            </a>
                            @if($dispute->status == 'open')
                            <span class="text-orange-600 animate-pulse" title="بانتظار الحل">⚠️</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">⚖️</div>
                        <p>لا توجد نزاعات</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t bg-white rounded-xl shadow-md">
        {{ $disputes->appends(request()->query())->links() }}
    </div>
</div>
@endsection