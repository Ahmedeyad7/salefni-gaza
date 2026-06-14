{{-- resources/views/user/verification/resubmit.blade.php --}}
@extends('layouts.app')

@section('title', 'إعادة تقديم طلب التوثيق')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-orange-600 to-red-600 px-6 py-6 text-white">
            <h1 class="text-2xl font-bold">🔄 إعادة تقديم طلب التوثيق</h1>
            <p class="text-orange-100 mt-1">قم بتصحيح البيانات وإعادة إرسال الطلب</p>
        </div>
        
        <div class="p-6">
            @if($verification && $verification->verification_status == 'rejected')
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="text-2xl">❌</div>
                    <div>
                        <h3 class="font-bold text-red-800">سبب الرفض</h3>
                        <p class="text-sm text-red-700">{{ $verification->rejection_reason }}</p>
                    </div>
                </div>
            </div>
            
            <form action="{{ route('user.verification.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="space-y-6">
                    <!-- رقم الهوية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">رقم الهوية *</label>
                        <input type="text" name="id_card_number" 
                               value="{{ old('id_card_number', $verification->id_card_number) }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="أدخل رقم بطاقة الهوية الصحيح" required>
                    </div>
                    
                    <!-- الصورة الأمامية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">صورة الوجه الأمامي للبطاقة</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer"
                             onclick="document.getElementById('front_image').click()">
                            <input type="file" name="id_card_image_front" id="front_image" accept="image/*" class="hidden" onchange="previewImage(this, 'front_preview')">
                            <div id="front_preview" class="text-center">
                                @if($verification->id_card_image_front)
                                <img src="{{ Storage::url($verification->id_card_image_front) }}" class="mx-auto max-h-48 rounded-lg shadow-md mb-2">
                                <p class="text-sm text-gray-500">الصورة الحالية - اتركها فارغة للاحتفاظ بها</p>
                                @else
                                <div class="text-4xl mb-2">📷</div>
                                <p class="text-gray-500">انقر لاختيار صورة جديدة (اختياري)</p>
                                @endif
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">اتركه فارغاً للاحتفاظ بالصورة الحالية</p>
                    </div>
                    
                    <!-- الصورة الخلفية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">صورة الوجه الخلفي للبطاقة</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer"
                             onclick="document.getElementById('back_image').click()">
                            <input type="file" name="id_card_image_back" id="back_image" accept="image/*" class="hidden" onchange="previewImage(this, 'back_preview')">
                            <div id="back_preview" class="text-center">
                                @if($verification->id_card_image_back)
                                <img src="{{ Storage::url($verification->id_card_image_back) }}" class="mx-auto max-h-48 rounded-lg shadow-md mb-2">
                                <p class="text-sm text-gray-500">الصورة الحالية - اتركها فارغة للاحتفاظ بها</p>
                                @else
                                <div class="text-4xl mb-2">📷</div>
                                <p class="text-gray-500">انقر لاختيار صورة جديدة (اختياري)</p>
                                @endif
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">اتركه فارغاً للاحتفاظ بالصورة الحالية</p>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                        إعادة إرسال الطلب
                    </button>
                </div>
            </form>
            @else
            <div class="text-center py-8">
                <p class="text-gray-500">لا يوجد طلب مرفوض لإعادة تقديمه</p>
                <a href="{{ route('user.verification.create') }}" class="inline-block mt-4 text-blue-600 hover:underline">
                    تقديم طلب جديد ←
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" class="mx-auto max-h-48 rounded-lg shadow-md">
                <p class="text-sm text-green-600 mt-2">✓ تم اختيار صورة جديدة</p>
            `;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection