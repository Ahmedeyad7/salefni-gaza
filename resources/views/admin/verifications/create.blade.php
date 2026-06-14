{{-- resources/views/user/verification/create.blade.php --}}
@extends('layouts.app')

@section('title', 'توثيق الهوية')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 text-white">
            <h1 class="text-2xl font-bold">🪪 توثيق الهوية</h1>
            <p class="text-blue-100 mt-1">قم بتوثيق حسابك لزيادة الثقة والمصداقية</p>
        </div>
        
        <!-- Benefits -->
        <div class="bg-green-50 border-b border-green-200 px-6 py-4">
            <h3 class="font-bold text-green-800 mb-2 flex items-center gap-2">
                <span>✨</span> مزايا التوثيق
            </h3>
            <ul class="text-sm text-green-700 space-y-1">
                <li>• ✅ زيادة ثقة المستخدمين الآخرين فيك</li>
                <li>• 🎁 الحصول على 100 نقطة إضافية عند التوثيق</li>
                <li>• 🔒 رفع الحد الأقصى لقيمة السلع التي يمكنك عرضها</li>
                <li>• ⭐ ظهور علامة موثوق بجانب اسمك</li>
            </ul>
        </div>
        
        <!-- Form -->
        <div class="p-6">
            @if($verification && $verification->verification_status == 'pending')
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="text-2xl">⏳</div>
                    <div>
                        <h3 class="font-bold text-yellow-800">طلبك قيد المراجعة</h3>
                        <p class="text-sm text-yellow-700">تم إرسال طلب التوثيق الخاص بك وسيتم مراجعته قريباً</p>
                        <a href="{{ route('user.verification.status') }}" class="inline-block mt-2 text-yellow-800 hover:underline text-sm">
                            عرض حالة الطلب →
                        </a>
                    </div>
                </div>
            </div>
            @endif
            
            @if($verification && $verification->verification_status == 'verified')
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="text-2xl">✅</div>
                    <div>
                        <h3 class="font-bold text-green-800">حسابك موثق!</h3>
                        <p class="text-sm text-green-700">تم توثيق هويتك بنجاح</p>
                    </div>
                </div>
            </div>
            @endif
            
            @if(!$verification || $verification->verification_status == 'rejected')
            <form action="{{ route('user.verification.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                @if($verification && $verification->verification_status == 'rejected')
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="text-2xl">❌</div>
                        <div>
                            <h3 class="font-bold text-red-800">تم رفض طلبك السابق</h3>
                            <p class="text-sm text-red-700">سبب الرفض: {{ $verification->rejection_reason }}</p>
                            <p class="text-sm text-red-700 mt-1">يمكنك إعادة تقديم الطلب بالبيانات الصحيحة</p>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="space-y-6">
                    <!-- رقم الهوية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">رقم الهوية *</label>
                        <input type="text" name="id_card_number" 
                               value="{{ old('id_card_number', $verification->id_card_number ?? '') }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('id_card_number') border-red-500 @enderror"
                               placeholder="أدخل رقم بطاقة الهوية الخاصة بك" required>
                        @error('id_card_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">سيتم استخدام رقم الهوية للتحقق من هويتك</p>
                    </div>
                    
                    <!-- صورة البطاقة الأمامية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">صورة الوجه الأمامي للبطاقة *</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer"
                             onclick="document.getElementById('front_image').click()">
                            <input type="file" name="id_card_image_front" id="front_image" accept="image/*" class="hidden" onchange="previewImage(this, 'front_preview')">
                            <div id="front_preview" class="text-center">
                                <div class="text-4xl mb-2">📷</div>
                                <p class="text-gray-500">انقر لاختيار صورة الوجه الأمامي</p>
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG (حد أقصى 2MB)</p>
                            </div>
                        </div>
                        @error('id_card_image_front')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- صورة البطاقة الخلفية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">صورة الوجه الخلفي للبطاقة *</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer"
                             onclick="document.getElementById('back_image').click()">
                            <input type="file" name="id_card_image_back" id="back_image" accept="image/*" class="hidden" onchange="previewImage(this, 'back_preview')">
                            <div id="back_preview" class="text-center">
                                <div class="text-4xl mb-2">📷</div>
                                <p class="text-gray-500">انقر لاختيار صورة الوجه الخلفي</p>
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG (حد أقصى 2MB)</p>
                            </div>
                        </div>
                        @error('id_card_image_back')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Notice -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
                    <p class="text-blue-800 text-sm flex items-center gap-2">
                        <span>🔒</span> جميع البيانات مشفرة ومحمية، ولن يتم مشاركتها مع أي طرف ثالث.
                    </p>
                </div>
                
                <!-- Submit Button -->
                <div class="mt-6">
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                        إرسال طلب التوثيق
                    </button>
                </div>
            </form>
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
                <p class="text-sm text-green-600 mt-2">✓ تم اختيار الصورة</p>
            `;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection