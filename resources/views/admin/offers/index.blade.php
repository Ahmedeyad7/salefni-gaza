{{-- resources/views/admin/offers/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'العروض')

@section('content')
    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-gray-800">{{ number_format($stats['total']) }}</div>
                <div class="text-sm text-gray-500">إجمالي العروض</div>
            </div>
            <div class="bg-yellow-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['pending']) }}</div>
                <div class="text-sm text-yellow-600">⏳ معلقة</div>
            </div>
            <div class="bg-green-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-green-600">{{ number_format($stats['accepted']) }}</div>
                <div class="text-sm text-green-600">✅ مقبولة</div>
            </div>
            <div class="bg-red-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-red-600">{{ number_format($stats['rejected']) }}</div>
                <div class="text-sm text-red-600">❌ مرفوضة</div>
            </div>
            <div class="bg-blue-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['countered']) }}</div>
                <div class="text-sm text-blue-600">🔄 عروض مضادة</div>
            </div>
            <div class="bg-gray-50 rounded-xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-gray-600">{{ number_format($stats['expired']) }}</div>
                <div class="text-sm text-gray-600">⏰ منتهية</div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">🔄 إدارة العروض</h2>
                    <p class="text-gray-500 text-sm mt-1">مراقبة وإدارة جميع عروض المقايضة في المنصة</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.offers.statistics') }}"
                        class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                        📊 إحصائيات
                    </a>
                    <a href="{{ route('admin.offers.create') }}"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        + إضافة عرض جديد
                    </a>
                    <a href="{{ route('admin.offers.export') }}"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        📥 تصدير CSV
                    </a>
                </div>
            </div>

            <!-- Filters -->
            <div class="px-6 py-4 border-b bg-gray-50">
                <form method="GET" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <input type="text" name="search" placeholder="🔍 بحث باسم السلعة أو مقدم العرض..."
                            value="{{ request('search') }}"
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <select name="status" class="px-4 py-2 border rounded-lg">
                            <option value="">📊 كل الحالات</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ معلقة</option>
                            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>✅ مقبولة
                            </option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ مرفوضة
                            </option>
                            <option value="countered" {{ request('status') == 'countered' ? 'selected' : '' }}>🔄 عروض
                                مضادة</option>
                            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>⏰ منتهية
                            </option>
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
                    @if (request()->anyFilled(['search', 'status', 'date_from', 'date_to']))
                        <a href="{{ route('admin.offers.index') }}"
                            class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                            إلغاء الفلتر
                        </a>
                    @endif
                </form>
            </div>

            <!-- Offers Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">#ID</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">مقدم العرض</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">السلعة المطلوبة</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">صاحب السلعة</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">تفاصيل العرض</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">نقاط بديلة</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الحالة</th>
                            <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">تاريخ العرض</th>
                            <th class="px-4 py-4 text-center text-xs font-bold text-gray-600">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($offers as $offer)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-4 text-sm font-mono">#{{ $offer->id }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $offer->offeredByUser->avatar_url }}" class="w-8 h-8 rounded-full">
                                        <div>
                                            <p class="font-medium">{{ $offer->offeredByUser->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $offer->offeredByUser->phone }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div>
                                        <p class="font-medium">{{ $offer->item->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $offer->item->category->name ?? '' }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $offer->item->seller->avatar_url }}" class="w-6 h-6 rounded-full">
                                        <span class="text-sm">{{ $offer->item->seller->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 max-w-xs">
                                    <p class="text-sm line-clamp-2">{{ Str::limit($offer->offered_items_details, 80) }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    @if ($offer->offered_points)
                                        <span
                                            class="font-bold text-green-600">{{ number_format($offer->offered_points) }}</span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    @if ($offer->status == 'pending')
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⏳
                                            معلق</span>
                                    @elseif($offer->status == 'accepted')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅
                                            مقبول</span>
                                    @elseif($offer->status == 'rejected')
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ مرفوض</span>
                                    @elseif($offer->status == 'countered')
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">🔄 عرض
                                            مضاد</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⏰
                                            منتهي</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-sm">
                                    {{ $offer->created_at->format('Y/m/d') }}
                                    <br>
                                    <span class="text-xs text-gray-400">{{ $offer->created_at->diffForHumans() }}</span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.offers.show', $offer) }}"
                                            class="text-blue-600 hover:text-blue-800" title="عرض التفاصيل">
                                            👁️
                                        </a>
                                        <a href="{{ route('admin.offers.edit', $offer) }}"
                                            class="text-green-600 hover:text-green-800" title="تعديل">
                                            ✏️
                                        </a>
                                        @if ($offer->status == 'pending')
                                            <form action="{{ route('admin.offers.accept', $offer) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                <button type="submit" class="text-green-600 hover:text-green-800"
                                                    title="قبول"
                                                    onclick="return confirm('هل أنت متأكد من قبول هذا العرض؟')">
                                                    ✅
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.offers.reject', $offer) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-800"
                                                    title="رفض"
                                                    onclick="return confirm('هل أنت متأكد من رفض هذا العرض؟')">
                                                    ❌
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" onclick="confirmDelete({{ $offer->id }})"
                                            class="text-red-600 hover:text-red-800" title="حذف">
                                            🗑️
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $offer->id }}"
                                        action="{{ route('admin.offers.destroy', $offer) }}" method="POST"
                                        class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                    <div class="text-6xl mb-4">🔄</div>
                                    <p>لا توجد عروض</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t bg-white rounded-xl shadow-md">
                {{ $offers->appends(request()->query())->links() }}
            </div>
        </div>

        <script>
            function confirmDelete(offerId) {
                if (confirm('⚠️ هل أنت متأكد من حذف هذا العرض نهائياً؟')) {
                    document.getElementById('delete-form-' + offerId).submit();
                }
            }
        </script>
    @endsection
