{{-- resources/views/user/items/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'تعديل السلعة - ' . $item->name)

@section('content')
<div class="bg-white min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" style="margin-top: 120px">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="font-amiri text-4xl font-bold text-pal-black mb-2">✏️ تعديل السلعة</h1>
            <p class="text-gray-500">{{ $item->name }}</p>
        </div>
        
        <!-- Form -->
        <div class="bg-pal-cream rounded-3xl p-8 shadow-lg">
            <form action="{{ route('user.items.update', $item) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- اسم السلعة -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">اسم السلعة *</label>
                        <input type="text" name="name" value="{{ old('name', $item->name) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green">
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- التصنيف -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">التصنيف *</label>
                            <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl" required>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $item->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->icon ?? '📁' }} {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- السعر -->
                        {{-- <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">السعر (نقاط) *</label>
                            <input type="number" name="requested_points" value="{{ old('requested_points', $item->requested_points) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                        </div> --}}
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- الحالة -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">حالة السلعة *</label>
                            <select name="condition" class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                                <option value="جديد" {{ $item->condition == 'جديد' ? 'selected' : '' }}>✨ جديد</option>
                                <option value="مثل جديد" {{ $item->condition == 'مثل جديد' ? 'selected' : '' }}>👍 مثل جديد</option>
                                <option value="جيد" {{ $item->condition == 'جيد' ? 'selected' : '' }}>📦 جيد</option>
                                <option value="مقبول" {{ $item->condition == 'مقبول' ? 'selected' : '' }}>🔄 مقبول</option>
                            </select>
                        </div>
                        
                        <!-- نوع السلعة -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">نوع السلعة</label>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="is_service" value="0" {{ !$item->is_service ? 'checked' : '' }}>
                                    <span>📦 سلعة</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="is_service" value="1" {{ $item->is_service ? 'checked' : '' }}>
                                    <span>🔧 خدمة</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- الكمية -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">الكمية المتاحة</label>
                        <input type="number" name="quantity_available" value="{{ old('quantity_available', $item->quantity_available) }}" min="1"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                    </div>
                    
                    <!-- الوصف -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">وصف السلعة *</label>
                        <textarea name="description" rows="6" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl">{{ old('description', $item->description) }}</textarea>
                    </div>
                    
                    <!-- الصور الحالية -->
                    @if($item->images && count($item->images) > 0)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">الصور الحالية</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($item->images as $index => $image)
                            <div class="relative group">
                                <img src="{{ Storage::url($image) }}" class="w-full h-32 object-cover rounded-lg">
                                <label class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs cursor-pointer hover:bg-red-600">
                                    <input type="checkbox" name="remove_images[]" value="{{ $index }}" class="hidden">
                                    ✕
                                </label>
                            </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mt-2">حدد الصور التي تريد حذفها</p>
                    </div>
                    @endif
                    
                    <!-- إضافة صور جديدة -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">إضافة صور جديدة</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-pal-green transition cursor-pointer"
                             onclick="document.getElementById('images-input').click()">
                            <input type="file" name="images[]" id="images-input" multiple accept="image/*" class="hidden" onchange="previewImages(this)">
                            <div id="image-preview" class="grid grid-cols-2 md:grid-cols-5 gap-4">
                                <div class="text-center">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-500 text-sm">انقر لإضافة صور جديدة</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Buttons -->
                <div class="flex justify-end gap-3 mt-8 pt-6 border-t">
                    <a href="{{ route('user.items.index') }}" class="px-6 py-2 border border-gray-300 rounded-full hover:bg-gray-50 transition">
                        إلغاء
                    </a>
                    <button type="submit" class="bg-pal-green hover:bg-pal-green-light text-white px-8 py-2 rounded-full transition transform hover:scale-105">
                        <i class="fas fa-save ml-2"></i> حفظ التغييرات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImages(input) {
    const preview = document.getElementById('image-preview');
    
    if (input.files && input.files.length > 0) {
        preview.innerHTML = '';
        Array.from(input.files).forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-24 object-cover rounded-lg">`;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            }
        });
    }
}
</script>
@endsection