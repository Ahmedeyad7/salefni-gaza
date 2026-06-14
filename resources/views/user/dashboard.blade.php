{{-- resources/views/user/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="bg-gray-50 min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome Header -->
            <div class="bg-gradient-to-r from-pal-green to-pal-green-light rounded-3xl shadow-lg p-6 mb-8 text-white"
                style="margin-top: 100px">
                <div class="flex items-center gap-4">
                    <img src="{{ $user->avatar_url }}" class="w-16 h-16 rounded-full border-4 border-white shadow-lg">
                    <div>
                        <h1 class="text-2xl font-bold">مرحباً {{ $user->name }} 👋</h1>
                        <p class="text-green-100">مرحباً بك في لوحة تحكم سلفني</p>
                        {{-- <div class="flex gap-3 mt-2">
                            <span class="bg-white/20 rounded-full px-3 py-1 text-sm">
                                <i class="fas fa-coins ml-1"></i> {{ number_format($user->points_balance) }} نقطة
                            </span>
                            <span class="bg-white/20 rounded-full px-3 py-1 text-sm">
                                <i class="fas fa-star ml-1"></i> {{ number_format($user->rating_avg, 1) }} تقييم
                            </span>
                        </div> --}}
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- السلع -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-box text-green-600 text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-pal-black">{{ number_format($itemsStats['total']) }}</span>
                    </div>
                    <h3 class="text-gray-600 font-medium">إجمالي السلع</h3>
                    <div class="mt-3 flex gap-3 text-sm">
                        <span class="text-green-600">{{ number_format($itemsStats['available']) }} متاحة</span>
                        <span class="text-blue-600">{{ number_format($itemsStats['bartered']) }} مقايضة</span>
                    </div>
                    <a href="{{ route('user.items.index') }}"
                        class="mt-3 inline-block text-pal-green text-sm hover:underline">
                        إدارة السلع <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>

                <!-- العروض -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-exchange-alt text-blue-600 text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-pal-black">{{ number_format($offersStats['sent']) }}</span>
                    </div>
                    <h3 class="text-gray-600 font-medium">العروض</h3>
                    <div class="mt-3 flex gap-3 text-sm">
                        <span class="text-purple-600">{{ number_format($offersStats['sent']) }} مقدم</span>
                        <span class="text-orange-600">{{ number_format($offersStats['received']) }} مستلم</span>
                    </div>
                    <div class="mt-2">
                        @if ($offersStats['pending_received'] > 0)
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs">
                                {{ number_format($offersStats['pending_received']) }} عروض تنتظر ردك
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('user.offers.received') }}"
                        class="mt-3 inline-block text-pal-green text-sm hover:underline">
                        العروض المستلمة <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>

                <!-- المعاملات -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-hand-holding-usd text-purple-600 text-xl"></i>
                        </div>
                        <span
                            class="text-2xl font-bold text-pal-black">{{ number_format($transactionsStats['total']) }}</span>
                    </div>
                    <h3 class="text-gray-600 font-medium">المعاملات</h3>
                    <div class="mt-3 flex gap-3 text-sm">
                        <span class="text-green-600">{{ number_format($transactionsStats['completed']) }} مكتملة</span>
                    </div>
                    {{-- <div class="mt-2 text-sm">
                        <span class="text-gray-500">نقاط مرسلة:
                            {{ number_format($transactionsStats['points_sent']) }}</span>
                        <br>
                        <span class="text-gray-500">نقاط مستلمة:
                            {{ number_format($transactionsStats['points_received']) }}</span>
                    </div> --}}
                </div>

                <!-- الإشعارات -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-bell text-yellow-600 text-xl"></i>
                        </div>
                        @if ($unreadNotificationsCount > 0)
                            <span
                                class="bg-red-500 text-white rounded-full px-2 py-1 text-xs">{{ number_format($unreadNotificationsCount) }}</span>
                        @else
                            <span class="text-2xl font-bold text-pal-black">0</span>
                        @endif
                    </div>
                    <h3 class="text-gray-600 font-medium">إشعارات غير مقروءة</h3>
                    <a href="{{ route('user.notifications.index') }}"
                        class="mt-3 inline-block text-pal-green text-sm hover:underline">
                        عرض جميع الإشعارات <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- توزيع السلع -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-pie text-pal-green"></i>
                        توزيع السلع
                    </h3>
                    <div class="flex items-center gap-4">
                        <div class="flex-1">
                            <div class="space-y-3">
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span>متاحة</span>
                                        <span class="font-semibold">{{ number_format($itemsStats['available']) }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        @php $availablePercent = $itemsStats['total'] > 0 ? ($itemsStats['available'] / $itemsStats['total']) * 100 : 0; @endphp
                                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $availablePercent }}%">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span>تمت المقايضة</span>
                                        <span class="font-semibold">{{ number_format($itemsStats['bartered']) }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        @php $barteredPercent = $itemsStats['total'] > 0 ? ($itemsStats['bartered'] / $itemsStats['total']) * 100 : 0; @endphp
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $barteredPercent }}%">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span>قيد الانتظار</span>
                                        <span class="font-semibold">{{ number_format($itemsStats['pending']) }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        @php $pendingPercent = $itemsStats['total'] > 0 ? ($itemsStats['pending'] / $itemsStats['total']) * 100 : 0; @endphp
                                        <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $pendingPercent }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-pal-green">{{ number_format($itemsStats['total']) }}</div>
                            <div class="text-sm text-gray-500">إجمالي السلع</div>
                        </div>
                    </div>
                </div>

                <!-- العروض المستلمة vs المقدمة -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-pal-green"></i>
                        نشاط العروض
                    </h3>
                    <div class="flex items-center justify-around">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-paper-plane text-blue-600 text-3xl"></i>
                            </div>
                            <div class="text-2xl font-bold text-blue-600">{{ number_format($offersStats['sent']) }}</div>
                            <div class="text-sm text-gray-500">عروض قدمتها</div>
                            <div class="text-xs text-green-600">مقبولة: {{ number_format($offersStats['accepted_sent']) }}
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-inbox text-purple-600 text-3xl"></i>
                            </div>
                            <div class="text-2xl font-bold text-purple-600">{{ number_format($offersStats['received']) }}
                            </div>
                            <div class="text-sm text-gray-500">عروض وصلتك</div>
                            <div class="text-xs text-green-600">مقبولة:
                                {{ number_format($offersStats['accepted_received']) }}</div>
                        </div>
                    </div>
                    @if ($offersStats['pending_received'] > 0)
                        <div class="mt-4 p-3 bg-yellow-50 rounded-lg text-center">
                            <p class="text-yellow-700 text-sm">
                                <i class="fas fa-clock ml-1"></i>
                                لديك {{ number_format($offersStats['pending_received']) }} عرض في انتظار ردك
                            </p>
                            <a href="{{ route('user.offers.index') }}"
                                class="text-yellow-600 text-sm hover:underline mt-1 inline-block">
                                مراجعة العروض المستلمة
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Items & Offers -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- أحدث السلع -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center">
                        <h3 class="font-bold text-lg flex items-center gap-2">
                            <i class="fas fa-box text-pal-green"></i>
                            أحدث سلعاتي
                        </h3>
                        <a href="{{ route('user.items.index') }}" class="text-pal-green text-sm hover:underline">عرض الكل
                            →</a>
                    </div>
                    <div class="divide-y">
                        @forelse($recentItems as $item)
                            <div class="px-6 py-4 flex justify-between items-center hover:bg-gray-50 transition">
                                <div class="flex items-center gap-3">
                                    @if ($item->first_image)
                                        <img src="{{ Storage::url($item->first_image) }}"
                                            class="w-10 h-10 object-cover rounded-lg">
                                    @else
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-box text-gray-400"></i>
                                        </div>
                                    @endif
                                    {{-- <div>
                                        <p class="font-medium">{{ $item->name }}</p>
                                        <p class="text-xs text-gray-500">{{ number_format($item->requested_points) }} نقطة
                                        </p>
                                    </div> --}}
                                </div>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-sm {{ $item->status == 'available' ? 'text-green-600' : 'text-gray-500' }}">
                                        {{ $item->status == 'available' ? 'متاحة' : 'مقايضة' }}
                                    </span>
                                    <a href="{{ route('user.items.show', $item) }}"
                                        class="text-blue-600 hover:underline text-sm">عرض</a>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-8 text-center text-gray-500">
                                لم تقم بإضافة أي سلع بعد
                                <a href="{{ route('user.items.test') }}"
                                    class="block text-pal-green hover:underline mt-2">+ أضف سلعة</a>
                            </div>
                        @endforelse
                    </div>
                </div>

<!-- Recent Messages -->
<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center">
        <h3 class="font-bold text-lg flex items-center gap-2">
            <i class="fas fa-comments text-pal-green"></i>
            آخر المحادثات
        </h3>
        <a href="{{ route('user.chat.index') }}" class="text-pal-green text-sm hover:underline">عرض الكل →</a>
    </div>
    <div class="divide-y">
        @forelse($recentMessages as $conv)
        <a href="{{ route('user.chat.conversation', $conv->user) }}" 
           class="block px-6 py-4 hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <img src="{{ $conv->user->avatar_url }}" class="w-10 h-10 rounded-full object-cover">
                    @if($conv->unread_count > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $conv->unread_count }}
                        </span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start">
                        <p class="font-semibold text-gray-800">{{ $conv->user->name }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $conv->last_message ? $conv->last_message->created_at->diffForHumans() : $conv->offer->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-500 truncate">
                            @if($conv->last_message)
                                @if($conv->last_message->sender_id == auth()->id())
                                    <span class="text-gray-400">أنت: </span>
                                @endif
                                {{ Str::limit($conv->last_message->message, 40) }}
                            @else
                                <span class="text-gray-400">بدء المحادثة</span>
                            @endif
                        </p>
                        <i class="fas fa-chevron-left text-gray-300 text-xs"></i>
                    </div>
                    <p class="text-xs text-pal-green mt-1">
                        <i class="fas fa-exchange-alt ml-1"></i> عرض على: {{ Str::limit($conv->offer->item->name, 20) }}
                    </p>
                </div>
            </div>
        </a>
        @empty
        <div class="px-6 py-8 text-center text-gray-500">
            <div class="text-4xl mb-2">💬</div>
            <p>لا توجد محادثات بعد</p>
            <p class="text-xs mt-1">ستظهر المحادثات بعد قبول العروض</p>
            <a href="{{ route('items.index') }}" class="inline-block mt-3 text-pal-green text-sm hover:underline">
                استعرض السلع الآن
            </a>
        </div>
        @endforelse
    </div>
</div>

            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="font-bold text-lg flex items-center gap-2">
                        <i class="fas fa-history text-pal-green"></i>
                        آخر النشاطات
                    </h3>
                </div>
                <div class="divide-y">
                    @forelse($recentActivities as $activity)
                        <div class="px-6 py-4 flex items-center gap-3 hover:bg-gray-50 transition">
                            <div
                                class="w-10 h-10 {{ $activity['bg_color'] }} rounded-full flex items-center justify-center">
                                <i class="{{ $activity['icon'] }} {{ $activity['color'] }}"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium">{{ $activity['title'] }}</p>
                                <p class="text-sm text-gray-500">{{ $activity['description'] }}</p>
                                <p class="text-xs text-gray-400">{{ $activity['time'] }}</p>
                            </div>
                            @if (isset($activity['link']))
                                <a href="{{ $activity['link'] }}" class="text-pal-green text-sm hover:underline">عرض</a>
                            @endif
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-gray-500">
                            لا توجد نشاطات بعد
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('user.items.test') }}"
                    class="bg-pal-green text-white p-4 rounded-2xl text-center hover:bg-pal-green-light transition transform hover:scale-105">
                    <i class="fas fa-plus-circle text-2xl mb-2 block"></i>
                    <span class="text-sm font-semibold">إضافة سلعة</span>
                </a>
                <a href="{{ route('user.items.index') }}"
                    class="bg-blue-600 text-white p-4 rounded-2xl text-center hover:bg-blue-700 transition transform hover:scale-105">
                    <i class="fas fa-box text-2xl mb-2 block"></i>
                    <span class="text-sm font-semibold">سلعاتي</span>
                </a>
                <a href="{{ route('user.profile.edit') }}"
                    class="bg-purple-600 text-white p-4 rounded-2xl text-center hover:bg-purple-700 transition transform hover:scale-105">
                    <i class="fas fa-user-edit text-2xl mb-2 block"></i>
                    <span class="text-sm font-semibold">تعديل الملف</span>
                </a>
                <a href="{{ route('user.favorites.index') }}"
                    class="bg-orange-600 text-white p-4 rounded-2xl text-center hover:bg-orange-700 transition transform hover:scale-105">
                    <i class="fas fa-heart text-2xl mb-2 block"></i>
                    <span class="text-sm font-semibold">المفضلة</span>
                </a>
            </div>
        </div>
    </div>
@endsection
