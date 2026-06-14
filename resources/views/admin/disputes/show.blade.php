{{-- resources/views/admin/disputes/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل النزاع #' . $dispute->id)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-orange-600 px-6 py-6 text-white">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold">تفاصيل النزاع #{{ $dispute->id }}</h1>
                    <p class="text-red-100 mt-1">نزاع على المعاملة #TRX-{{ $dispute->transaction_id }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.disputes.edit', $dispute) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        ✏️ تعديل
                    </a>
                    <a href="{{ route('admin.disputes.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                        ← العودة
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Dispute Details -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>📋</span> معلومات النزاع
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">رقم النزاع:</span>
                        <span class="font-mono">#{{ $dispute->id }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">المعاملة:</span>
                        <span class="font-mono">#TRX-{{ $dispute->transaction_id }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">سبب النزاع:</span>
                        <span class="font-bold">{{ $dispute->reason_text }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">الوصف التفصيلي:</span>
                        <span class="text-gray-700">{{ $dispute->description }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">الحالة الحالية:</span>
                        <span>
                            @if($dispute->status == 'open')
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">🔴 مفتوحة</span>
                            @elseif($dispute->status == 'under_review')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">🟡 قيد المراجعة</span>
                            @elseif($dispute->status == 'resolved')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">🟢 تم الحل</span>
                            @else
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⚫ مغلقة</span>
                            @endif
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">القرار المتخذ:</span>
                        <span>{{ $dispute->resolution_text ?? '—' }}</span>
                    </div>
                    @if($dispute->resolution_notes)
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">ملاحظات القرار:</span>
                        <span>{{ $dispute->resolution_notes }}</span>
                    </div>
                    @endif
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">تاريخ النزاع:</span>
                        <span>{{ $dispute->created_at->format('Y/m/d H:i:s') }}</span>
                    </div>
                    @if($dispute->resolved_at)
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">تاريخ الحل:</span>
                        <span>{{ $dispute->resolved_at->format('Y/m/d H:i:s') }}</span>
                    </div>
                    @endif
                    @if($dispute->resolvedBy)
                    <div class="grid grid-cols-2 gap-2 py-2 border-b">
                        <span class="text-gray-500">تم الحل بواسطة:</span>
                        <span>{{ $dispute->resolvedBy->name }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Evidence Images -->
            @if($dispute->evidence_images && count($dispute->evidence_images) > 0)
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>🖼️</span> الأدلة والصور
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($dispute->evidence_images as $image)
                    <div class="relative">
                        <img src="{{ Storage::url($image) }}" 
                             class="w-full h-32 object-cover rounded-lg cursor-pointer hover:opacity-80 transition"
                             onclick="window.open(this.src)">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Reported By Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>👤</span> مقدم النزاع
                </h3>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ $dispute->reportedBy->avatar_url }}" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-medium">{{ $dispute->reportedBy->name }}</p>
                        <p class="text-sm text-gray-500">{{ $dispute->reportedBy->phone }}</p>
                        <p class="text-sm">{{ $dispute->reportedBy->location_area }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3 border-t">
                    <div>
                        <span class="text-gray-500 text-sm">التقييم:</span>
                        <span>⭐ {{ number_format($dispute->reportedBy->rating_avg, 1) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 text-sm">رصيد النقاط:</span>
                        <span class="text-green-600">{{ number_format($dispute->reportedBy->points_balance) }}</span>
                    </div>
                </div>
                <a href="{{ route('admin.users.show', $dispute->reportedBy) }}" class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                    عرض ملف المستخدم →
                </a>
            </div>
            
            <!-- Transaction Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>💰</span> معلومات المعاملة
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-500">من:</span>
                        <span>{{ $transaction->fromUser->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">إلى:</span>
                        <span>{{ $transaction->toUser->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">قيمة النقاط:</span>
                        <span class="text-green-600 font-bold">{{ number_format($transaction->points_amount) }} نقطة</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">حالة المعاملة:</span>
                        <span>
                            @if($transaction->status == 'completed')
                            <span class="text-green-600">مكتملة</span>
                            @elseif($transaction->status == 'disputed')
                            <span class="text-red-600">في نزاع</span>
                            @else
                            <span>{{ $transaction->status }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">تاريخ المعاملة:</span>
                        <span>{{ $transaction->created_at->format('Y/m/d') }}</span>
                    </div>
                </div>
                @if($transaction->offer && $transaction->offer->item)
                <div class="mt-3 pt-3 border-t">
                    <p class="text-sm text-gray-500">السلعة:</p>
                    <p class="font-medium">{{ $transaction->offer->item->name }}</p>
                </div>
                @endif
                <a href="{{ route('admin.transactions.show', $transaction) }}" class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                    عرض تفاصيل المعاملة →
                </a>
            </div>
            
            <!-- Resolution Form -->
            @if($dispute->status == 'open' || $dispute->status == 'under_review')
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>⚖️</span> حل النزاع
                </h3>
                <form action="{{ route('admin.disputes.resolve', $dispute) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">اختر القرار</label>
                            <select name="resolution" class="w-full px-4 py-2 border rounded-lg" required>
                                <option value="">اختر القرار</option>
                                <option value="refund_points">💰 استرجاع النقاط بالكامل</option>
                                <option value="partial_refund">💰 استرجاع جزئي (50%)</option>
                                <option value="compromise">🤝 حل وسط</option>
                                <option value="dismiss">❌ رفض النزاع</option>
                                <option value="ban_user">⛔ حظر المستخدم</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">ملاحظات القرار</label>
                            <textarea name="resolution_notes" rows="3" class="w-full px-4 py-2 border rounded-lg" required placeholder="اذكر أسباب القرار..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                            تطبيق القرار وحل النزاع
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Escalate Button -->
            @if($dispute->status == 'open')
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                <h3 class="font-bold text-yellow-800 mb-2">🔄 رفع النزاع للمراجعة</h3>
                <p class="text-sm text-yellow-700 mb-4">إذا كنت بحاجة إلى وقت إضافي لاتخاذ القرار</p>
                <form action="{{ route('admin.disputes.escalate', $dispute) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-yellow-600 text-white py-2 rounded-lg hover:bg-yellow-700">
                        رفع للمراجعة
                    </button>
                </form>
            </div>
            @endif
            @endif
        </div>
    </div>
</div>
@endsection