{{-- resources/views/user/notifications/index.blade.php --}}
@extends('layouts.app')

@section('title', 'الإشعارات')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8" style="margin-top: 100px">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="font-amiri text-3xl md:text-4xl font-bold text-pal-black flex items-center gap-3">
                        <i class="fas fa-bell text-pal-green"></i>
                        الإشعارات
                    </h1>
                    <p class="text-gray-500 mt-1">جميع الإشعارات والتحديثات الخاصة بحسابك</p>
                </div>
                <div class="flex gap-2">
                    @if($stats['unread'] > 0)
                    <form action="{{ route('user.notifications.mark-all-read') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-pal-green text-white px-4 py-2 rounded-full text-sm hover:bg-pal-green-light transition">
                            <i class="fas fa-check-double ml-1"></i> تحديث الكل كمقروء
                        </button>
                    </form>
                    @endif
                    @if($stats['read'] > 0)
                    <form action="{{ route('user.notifications.delete-read') }}" method="POST" 
                          onsubmit="return confirm('هل أنت متأكد من حذف جميع الإشعارات المقروءة؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-full text-sm hover:bg-gray-600 transition">
                            <i class="fas fa-trash ml-1"></i> حذف المقروءة
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-2xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-pal-green">{{ number_format($stats['total']) }}</div>
                <div class="text-sm text-gray-500">إجمالي الإشعارات</div>
            </div>
            <div class="bg-yellow-50 rounded-2xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['unread']) }}</div>
                <div class="text-sm text-yellow-600">غير مقروءة</div>
            </div>
            <div class="bg-green-50 rounded-2xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-green-600">{{ number_format($stats['read']) }}</div>
                <div class="text-sm text-green-600">مقروءة</div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="bg-white rounded-2xl shadow-md p-4 mb-6">
            <form method="GET" class="flex flex-wrap gap-3">
                <div>
                    <select name="filter" class="px-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-pal-green">
                        <option value="">كل الإشعارات</option>
                        <option value="unread" {{ request('filter') == 'unread' ? 'selected' : '' }}>غير مقروءة</option>
                        <option value="read" {{ request('filter') == 'read' ? 'selected' : '' }}>مقروءة</option>
                    </select>
                </div>
                <div>
                    <select name="type" class="px-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-pal-green">
                        <option value="">كل الأنواع</option>
                        <option value="offer_received" {{ request('type') == 'offer_received' ? 'selected' : '' }}>🔄 عروض واصلة</option>
                        <option value="offer_accepted" {{ request('type') == 'offer_accepted' ? 'selected' : '' }}>✅ عروض مقبولة</option>
                        <option value="offer_rejected" {{ request('type') == 'offer_rejected' ? 'selected' : '' }}>❌ عروض مرفوضة</option>
                        <option value="transaction_completed" {{ request('type') == 'transaction_completed' ? 'selected' : '' }}>💰 معاملات مكتملة</option>
                        <option value="dispute_resolved" {{ request('type') == 'dispute_resolved' ? 'selected' : '' }}>⚖️ نزاعات تم حلها</option>
                        <option value="system" {{ request('type') == 'system' ? 'selected' : '' }}>⚙️ إشعارات النظام</option>
                    </select>
                </div>
                <button type="submit" class="bg-pal-green text-white px-6 py-2 rounded-full text-sm hover:bg-pal-green-light transition">
                    <i class="fas fa-filter ml-1"></i> فلترة
                </button>
                @if(request()->anyFilled(['filter', 'type']))
                <a href="{{ route('user.notifications.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-full text-sm hover:bg-gray-400 transition">
                    إلغاء الفلتر
                </a>
                @endif
            </form>
        </div>
        
        <!-- Notifications List -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            @if($notifications->count() > 0)
                <div class="divide-y">
                    @foreach($notifications as $notification)
                    <div class="notification-item p-4 hover:bg-gray-50 transition {{ !$notification->is_read ? 'bg-yellow-50/30' : '' }}" data-id="{{ $notification->id }}">
                        <div class="flex items-start gap-4">
                            <!-- Icon -->
                            <div class="flex-shrink-0">
                                @switch($notification->type)
                                    @case('offer_received')
                                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-exchange-alt text-blue-600 text-xl"></i>
                                        </div>
                                        @break
                                    @case('offer_accepted')
                                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                        </div>
                                        @break
                                    @case('offer_rejected')
                                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                                        </div>
                                        @break
                                    @case('transaction_completed')
                                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-hand-holding-usd text-purple-600 text-xl"></i>
                                        </div>
                                        @break
                                    @case('dispute_resolved')
                                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-gavel text-orange-600 text-xl"></i>
                                        </div>
                                        @break
                                    @default
                                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-bell text-gray-600 text-xl"></i>
                                        </div>
                                @endswitch
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-1">
                                <div class="flex justify-between items-start flex-wrap gap-2">
                                    <div>
                                        <h3 class="font-bold text-pal-black {{ !$notification->is_read ? 'text-pal-green' : '' }}">
                                            {{ $notification->title }}
                                        </h3>
                                        <p class="text-gray-600 text-sm mt-1">{{ $notification->body }}</p>
                                        @if($notification->data)
                                            <div class="mt-2 text-xs text-gray-400">
                                                <i class="fas fa-info-circle ml-1"></i> بيانات إضافية متاحة
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                        @if(!$notification->is_read)
                                            <button onclick="markAsRead({{ $notification->id }})" class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        @endif
                                        <button onclick="deleteNotification({{ $notification->id }})" class="text-red-500 hover:text-red-700 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Action Button if exists -->
                                @if($notification->data && isset($notification->data['url']))
                                <div class="mt-3">
                                    <a href="{{ $notification->data['url'] }}" class="inline-block text-pal-green text-sm hover:underline">
                                        عرض التفاصيل <i class="fas fa-arrow-left mr-1"></i>
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="px-6 py-4 border-t">
                    {{ $notifications->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <div class="text-6xl mb-4">🔔</div>
                    <h3 class="text-xl font-bold text-pal-black mb-2">لا توجد إشعارات</h3>
                    <p class="text-gray-500">ستظهر هنا جميع الإشعارات والتحديثات الخاصة بك</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function markAsRead(notificationId) {
        fetch(`/notifications/${notificationId}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
    
    function deleteNotification(notificationId) {
        if (confirm('هل أنت متأكد من حذف هذا الإشعار؟')) {
            fetch(`/notifications/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                location.reload();
            });
        }
    }
</script>
@endsection