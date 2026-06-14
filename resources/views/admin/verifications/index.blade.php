{{-- resources/views/admin/verifications/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'طلبات التوثيق')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-gray-800">{{ number_format($stats['total']) }}</div>
            <div class="text-sm text-gray-500">إجمالي الطلبات</div>
        </div>
        <div class="bg-yellow-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['pending']) }}</div>
            <div class="text-sm text-yellow-600">⏳ قيد المراجعة</div>
        </div>
        <div class="bg-green-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['verified']) }}</div>
            <div class="text-sm text-green-600">✅ موثقين</div>
        </div>
        <div class="bg-red-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-red-600">{{ number_format($stats['rejected']) }}</div>
            <div class="text-sm text-red-600">❌ مرفوضين</div>
        </div>
        <div class="bg-blue-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['pending_users']) }}</div>
            <div class="text-sm text-blue-600">👤 لم يقدموا طلباً</div>
        </div>
    </div>
    
    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">🪪 إدارة توثيق المستخدمين</h2>
                <p class="text-gray-500 text-sm mt-1">مراجعة وإدارة طلبات توثيق هوية المستخدمين</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.verifications.unverified') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    👤 المستخدمين غير الموثقين
                </a>
                <a href="{{ route('admin.verifications.statistics') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    📊 إحصائيات
                </a>
                <a href="{{ route('admin.verifications.export') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    📥 تصدير CSV
                </a>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="px-6 py-4 border-b bg-gray-50">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" placeholder="🔍 بحث باسم المستخدم أو رقم الهوية..." 
                           value="{{ request('search') }}"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <select name="status" class="px-4 py-2 border rounded-lg">
                        <option value="">📊 كل الحالات</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ قيد المراجعة</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>✅ موثق</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ مرفوض</option>
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    فلترة
                </button>
                @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.verifications.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    إلغاء الفلتر
                </a>
                @endif
            </form>
        </div>
        
        <!-- Verifications Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">#ID</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">المستخدم</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">رقم الهاتف</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">رقم الهوية</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">صورة البطاقة</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الحالة</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">تاريخ الطلب</th>
                        <th class="px-4 py-4 text-center text-xs font-bold text-gray-600">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($verifications as $verification)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-4 text-sm font-mono">#{{ $verification->id }}</td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $verification->user->avatar_url }}" class="w-8 h-8 rounded-full">
                            <div>
                                <p class="font-medium">{{ $verification->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $verification->user->email ?? 'لا يوجد بريد' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-sm font-mono dir-ltr">{{ $verification->user->phone }}</td>
                    <td class="px-4 py-4 text-sm font-mono">{{ $verification->id_card_number ?? '—' }}</td>
                    <td class="px-4 py-4">
                        <div class="flex gap-1">
                            @if($verification->id_card_image_front)
                            <a href="{{ Storage::url($verification->id_card_image_front) }}" target="_blank" class="text-blue-600 hover:underline text-xs">الوجه الأمامي</a>
                            @endif
                            @if($verification->id_card_image_back)
                            <span class="text-gray-400">|</span>
                            <a href="{{ Storage::url($verification->id_card_image_back) }}" target="_blank" class="text-blue-600 hover:underline text-xs">الوجه الخلفي</a>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        @if($verification->verification_status == 'pending')
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⏳ قيد المراجعة</span>
                        @elseif($verification->verification_status == 'verified')
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ موثق</span>
                        @else
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ مرفوض</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm">
                        {{ $verification->created_at->format('Y/m/d') }}
                        <br>
                        <span class="text-xs text-gray-400">{{ $verification->created_at->diffForHumans() }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.verifications.show', $verification) }}" 
                               class="text-blue-600 hover:text-blue-800" title="عرض التفاصيل">
                                👁️
                            </a>
                            @if($verification->verification_status == 'pending')
                            <span class="text-orange-600 animate-pulse" title="بانتظار المراجعة">🔔</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">🪪</div>
                        <p>لا توجد طلبات توثيق</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t bg-white rounded-xl shadow-md">
        {{ $verifications->appends(request()->query())->links() }}
    </div>
</div>
@endsection