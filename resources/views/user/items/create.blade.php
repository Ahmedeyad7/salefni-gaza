{{-- resources/views/user/items/create.blade.php --}}
@extends('layouts.app')

@section('title', 'إضافة سلعة جديدة')

@section('content')
<div class="bg-white min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" style="margin-top: 120px">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="font-amiri text-4xl font-bold text-pal-black mb-2">➕ إضافة سلعة جديدة</h1>
            <p class="text-gray-500">أضف سلعة أو خدمة للمقايضة</p>
        </div>
        
        <!-- Form -->
        <div class="bg-pal-cream rounded-3xl p-8 shadow-lg">
            <form action="{{ route('user.items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="space-y-6">
                    <!-- اسم السلعة -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag ml-1 text-pal-green"></i> اسم السلعة *
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green focus:border-transparent"
                               placeholder="مثال: حقيبة مدرسية جديدة">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- التصنيف -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-folder ml-1 text-pal-green"></i> التصنيف *
                            </label>
                            <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green" required>
                                <option value="">اختر التصنيف</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->icon ?? '📁' }} {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- السعر بالنقاط -->
                        {{-- <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-coins ml-1 text-pal-green"></i> السعر (نقاط) *
                            </label>
                            <input type="number" name="requested_points" value="{{ old('requested_points', 100) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green">
                            @error('requested_points')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div> --}}
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- الحالة -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-clipboard-list ml-1 text-pal-green"></i> حالة السلعة *
                            </label>
                            <select name="condition" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green">
                                <option value="جديد" {{ old('condition') == 'جديد' ? 'selected' : '' }}>✨ جديد</option>
                                <option value="مثل جديد" {{ old('condition') == 'مثل جديد' ? 'selected' : '' }}>👍 مثل جديد</option>
                                <option value="جيد" {{ old('condition') == 'جيد' ? 'selected' : '' }}>📦 جيد</option>
                                <option value="مقبول" {{ old('condition') == 'مقبول' ? 'selected' : '' }}>🔄 مقبول</option>
                            </select>
                            @error('condition')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- نوع السلعة -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-box ml-1 text-pal-green"></i> نوع السلعة
                            </label>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="is_service" value="0" {{ old('is_service', 0) == 0 ? 'checked' : '' }}>
                                    <span>📦 سلعة</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="is_service" value="1" {{ old('is_service') == 1 ? 'checked' : '' }}>
                                    <span>🔧 خدمة</span>
                                </label>
                            </div>
                            @error('is_service')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- الكمية -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-cubes ml-1 text-pal-green"></i> الكمية المتاحة
                        </label>
                        <input type="number" name="quantity_available" value="{{ old('quantity_available', 1) }}" min="1"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green">
                        @error('quantity_available')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">كمية السلعة المتاحة للمقايضة</p>
                    </div>
                    
                    <!-- وصف السلعة -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left ml-1 text-pal-green"></i> وصف السلعة *
                        </label>
                        <textarea name="description" rows="6" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green"
                                  placeholder="وصف تفصيلي للسلعة... اذكر المواصفات والحالة وأي معلومات مهمة للمقايضة">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- رفع الصور -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-image ml-1 text-pal-green"></i> صور السلعة
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-pal-green transition cursor-pointer"
                             onclick="document.getElementById('images-input').click()">
                            <input type="file" name="images[]" id="images-input" multiple accept="image/*" class="hidden" onchange="previewImages(this)">
                            <div id="image-preview" class="grid grid-cols-2 md:grid-cols-5 gap-4">
                                <div class="text-center">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-500 text-sm">انقر لاختيار الصور</p>
                                    <p class="text-xs text-gray-400">يمكنك اختيار ما يصل إلى 5 صور</p>
                                </div>
                            </div>
                        </div>
                        @error('images')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Submit Buttons -->
                <div class="flex justify-end gap-3 mt-8 pt-6 border-t">
                    <a href="{{ route('user.items.index') }}" class="px-6 py-2 border border-gray-300 rounded-full hover:bg-gray-50 transition">
                        إلغاء
                    </a>
                    <button type="submit" class="bg-pal-green hover:bg-pal-green-light text-white px-8 py-2 rounded-full transition transform hover:scale-105">
                        <i class="fas fa-save ml-2"></i> إضافة السلعة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImages(input) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    if (input.files) {
        const files = Array.from(input.files);
        
        if (files.length > 5) {
            alert('يمكنك اختيار 5 صور كحد أقصى');
            input.value = '';
            return;
        }
        
        files.forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative group';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-24 object-cover rounded-lg">
                        <button type="button" onclick="removeImage(this, ${index})" 
                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hidden group-hover:flex">
                            ✕
                        </button>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            }
        });
        
        if (files.length === 0) {
            preview.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500 text-sm">انقر لاختيار الصور</p>
                    <p class="text-xs text-gray-400">يمكنك اختيار ما يصل إلى 5 صور</p>
                </div>
            `;
        }
    }
}

function removeImage(button, index) {
    const input = document.getElementById('images-input');
    const dt = new DataTransfer();
    const files = Array.from(input.files);
    
    files.splice(index, 1);
    files.forEach(file => dt.items.add(file));
    input.files = dt.files;
    
    previewImages(input);
}
</script>
@endsection