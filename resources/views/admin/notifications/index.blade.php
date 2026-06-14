{{-- resources/views/admin/notifications/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'الإشعارات')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-gray-800">{{ number_format($stats['total']) }}</div>
            <div class="text-sm text-gray-500">إجمالي الإشعارات</div>
        </div>
        <div class="bg-yellow-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['unread']) }}</div>
            <div class="text-sm text-yellow-600">📬 غير مقروءة</div>
        </div>
        <div class="bg-green-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['read']) }}</div>
            <div class="text-sm text-green-600">✅ مقروءة</div>
        </div>
    </div>
    
    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">🔔 إدارة الإشعارات</h2>
                <p class="text-gray-500 text-sm mt-1">مراقبة وإدارة إشعارات المستخدمين</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.notifications.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    + إشعار جديد
                </a>
                <a href="{{ route('admin.notifications.broadcast') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    📢 إرسال للجميع
                </a>
                <a href="{{ route('admin.notifications.statistics') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    📊 إحصائيات
                </a>
                <a href="{{ route('admin.notifications.export') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                    📥 تصدير CSV
                </a>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="px-6 py-3 border-b bg-gray-50 flex justify-between items-center">
            <div class="flex gap-2">
                <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-blue-600 hover:underline text-sm">✅ تحديث الكل كمقروء</button>
                </form>
                <form action="{{ route('admin.notifications.delete-read') }}" method="POST" class="inline"
                      onsubmit="return confirm('حذف جميع الإشعارات المقروءة؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-yellow-600 hover:underline text-sm">🗑️ حذف المقروءة</button>
                </form>
                <form action="{{ route('admin.notifications.delete-all') }}" method="POST" class="inline"
                      onsubmit="return confirm('⚠️ حذف جميع الإشعارات نهائياً؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline text-sm">⚠️ حذف الكل</button>
                </form>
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
                    <select name="status" class="px-4 py-2 border rounded-lg">
                        <option value="">📊 كل الحالات</option>
                        <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>📬 غير مقروءة</option>
                        <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>✅ مقروءة</option>
                    </select>
                </div>
                <div>
                    <select name="type" class="px-4 py-2 border rounded-lg">
                        <option value="">📋 كل الأنواع</option>
                        <option value="offer_received" {{ request('type') == 'offer_received' ? 'selected' : '' }}>🔄 عرض واصل</option>
                        <option value="offer_accepted" {{ request('type') == 'offer_accepted' ? 'selected' : '' }}>✅ عرض مقبول</option>
                        <option value="offer_rejected" {{ request('type') == 'offer_rejected' ? 'selected' : '' }}>❌ عرض مرفوض</option>
                        <option value="transaction_completed" {{ request('type') == 'transaction_completed' ? 'selected' : '' }}>💰 معاملة مكتملة</option>
                        <option value="dispute_resolved" {{ request('type') == 'dispute_resolved' ? 'selected' : '' }}>⚖️ حل نزاع</option>
                        <option value="system" {{ request('type') == 'system' ? 'selected' : '' }}>⚙️ نظام</option>
                    </select>
                </div>
                <div>
                    <select name="user_id" class="px-4 py-2 border rounded-lg">
                        <option value="">👤 كل المستخدمين</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }}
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
                @if(request()->anyFilled(['search', 'status', 'type', 'user_id', 'date_from', 'date_to']))
                <a href="{{ route('admin.notifications.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg">إلغاء</a>
                @endif
            </form>
        </div>
        
        <!-- Notifications Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-4 text-right">#ID</th>
                        <th class="px-4 py-4 text-right">المستخدم</th>
                        <th class="px-4 py-4 text-right">النوع</th>
                        <th class="px-4 py-4 text-right">العنوان</th>
                        <th class="px-4 py-4 text-right">المحتوى</th>
                        <th class="px-4 py-4 text-right">الحالة</th>
                        <th class="px-4 py-4 text-right">التاريخ</th>
                        <th class="px-4 py-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($notifications as $notification)
                    <tr class="hover:bg-gray-50 {{ !$notification->is_read ? 'bg-yellow-50' : '' }}">
                        <td class="px-4 py-4 text-sm font-mono">#{{ $notification->id }}</td>
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-2">
                                <img src="{{ $notification->user->avatar_url }}" class="w-8 h-8 rounded-full">
                                <span>{{ $notification->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-sm">{{ $notification->type_text }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-medium">{{ $notification->title }}</p>
                        </td>
                        <td class="px-4 py-4 max-w-xs">
                            <p class="text-sm text-gray-600 truncate">{{ Str::limit($notification->body, 50) }}</p>
                        </td>
                        <td class="px-4 py-4">
                            @if($notification->is_read)
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ مقروء</span>
                            @else
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">📬 غير مقروء</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-sm">
                            {{ $notification->created_at->format('Y/m/d H:i') }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.notifications.show', $notification) }}" class="text-blue-600 hover:text-blue-800">👁️</a>
                                <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST" class="inline"
                                      onsubmit="return confirm('حذف الإشعار؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <div class="text-6xl mb-4">🔔</div>
                            <p>لا توجد إشعارات</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t">
            {{ $notifications->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection