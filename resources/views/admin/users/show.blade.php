{{-- resources/views/admin/users/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل المستخدم - ' . $user->name)

@section('content')
    <div class="space-y-6">
        <!-- Header with Actions -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-6 text-white">
                <div class="flex justify-between items-start flex-wrap gap-4">
                    <div class="flex items-center gap-4">
                        <!-- صورة المستخدم -->
                        <div class="relative">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-lg">
                            @if ($user->is_admin)
                                <div class="absolute -bottom-2 -right-2 bg-yellow-400 rounded-full p-1">
                                    <span class="text-xs">👑</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                            <p class="text-blue-100 mt-1">@ {{ $user->phone }}</p>
                            <div class="flex gap-2 mt-2">
                                @if ($user->is_admin)
                                    <span class="bg-yellow-400 text-yellow-900 px-2 py-1 rounded-full text-xs">👑 مدير
                                        النظام</span>
                                @endif
                                @if ($user->is_banned)
                                    <span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs">⛔ محظور</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}"
                            class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition">
                            ✏️ تعديل
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-6">
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['items_count']) }}</div>
                    <div class="text-sm text-gray-500">السلع المنشورة</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-600">{{ number_format($stats['offers_made']) }}</div>
                    <div class="text-sm text-gray-500">العروض المقدمة</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['offers_received']) }}</div>
                    <div class="text-sm text-gray-500">العروض المستلمة</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-orange-600">{{ number_format($stats['points_balance']) }}</div>
                    <div class="text-sm text-gray-500">رصيد النقاط</div>
                </div>
            </div>
        </div>

        <!-- Two Columns -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Column 1: Personal Information -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="font-bold text-lg">📋 المعلومات الشخصية</h3>
                </div>
                <div class="p-6 space-y-3">
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">المعرف (ID):</div>
                        <div class="font-mono">#{{ $user->id }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">الاسم الكامل:</div>
                        <div class="font-medium">{{ $user->name }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">رقم الهاتف:</div>
                        <div class="font-mono dir-ltr">{{ $user->phone }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">البريد الإلكتروني:</div>
                        <div>{{ $user->email ?? '—' }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">المنطقة:</div>
                        <div>{{ $user->location_area }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">الحي/المخيم:</div>
                        <div>{{ $user->neighborhood ?? '—' }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">نوع المستخدم:</div>
                        <div>
                            @if ($user->is_admin)
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">👑 مدير</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">👤 مستخدم عادي</span>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">الحالة:</div>
                        <div>
                            @if ($user->is_banned)
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">⛔ محظور</span>
                            @elseif(!$user->is_active)
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⚫ غير نشط</span>
                            @else
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ نشط</span>
                            @endif
                        </div>
                    </div>
                    @if ($user->is_banned && $user->ban_reason)
                        <div class="grid grid-cols-2 gap-2 py-2 border-b">
                            <div class="text-gray-500">سبب الحظر:</div>
                            <div class="text-red-600">{{ $user->ban_reason }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Column 2: Statistics & Points -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="font-bold text-lg">📊 الإحصائيات والنقاط</h3>
                </div>
                <div class="p-6 space-y-3">
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">رصيد النقاط:</div>
                        <div class="text-green-600 font-bold text-lg">{{ number_format($user->points_balance) }} نقطة</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">متوسط التقييم:</div>
                        <div>
                            <div class="flex items-center gap-1">
                                <span class="text-yellow-500">⭐</span>
                                <span class="font-bold">{{ number_format($user->rating_avg, 1) }}</span>
                                <span class="text-gray-400">/ 5</span>
                                <span class="text-xs text-gray-400 ml-2">({{ $user->total_ratings }} تقييم)</span>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">المقايضات الناجحة:</div>
                        <div class="text-green-600 font-bold">{{ number_format($user->successful_barters) }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">المقايضات الفاشلة:</div>
                        <div class="text-red-600 font-bold">{{ number_format($user->failed_barters) }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">تاريخ التسجيل:</div>
                        <div>{{ $user->created_at->format('Y/m/d H:i:s') }}<br><span
                                class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span></div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">آخر ظهور:</div>
                        <div>{{ $user->last_seen_at ? $user->last_seen_at->diffForHumans() : '—' }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <div class="text-gray-500">آخر دخول للأدمن:</div>
                        <div>{{ $user->last_admin_login ? $user->last_admin_login->diffForHumans() : '—' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Points Management Card -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">💰 إدارة رصيد النقاط</h3>
            </div>
            <div class="p-6">
                <form action="{{ route('admin.users.adjust-points', $user) }}" method="POST"
                    class="flex flex-wrap gap-4 items-end">
                    @csrf
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium mb-1">قيمة التعديل</label>
                        <input type="number" name="points" required
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="مثال: 100 أو -50">
                        <p class="text-xs text-gray-500 mt-1">أرقام موجبة للإضافة، سالبة للخصم</p>
                    </div>
                    <div class="flex-[2] min-w-[250px]">
                        <label class="block text-sm font-medium mb-1">سبب التعديل</label>
                        <input type="text" name="reason" required placeholder="سبب التعديل..."
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                            تطبيق التعديل
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3">
            @if (!$user->is_admin)
                <form action="{{ route('admin.users.toggle-ban', $user) }}" method="POST" class="inline">
                    @csrf
                    @if ($user->is_banned)
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                            ✅ إلغاء الحظر
                        </button>
                    @else
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700"
                            onclick="return confirm('هل أنت متأكد من حظر هذا المستخدم؟')">
                            ⛔ حظر المستخدم
                        </button>
                    @endif
                </form>
            @endif

            <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST" class="inline">
                @csrf
                @if ($user->is_admin)
                    <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700"
                        onclick="return confirm('هل أنت متأكد من إزالة صلاحية المدير عن هذا المستخدم؟')">
                        👤 تحويل إلى مستخدم عادي
                    </button>
                @else
                    <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                        👑 ترقية إلى مدير
                    </button>
                @endif
            </form>

            <button type="button" onclick="confirmDelete()"
                class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                🗑️ حذف المستخدم
            </button>
        </div>

        <!-- Recent Items Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h3 class="font-bold text-lg">📦 أحدث السلع المنشورة</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-right">#ID</th>
                            <th class="px-4 py-3 text-right">السلعة</th>
                            <th class="px-4 py-3 text-right">السعر (نقاط)</th>
                            <th class="px-4 py-3 text-right">الحالة</th>
                            <th class="px-4 py-3 text-right">عدد العروض</th>
                            <th class="px-4 py-3 text-right">تاريخ النشر</th>
                            <th class="px-4 py-3 text-center"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($recentItems as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm font-mono">#{{ $item->id }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        @if ($item->first_image)
                                            <img src="{{ Storage::url($item->first_image) }}"
                                                class="w-8 h-8 object-cover rounded">
                                        @endif
                                        <span>{{ $item->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-green-600 font-bold">
                                    {{ number_format($item->requested_points) }}</td>
                                <td class="px-4 py-3">
                                    @if ($item->status == 'available')
                                        <span class="text-green-600">✅ متاحة</span>
                                    @elseif($item->status == 'bartered')
                                        <span class="text-blue-600">🔄 تمت المقايضة</span>
                                    @else
                                        <span class="text-gray-500">{{ $item->status }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $item->offers_count }}</td>
                                <td class="px-4 py-3 text-sm">{{ $item->created_at->diffForHumans() }}</td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('admin.items.show', $item) }}"
                                        class="text-blue-600 hover:underline text-sm" target="_blank">عرض</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">لا توجد سلع منشورة</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete() {
            if (confirm('⚠️ تحذير! هل أنت متأكد من حذف هذا المستخدم نهائياً؟ لا يمكن التراجع عن هذا الإجراء.')) {
                document.getElementById('delete-form').submit();
            }
        }
    </script>

    <form id="delete-form" action="{{ route('admin.users.destroy', $user) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endsection
