{{-- resources/views/admin/reports/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'البلاغات')

@section('content')
    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-white rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-gray-800">{{ number_format($stats['total']) }}</div>
                <div class="text-sm text-gray-500">إجمالي البلاغات</div>
            </div>
            <div class="bg-red-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-red-600">{{ number_format($stats['pending']) }}</div>
                <div class="text-sm text-red-600">⏳ قيد المراجعة</div>
            </div>
            <div class="bg-yellow-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['reviewed']) }}</div>
                <div class="text-sm text-yellow-600">📋 تمت المراجعة</div>
            </div>
            <div class="bg-gray-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-gray-600">{{ number_format($stats['dismissed']) }}</div>
                <div class="text-sm text-gray-600">❌ مرفوضة</div>
            </div>
            <div class="bg-green-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-green-600">{{ number_format($stats['action_taken']) }}</div>
                <div class="text-sm text-green-600">✅ تم اتخاذ إجراء</div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">📢 إدارة البلاغات</h2>
                    <p class="text-gray-500 text-sm mt-1">مراجعة وإدارة بلاغات المستخدمين على السلع المخالفة</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.reports.create') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        ➕ إضافة بلاغ
                    </a>
                    <a href="{{ route('admin.reports.statistics') }}"
                        class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                        📊 إحصائيات
                    </a>
                    <a href="{{ route('admin.reports.export') }}"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        📥 تصدير CSV
                    </a>
                </div>
            </div>

            <!-- Filters -->
            <div class="px-6 py-4 border-b bg-gray-50">
                <form method="GET" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <input type="text" name="search" placeholder="🔍 بحث باسم السلعة أو المبلغ..."
                            value="{{ request('search') }}"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <select name="status" class="px-4 py-2 border rounded-lg">
                            <option value="">📊 كل الحالات</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ قيد المراجعة
                            </option>
                            <option value="reviewed" {{ request('status') == 'reviewed' ? 'selected' : '' }}>📋 تمت
                                المراجعة</option>
                            <option value="dismissed" {{ request('status') == 'dismissed' ? 'selected' : '' }}>❌ مرفوضة
                            </option>
                            <option value="action_taken" {{ request('status') == 'action_taken' ? 'selected' : '' }}>✅ تم
                                اتخاذ إجراء</option>
                        </select>
                    </div>
                    <div>
                        <select name="reason" class="px-4 py-2 border rounded-lg">
                            <option value="">📋 كل الأسباب</option>
                            <option value="duplicate" {{ request('reason') == 'duplicate' ? 'selected' : '' }}>🔄 منشور
                                مكرر</option>
                            <option value="prohibited_item" {{ request('reason') == 'prohibited_item' ? 'selected' : '' }}>
                                🚫 سلعة ممنوعة</option>
                            <option value="fake_item" {{ request('reason') == 'fake_item' ? 'selected' : '' }}>🎭 سلعة
                                مزيفة</option>
                            <option value="misleading" {{ request('reason') == 'misleading' ? 'selected' : '' }}>📝 وصف
                                مضلل</option>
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
                    @if (request()->anyFilled(['search', 'status', 'reason', 'date_from', 'date_to']))
                        <a href="{{ route('admin.reports.index') }}"
                            class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                            إلغاء الفلتر
                        </a>
                    @endif
                </form>
            </div>

            <!-- Reports Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">#ID</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">السلعة</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">صاحب السلعة</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">المبلغ</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">سبب البلاغ</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الوصف</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الحالة</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">تاريخ البلاغ</th>
                            <th class="px-4 py-4 text-center text-xs font-bold text-gray-600">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($reports as $report)
                            <tr class="hover:bg-gray-50 transition {{ $report->status == 'pending' ? 'bg-red-50' : '' }}">
                                <td class="px-4 py-4 text-sm font-mono">#{{ $report->id }}</td>
                                <td class="px-4 py-4">
                                    <div>
                                        <p class="font-medium">{{ $report->item->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $report->item->category->name ?? '' }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $report->item->seller->avatar_url }}" class="w-6 h-6 rounded-full">
                                        <span class="text-sm">{{ $report->item->seller->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $report->reportedBy->avatar_url }}" class="w-6 h-6 rounded-full">
                                        <span class="text-sm">{{ $report->reportedBy->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    @if ($report->reason == 'duplicate')
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">🔄 منشور
                                            مكرر</span>
                                    @elseif($report->reason == 'prohibited_item')
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">🚫 سلعة
                                            ممنوعة</span>
                                    @elseif($report->reason == 'fake_item')
                                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">🎭 سلعة
                                            مزيفة</span>
                                    @elseif($report->reason == 'misleading')
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">📝 وصف
                                            مضلل</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">❓ سبب
                                            آخر</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 max-w-xs">
                                    <p class="text-sm line-clamp-2">{{ Str::limit($report->description, 60) }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    @if ($report->status == 'pending')
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">⏳ قيد
                                            المراجعة</span>
                                    @elseif($report->status == 'reviewed')
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">📋 تمت
                                            المراجعة</span>
                                    @elseif($report->status == 'dismissed')
                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">❌
                                            مرفوض</span>
                                    @else
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ تم اتخاذ
                                            إجراء</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm">
                                    {{ $report->created_at->format('Y/m/d') }}
                                    <br>
                                    <span class="text-xs text-gray-400">{{ $report->created_at->diffForHumans() }}</span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.reports.show', $report) }}"
                                            class="text-blue-600 hover:text-blue-800" title="مراجعة">
                                            👁️
                                        </a>
                                        @if ($report->status == 'pending')
                                            <span class="text-orange-600 animate-pulse" title="بانتظار المراجعة">🔔</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                    <div class="text-6xl mb-4">📭</div>
                                    <p>لا توجد بلاغات</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t bg-white rounded-xl shadow-md">
                {{ $reports->appends(request()->query())->links() }}
            </div>
        </div>
    @endsection
