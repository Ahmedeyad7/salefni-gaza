{{-- resources/views/admin/categories/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تعديل تصنيف - ' . $category->name)

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">✏️ تعديل التصنيف</h2>
            <p class="text-gray-500 text-sm mt-1">تعديل بيانات التصنيف</p>
        </div>
        <a href="{{ route('admin.categories.show', $category) }}" class="text-gray-500 hover:text-gray-700">
            ← العودة للتفاصيل
        </a>
    </div>
    
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- اسم التصنيف -->
            <div>
                <label class="block text-sm font-medium mb-1">اسم التصنيف *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- الأيقونة -->
            <div>
                <label class="block text-sm font-medium mb-1">الأيقونة (Emoji)</label>
                <input type="text" name="icon" value="{{ old('icon', $category->icon ?? '📦') }}" maxlength="10"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">استخدم إيموجي مناسب للتصنيف</p>
            </div>
            
            <!-- التصنيف الأب -->
            <div>
                <label class="block text-sm font-medium mb-1">التصنيف الأب (اختياري)</label>
                <select name="parent_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">— تصنيف رئيسي —</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('parent_id', $category->parent_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- ترتيب العرض -->
            <div>
                <label class="block text-sm font-medium mb-1">ترتيب العرض</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0"
                       class="w-full px-4 py-2 border rounded-lg">
                <p class="text-xs text-gray-500 mt-1">الأرقام الأصغر تظهر أولاً</p>
            </div>
            
            <!-- الحالة -->
            <div>
                <label class="block text-sm font-medium mb-1">الحالة</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="is_active" value="1" {{ old('is_active', $category->is_active) == 1 ? 'checked' : '' }}>
                        <span>✅ مفعل</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="is_active" value="0" {{ old('is_active', $category->is_active) == 0 ? 'checked' : '' }}>
                        <span>⛔ معطل</span>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- معلومات إضافية -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-6">
            <h3 class="font-bold text-yellow-800 mb-2 flex items-center gap-2">
                <span>⚠️</span> ملاحظة
            </h3>
            <ul class="text-sm text-yellow-700 space-y-1">
                <li>• تغيير التصنيف الأب سيؤثر على ترتيب ظهور التصنيف</li>
                <li>• تعطيل التصنيف سيخفي جميع السلع التابعة له عن المستخدمين</li>
            </ul>
        </div>
        
        <!-- أزرار الإجراء -->
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.categories.show', $category) }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50 transition">
                إلغاء
            </a>
            <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg hover:bg-blue-700 transition">
                💾 حفظ التغييرات
            </button>
        </div>
    </form>
</div>
@endsection