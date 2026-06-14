{{-- resources/views/admin/items/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تعديل سلعة - ' . $item->name)

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold">✏️ تعديل السلعة</h2>
        <a href="{{ route('admin.items.show', $item) }}" class="text-gray-500 hover:text-gray-700">
            ← العودة للتفاصيل
        </a>
    </div>
    
    <form action="{{ route('admin.items.update', $item) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- اسم السلعة -->
            <div>
                <label class="block text-sm font-medium mb-1">اسم السلعة *</label>
                <input type="text" name="name" value="{{ old('name', $item->name) }}" required
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- التصنيف -->
            <div>
                <label class="block text-sm font-medium mb-1">التصنيف *</label>
                <select name="category_id" class="w-full px-3 py-2 border rounded-lg">
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $item->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->icon }} {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- السعر بالنقاط -->
            <div>
                <label class="block text-sm font-medium mb-1">السعر (نقاط) *</label>
                <input type="number" name="requested_points" value="{{ old('requested_points', $item->requested_points) }}" required
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <!-- الحالة -->
            <div>
                <label class="block text-sm font-medium mb-1">الحالة *</label>
                <select name="condition" class="w-full px-3 py-2 border rounded-lg">
                    <option value="جديد" {{ $item->condition == 'جديد' ? 'selected' : '' }}>جديد</option>
                    <option value="مثل جديد" {{ $item->condition == 'مثل جديد' ? 'selected' : '' }}>مثل جديد</option>
                    <option value="جيد" {{ $item->condition == 'جيد' ? 'selected' : '' }}>جيد</option>
                    <option value="مقبول" {{ $item->condition == 'مقبول' ? 'selected' : '' }}>مقبول</option>
                </select>
            </div>
            
            <!-- نوع السلعة -->
            <div>
                <label class="block text-sm font-medium mb-1">نوع السلعة</label>
                <select name="is_service" class="w-full px-3 py-2 border rounded-lg">
                    <option value="0" {{ !$item->is_service ? 'selected' : '' }}>📦 سلعة</option>
                    <option value="1" {{ $item->is_service ? 'selected' : '' }}>🔧 خدمة</option>
                </select>
            </div>
            
            <!-- الكمية -->
            <div>
                <label class="block text-sm font-medium mb-1">الكمية المتاحة</label>
                <input type="number" name="quantity_available" value="{{ old('quantity_available', $item->quantity_available) }}"
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <!-- وصف السلعة -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">وصف السلعة *</label>
                <textarea name="description" rows="5" required
                          class="w-full px-3 py-2 border rounded-lg">{{ old('description', $item->description) }}</textarea>
            </div>
            
            <!-- الصور الحالية -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">الصور الحالية</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-3" id="current-images">
                    @if($item->images)
                        @foreach($item->images as $index => $image)
                        <div class="relative border rounded-lg p-2">
                            <img src="{{ Storage::url($image) }}" class="w-full h-32 object-cover rounded">
                            <button type="button" onclick="removeImage({{ $index }})" 
                                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">
                                ✕
                            </button>
                        </div>
                        @endforeach
                    @endif
                </div>
                <input type="hidden" name="existing_images" id="existing_images" value='@json($item->images ?? [])'>
            </div>
            
            <!-- إضافة صور جديدة -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">إضافة صور جديدة</label>
                <input type="file" name="images[]" multiple accept="image/*"
                       class="w-full px-3 py-2 border rounded-lg">
                <p class="text-xs text-gray-500 mt-1">يمكنك اختيار عدة صور في نفس الوقت</p>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.items.show', $item) }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                إلغاء
            </a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                💾 حفظ التغييرات
            </button>
        </div>
    </form>
</div>

<script>
function removeImage(index) {
    let images = JSON.parse(document.getElementById('existing_images').value || '[]');
    images.splice(index, 1);
    document.getElementById('existing_images').value = JSON.stringify(images);
    
    // إعادة تحميل معرض الصور
    const container = document.getElementById('current-images');
    if (container) {
        container.innerHTML = '';
        images.forEach((image, idx) => {
            container.innerHTML += `
                <div class="relative border rounded-lg p-2">
                    <img src="/storage/${image}" class="w-full h-32 object-cover rounded">
                    <button type="button" onclick="removeImage(${idx})" 
                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">
                        ✕
                    </button>
                </div>
            `;
        });
    }
}
</script>
@endsection