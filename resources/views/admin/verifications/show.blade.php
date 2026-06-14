{{-- resources/views/admin/verifications/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل طلب التوثيق #' . $verification->id)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 text-white">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold">تفاصيل طلب التوثيق #{{ $verification->id }}</h1>
                    <p class="text-blue-100 mt-1">لمستخدم: {{ $verification->user->name }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.verifications.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                        ← العودة
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- User Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>👤</span> معلومات المستخدم
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 col-span-2 mb-4">
                        <img src="{{ $verification->user->avatar_url }}" class="w-16 h-16 rounded-full">
                        <div>
                            <p class="font-bold text-lg">{{ $verification->user->name }}</p>
                            <p class="text-gray-500">{{ $verification->user->phone }}</p>
                        </div>
                    </div>
                    <div class="py-2 border-b">
                        <span class="text-gray-500">البريد الإلكتروني:</span>
                        <span class="mr-2">{{ $verification->user->email ?? '—' }}</span>
                    </div>
                    <div class="py-2 border-b">
                        <span class="text-gray-500">المنطقة:</span>
                        <span class="mr-2">{{ $verification->user->location_area }}</span>
                    </div>
                    <div class="py-2 border-b">
                        <span class="text-gray-500">تاريخ التسجيل:</span>
                        <span class="mr-2">{{ $verification->user->created_at->format('Y/m/d') }}</span>
                    </div>
                    <div class="py-2 border-b">
                        <span class="text-gray-500">رصيد النقاط:</span>
                        <span class="mr-2 text-green-600 font-bold">{{ number_format($verification->user->points_balance) }} نقطة</span>
                    </div>
                </div>
                <a href="{{ route('admin.users.show', $verification->user) }}" class="block mt-4 text-center text-blue-600 hover:underline text-sm">
                    عرض ملف المستخدم الكامل →
                </a>
            </div>
            @if($verification->verification_status == 'pending' && !$verification->id_card_number)
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h3 class="font-bold text-yellow-800">⚠️ بيانات التوثيق غير مكتملة</h3>
            <p class="text-sm text-yellow-700">لم يتم إدخال بيانات الهوية وصور البطاقة بعد</p>
        </div>
        <a href="{{ route('admin.verifications.complete', $verification) }}" 
           class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
            إكمال البيانات
        </a>
    </div>
</div>
@endif
            <!-- ID Card Images -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>🪪</span> صور بطاقة الهوية
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($verification->id_card_image_front)
                    <div>
                        <p class="text-sm font-medium mb-2">الوجه الأمامي</p>
                        <img src="{{ Storage::url($verification->id_card_image_front) }}" 
                             class="w-full rounded-lg shadow-md cursor-pointer hover:opacity-90 transition"
                             onclick="window.open(this.src)">
                    </div>
                    @endif
                    @if($verification->id_card_image_back)
                    <div>
                        <p class="text-sm font-medium mb-2">الوجه الخلفي</p>
                        <img src="{{ Storage::url($verification->id_card_image_back) }}" 
                             class="w-full rounded-lg shadow-md cursor-pointer hover:opacity-90 transition"
                             onclick="window.open(this.src)">
                    </div>
                    @endif
                </div>
                @if(!$verification->id_card_image_front && !$verification->id_card_image_back)
                <p class="text-gray-500 text-center py-4">لا توجد صور مرفوعة</p>
                @endif
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Verification Details -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>📋</span> معلومات الطلب
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">رقم الطلب:</span>
                        <span class="font-mono">#{{ $verification->id }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">رقم الهوية:</span>
                        <span class="font-mono">{{ $verification->id_card_number ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">الحالة:</span>
                        <span>
                            @if($verification->verification_status == 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⏳ قيد المراجعة</span>
                            @elseif($verification->verification_status == 'verified')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ موثق</span>
                            @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ مرفوض</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">تاريخ الطلب:</span>
                        <span>{{ $verification->created_at->format('Y/m/d H:i:s') }}</span>
                    </div>
                    @if($verification->verified_at)
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">تاريخ المراجعة:</span>
                        <span>{{ $verification->verified_at->format('Y/m/d H:i:s') }}</span>
                    </div>
                    @endif
                    @if($verification->verified_by)
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-500">تمت المراجعة بواسطة:</span>
                        <span>{{ $verification->verifiedBy->name ?? '—' }}</span>
                    </div>
                    @endif
                    @if($verification->rejection_reason)
                    <div class="py-2 border-b">
                        <span class="text-gray-500 block mb-1">سبب الرفض:</span>
                        <span class="text-red-600">{{ $verification->rejection_reason }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Action Buttons -->
            @if($verification->verification_status == 'pending')
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <span>⚙️</span> إجراءات المراجعة
                </h3>
                
                <!-- Approve Button -->
                <form action="{{ route('admin.verifications.approve', $verification) }}" method="POST" class="mb-3">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700"
                            onclick="return confirm('هل أنت متأكد من قبول طلب التوثيق؟')">
                        ✅ قبول التوثيق
                    </button>
                </form>
                
                <!-- Reject Form -->
                <form action="{{ route('admin.verifications.reject', $verification) }}" method="POST" id="rejectForm">
                    @csrf
                    <textarea name="rejection_reason" rows="3" 
                              class="w-full px-3 py-2 border rounded-lg mb-2 focus:outline-none focus:ring-2 focus:ring-red-500"
                              placeholder="سبب الرفض... (مطلوب)" required></textarea>
                    <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700"
                            onclick="return confirm('هل أنت متأكد من رفض طلب التوثيق؟')">
                        ❌ رفض التوثيق
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection