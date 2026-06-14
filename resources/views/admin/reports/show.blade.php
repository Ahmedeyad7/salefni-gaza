{{-- resources/views/admin/reports/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل البلاغ #' . $report->id)

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-red-600 to-orange-600 px-6 py-6 text-white">
                <div class="flex justify-between items-start flex-wrap gap-4">
                    <div>
                        <h1 class="text-2xl font-bold">تفاصيل البلاغ #{{ $report->id }}</h1>
                        <p class="text-red-100 mt-1">بلاغ على سلعة "{{ $report->item->name }}"</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.reports.index') }}"
                            class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                            ← العودة
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content - Report Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Report Info -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <span>📋</span> معلومات البلاغ
                    </h3>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-2 py-2 border-b">
                            <span class="text-gray-500">رقم البلاغ:</span>
                            <span class="font-mono">#{{ $report->id }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 py-2 border-b">
                            <span class="text-gray-500">سبب البلاغ:</span>
                            <span>
                                @if ($report->reason == 'duplicate')
                                    🔄 منشور مكرر
                                @elseif($report->reason == 'prohibited_item')
                                    🚫 سلعة ممنوعة
                                @elseif($report->reason == 'fake_item')
                                    🎭 سلعة مزيفة
                                @elseif($report->reason == 'misleading')
                                    📝 وصف مضلل
                                @else
                                    ❓ سبب آخر
                                @endif
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 py-2 border-b">
                            <span class="text-gray-500">الوصف التفصيلي:</span>
                            <span class="text-gray-700">{{ $report->description }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 py-2 border-b">
                            <span class="text-gray-500">الحالة الحالية:</span>
                            <span>
                                @if ($report->status == 'pending')
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">⏳ قيد
                                        المراجعة</span>
                                @elseif($report->status == 'reviewed')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">📋 تمت
                                        المراجعة</span>
                                @elseif($report->status == 'dismissed')
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">❌ مرفوض</span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ تم اتخاذ
                                        إجراء</span>
                                @endif
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 py-2 border-b">
                            <span class="text-gray-500">تاريخ البلاغ:</span>
                            <span>{{ $report->created_at->format('Y/m/d H:i:s') }}</span>
                        </div>
                        @if ($report->reviewed_at)
                            <div class="grid grid-cols-2 gap-2 py-2 border-b">
                                <span class="text-gray-500">تاريخ المراجعة:</span>
                                <span>{{ $report->reviewed_at->format('Y/m/d H:i:s') }}</span>
                            </div>
                        @endif
                        @if ($report->action_taken)
                            <div class="grid grid-cols-2 gap-2 py-2 border-b">
                                <span class="text-gray-500">الإجراء المتخذ:</span>
                                <span class="text-green-600">{{ $report->action_taken }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Other Reports on Same Item -->
                @if ($otherReports->count() > 0)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="px-6 py-4 border-b bg-gray-50">
                            <h3 class="font-bold text-lg">⚠️ بلاغات أخرى على نفس السلعة</h3>
                        </div>
                        <div class="divide-y">
                            @foreach ($otherReports as $other)
                                <div class="px-6 py-3 flex justify-between items-center hover:bg-gray-50">
                                    <div>
                                        <p class="font-medium">بلاغ #{{ $other->id }}</p>
                                        <p class="text-sm text-gray-500">بواسطة: {{ $other->reportedBy->name }}</p>
                                    </div>
                                    <div>
                                        @if ($other->reason == 'duplicate')
                                            <span
                                                class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">مكرر</span>
                                        @elseif($other->reason == 'prohibited_item')
                                            <span
                                                class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">ممنوع</span>
                                        @elseif($other->reason == 'fake_item')
                                            <span
                                                class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">مزيف</span>
                                        @else
                                            <span
                                                class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">أخرى</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('admin.reports.show', $other) }}"
                                        class="text-blue-600 hover:underline text-sm">عرض</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Item Info -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <span>🎁</span> معلومات السلعة
                    </h3>
                    <div class="flex gap-4 mb-4">
                        @if ($report->item->first_image)
                            <img src="{{ Storage::url($report->item->first_image) }}"
                                class="w-20 h-20 object-cover rounded-lg">
                        @endif
                        <div>
                            <p class="font-bold">{{ $report->item->name }}</p>
                            <p class="text-sm text-gray-500">{{ $report->item->category->name ?? '' }}</p>
                            <p class="text-green-600">{{ number_format($report->item->requested_points) }} نقطة</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-500">حالة السلعة:</span>
                            <span>
                                @if ($report->item->status == 'available')
                                    <span class="text-green-600">متاحة</span>
                                @elseif($report->item->status == 'bartered')
                                    <span class="text-blue-600">تمت المقايضة</span>
                                @elseif($report->item->status == 'removed')
                                    <span class="text-red-600">محذوفة</span>
                                @else
                                    <span>{{ $report->item->status }}</span>
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">عدد العروض:</span>
                            <span>{{ $report->item->offers_count }}</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.items.show', $report->item) }}"
                        class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                        عرض تفاصيل السلعة →
                    </a>
                </div>

                <!-- Reporter Info -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <span>👤</span> مقدم البلاغ
                    </h3>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ $report->reportedBy->avatar_url }}" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-medium">{{ $report->reportedBy->name }}</p>
                            <p class="text-sm text-gray-500">{{ $report->reportedBy->phone }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.show', $report->reportedBy) }}"
                        class="block text-center text-blue-600 hover:underline text-sm">
                        عرض ملف المستخدم ←
                    </a>
                </div>

                <!-- Seller Info -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <span>🏪</span> صاحب السلعة
                    </h3>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ $report->item->seller->avatar_url }}" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-medium">{{ $report->item->seller->name }}</p>
                            <p class="text-sm text-gray-500">{{ $report->item->seller->phone }}</p>
                            @if ($report->item->seller->is_banned)
                                <span class="text-red-600 text-xs">⛔ محظور</span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('admin.users.show', $report->item->seller) }}"
                        class="block text-center text-blue-600 hover:underline text-sm">
                        عرض ملف المستخدم ←
                    </a>
                </div>
            </div>
        </div>

        <!-- Review Form -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                <span>⚙️</span> مراجعة البلاغ واتخاذ إجراء
            </h3>

            <form action="{{ route('admin.reports.review', $report) }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-1">تغيير الحالة</label>
                        <select name="status" id="status" class="w-full px-4 py-2 border rounded-lg" required>
                            <option value="reviewed" {{ $report->status == 'reviewed' ? 'selected' : '' }}>📋 تمت المراجعة
                                - لم يتم اتخاذ إجراء</option>
                            <option value="dismissed" {{ $report->status == 'dismissed' ? 'selected' : '' }}>❌ رفض البلاغ -
                                البلاغ غير صحيح</option>
                            <option value="action_taken" {{ $report->status == 'action_taken' ? 'selected' : '' }}>✅ تم
                                اتخاذ إجراء - البلاغ صحيح</option>
                        </select>
                    </div>

                    <div id="action_div" style="display: {{ $report->status == 'action_taken' ? 'block' : 'none' }}">
                        <label class="block text-sm font-medium mb-1">الإجراء المتخذ</label>
                        <select name="action_taken" class="w-full px-4 py-2 border rounded-lg">
                            <option value="">اختر الإجراء</option>
                            <option value="remove_item" {{ $report->action_taken == 'remove_item' ? 'selected' : '' }}>🗑️
                                حذف السلعة نهائياً</option>
                            <option value="hide_item" {{ $report->action_taken == 'hide_item' ? 'selected' : '' }}>👁️
                                إخفاء السلعة (تعليق)</option>
                            <option value="warn_seller" {{ $report->action_taken == 'warn_seller' ? 'selected' : '' }}>⚠️
                                تحذير البائع</option>
                            <option value="ban_seller" {{ $report->action_taken == 'ban_seller' ? 'selected' : '' }}>⛔ حظر
                                البائع</option>
                            <option value="nothing" {{ $report->action_taken == 'nothing' ? 'selected' : '' }}>📝 تسجيل
                                بلاغ فقط</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">ملاحظات (اختياري)</label>
                        <textarea name="notes" rows="3" class="w-full px-4 py-2 border rounded-lg"
                            placeholder="أي ملاحظات إضافية..."></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    @if ($report->status == 'pending')
                        <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg hover:bg-blue-700">
                            ✅ تأكيد المراجعة
                        </button>
                    @else
                        <button type="submit" class="bg-yellow-600 text-white px-8 py-2 rounded-lg hover:bg-yellow-700">
                            🔄 تحديث المراجعة
                        </button>
                    @endif
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.reports.edit', $report) }}"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        ✏️ تعديل البلاغ
                    </a>
                    <a href="{{ route('admin.reports.index') }}"
                        class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                        ← العودة
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const statusSelect = document.getElementById('status');
        const actionDiv = document.getElementById('action_div');

        statusSelect.addEventListener('change', function() {
            if (this.value === 'action_taken') {
                actionDiv.style.display = 'block';
            } else {
                actionDiv.style.display = 'none';
            }
        });
    </script>
@endsection
