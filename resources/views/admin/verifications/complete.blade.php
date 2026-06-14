{{-- resources/views/admin/verifications/complete.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إكمال بيانات التوثيق')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold">📝 إكمال بيانات التوثيق</h1>
                    <p class="text-blue-100 mt-1">للمستخدم: {{ $verification->user->name }}</p>
                </div>
                <a href="{{ route('admin.verifications.index') }}" class="text-white hover:text-blue-200">
                    ← العودة
                </a>
            </div>
        </div>
        
        <!-- Form -->
        <div class="p-6">
            <form action="{{ route('admin.verifications.complete.store', $verification) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="space-y-6">
                    <!-- رقم الهوية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">رقم الهوية *</label>
                        <input type="text" name="id_card_number" 
                               value="{{ old('id_card_number', $verification->id_card_number ?? '') }}"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('id_card_number') border-red-500 @enderror"
                               placeholder="أدخل رقم بطاقة الهوية" required>
                        @error('id_card_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">رقم بطاقة الهوية الخاص بالمستخدم</p>
                    </div>
                    
                    <!-- صورة البطاقة الأمامية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">صورة الوجه الأمامي للبطاقة *</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer"
                             onclick="document.getElementById('front_image').click()">
                            <input type="file" name="id_card_image_front" id="front_image" accept="image/*" class="hidden" onchange="previewImage(this, 'front_preview')" required>
                            <div id="front_preview" class="text-center">
                                @if($verification->id_card_image_front)
                                <img src="{{ Storage::url($verification->id_card_image_front) }}" class="mx-auto max-h-48 rounded-lg shadow-md mb-2">
                                <p class="text-sm text-gray-500">الصورة الحالية - ارفع صورة جديدة لاستبدالها</p>
                                @else
                                <div class="text-4xl mb-2">📷</div>
                                <p class="text-gray-500">انقر لاختيار صورة الوجه الأمامي</p>
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG (حد أقصى 2MB)</p>
                                @endif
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
                            <input type="file" name="id_card_image_back" id="back_image" accept="image/*" class="hidden" onchange="previewImage(this, 'back_preview')" required>
                            <div id="back_preview" class="text-center">
                                @if($verification->id_card_image_back)
                                <img src="{{ Storage::url($verification->id_card_image_back) }}" class="mx-auto max-h-48 rounded-lg shadow-md mb-2">
                                <p class="text-sm text-gray-500">الصورة الحالية - ارفع صورة جديدة لاستبدالها</p>
                                @else
                                <div class="text-4xl mb-2">📷</div>
                                <p class="text-gray-500">انقر لاختيار صورة الوجه الخلفي</p>
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG (حد أقصى 2MB)</p>
                                @endif
                            </div>
                        </div>
                        @error('id_card_image_back')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Notice -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-6">
                    <p class="text-yellow-800 text-sm flex items-center gap-2">
                        <span>⚠️</span> بعد حفظ البيانات، سيتم إرسال الطلب للمراجعة. يمكنك قبوله أو رفضه من صفحة التفاصيل.
                    </p>
                </div>
                
                <!-- Submit Button -->
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <a href="{{ route('admin.verifications.index') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        إلغاء
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        💾 حفظ البيانات وإرسال للمراجعة
                    </button>
                </div>
            </form>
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