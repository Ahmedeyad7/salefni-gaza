{{-- resources/views/admin/transactions/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل المعاملة #' . $transaction->id)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 text-white">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold">تفاصيل المعاملة #{{ $transaction->id }}</h1>
                    <p class="text-blue-100 mt-1">معاملة {{ $transaction->transaction_type == 'points_transfer' ? 'تحويل نقاط' : ($transaction->transaction_type == 'barter_exchange' ? 'مقايضة' : 'تعديل إداري') }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.transactions.edit', $transaction) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        ✏️ تعديل
                    </a>
                    <a href="{{ route('admin.transactions.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                        ← العودة
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Transaction Details -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>📋</span> معلومات المعاملة
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">رقم المعاملة:</span>
                        <span class="font-mono">#{{ $transaction->id }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">عدد النقاط:</span>
                        <span class="font-bold text-green-600 text-lg">{{ number_format($transaction->points_amount) }} نقطة</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">نوع المعاملة:</span>
                        <span>
                            @if($transaction->transaction_type == 'points_transfer')
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">💰 تحويل نقاط</span>
                            @elseif($transaction->transaction_type == 'barter_exchange')
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">🔄 مقايضة</span>
                            @else
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⚙️ تعديل إداري</span>
                            @endif
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">حالة المعاملة:</span>
                        <span>
                            @if($transaction->status == 'completed')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ مكتملة</span>
                            @elseif($transaction->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⏳ معلقة</span>
                            @elseif($transaction->status == 'disputed')
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">⚠️ في نزاع</span>
                            @elseif($transaction->status == 'refunded')
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">🔄 مسترجعة</span>
                            @else
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">❌ فاشلة</span>
                            @endif
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">تاريخ الإنشاء:</span>
                        <span>{{ $transaction->created_at->format('Y/m/d H:i:s') }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">تاريخ الإكمال:</span>
                        <span>{{ $transaction->completed_at ? $transaction->completed_at->format('Y/m/d H:i:s') : '—' }}</span>
                    </div>
                    @if($transaction->notes)
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">ملاحظات:</span>
                        <span>{{ $transaction->notes }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Related Offer Info (if exists) -->
            @if($transaction->offer)
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>🔄</span> معلومات العرض المرتبط
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-500">رقم العرض:</span>
                        <span class="font-mono">#{{ $transaction->offer->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">السلعة:</span>
                        <span>{{ $transaction->offer->item->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">مقدم العرض:</span>
                        <span>{{ $transaction->offer->offeredByUser->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">حالة العرض:</span>
                        <span>{{ $transaction->offer->status }}</span>
                    </div>
                </div>
                @if($transaction->offer->item)
                <a href="{{ route('admin.items.show', $transaction->offer->item) }}" class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                    عرض تفاصيل السلعة →
                </a>
                @endif
            </div>
            @endif
            
            <!-- Ratings -->
            @if($transaction->ratings->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>⭐</span> التقييمات
                </h3>
                @foreach($transaction->ratings as $rating)
                <div class="border-b last:border-0 pb-3 mb-3">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <img src="{{ $rating->rater->avatar_url }}" class="w-6 h-6 rounded-full">
                            <span>{{ $rating->rater->name }}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $rating->rating)
                                <span class="text-yellow-500">⭐</span>
                                @else
                                <span class="text-gray-300">☆</span>
                                @endif
                            @endfor
                        </div>
                    </div>
                    @if($rating->comment)
                    <p class="text-sm text-gray-600 mt-2">{{ $rating->comment }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- From User -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>📤</span> المرسل (من)
                </h3>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ $transaction->fromUser->avatar_url }}" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-medium">{{ $transaction->fromUser->name }}</p>
                        <p class="text-sm text-gray-500">{{ $transaction->fromUser->phone }}</p>
                        <p class="text-sm">{{ $transaction->fromUser->location_area }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3 border-t">
                    <div>
                        <span class="text-gray-500 text-sm">التقييم:</span>
                        <span>⭐ {{ number_format($transaction->fromUser->rating_avg, 1) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">رصيد النقاط:</span>
                        <span class="text-green-600">{{ number_format($transaction->fromUser->points_balance) }}</span>
                    </div>
                </div>
                <a href="{{ route('admin.users.show', $transaction->fromUser) }}" class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                    عرض ملف المستخدم →
                </a>
            </div>
            
            <!-- To User -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>📥</span> المستلم (إلى)
                </h3>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ $transaction->toUser->avatar_url }}" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-medium">{{ $transaction->toUser->name }}</p>
                        <p class="text-sm text-gray-500">{{ $transaction->toUser->phone }}</p>
                        <p class="text-sm">{{ $transaction->toUser->location_area }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3 border-t">
                    <div>
                        <span class="text-gray-500 text-sm">التقييم:</span>
                        <span>⭐ {{ number_format($transaction->toUser->rating_avg, 1) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">رصيد النقاط:</span>
                        <span class="text-green-600">{{ number_format($transaction->toUser->points_balance) }}</span>
                    </div>
                </div>
                <a href="{{ route('admin.users.show', $transaction->toUser) }}" class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                    عرض ملف المستخدم →
                </a>
            </div>
            
            <!-- Change Status -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>⚙️</span> تغيير حالة المعاملة
                </h3>
                <form action="{{ route('admin.transactions.change-status', $transaction) }}" method="POST">
                    @csrf
                    <select name="status" class="w-full px-4 py-2 border rounded-lg mb-3">
                        <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>⏳ معلقة</option>
                        <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>✅ مكتملة</option>
                        <option value="failed" {{ $transaction->status == 'failed' ? 'selected' : '' }}>❌ فاشلة</option>
                        <option value="disputed" {{ $transaction->status == 'disputed' ? 'selected' : '' }}>⚠️ في نزاع</option>
                        <option value="refunded" {{ $transaction->status == 'refunded' ? 'selected' : '' }}>🔄 مسترجعة</option>
                    </select>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                        تحديث الحالة
                    </button>
                </form>
            </div>
            
            <!-- Related Dispute -->
            @if($transaction->dispute)
            <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                <h3 class="font-bold text-red-800 mb-2 flex items-center gap-2">
                    <span>⚠️</span> يوجد نزاع على هذه المعاملة
                </h3>
                <p class="text-sm text-red-700 mb-3">سبب النزاع: {{ $transaction->dispute->reason_text }}</p>
                <a href="{{ route('admin.disputes.show', $transaction->dispute) }}" class="block text-center bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">
                    عرض النزاع →
                </a>
            </div>
            @endif
        </div>
    </div>
    
    <!-- User's Other Transactions -->
    @if($userTransactions->count() > 0)
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">🔄 معاملات أخرى لنفس المستخدمين</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-right">#ID</th>
                        <th class="px-4 py-3 text-right">من</th>
                        <th class="px-4 py-3 text-right">إلى</th>
                        <th class="px-4 py-3 text-right">النقاط</th>
                        <th class="px-4 py-3 text-right">الحالة</th>
                        <th class="px-4 py-3 text-right">التاريخ</th>
                        <th class="px-4 py-3 text-center"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($userTransactions as $ut)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono">#{{ $ut->id }}</td>
                        <td class="px-4 py-3">{{ $ut->fromUser->name }}</td>
                        <td class="px-4 py-3">{{ $ut->toUser->name }}</td>
                        <td class="px-4 py-3 text-green-600">{{ number_format($ut->points_amount) }}</td>
                        <td class="px-4 py-3">
                            @if($ut->status == 'completed')
                            <span class="text-green-600">مكتملة</span>
                            @elseif($ut->status == 'pending')
                            <span class="text-yellow-600">معلقة</span>
                            @else
                            <span class="text-red-600">{{ $ut->status }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">{{ $ut->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.transactions.show', $ut) }}" class="text-blue-600 hover:underline text-sm">عرض</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection