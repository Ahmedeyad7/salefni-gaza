{{-- resources/views/admin/categories/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إضافة تصنيف جديد')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">➕ إضافة تصنيف جديد</h2>
            <p class="text-gray-500 text-sm mt-1">إضافة تصنيف جديد للسلع والخدمات</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-700">
            ← العودة للقائمة
        </a>
    </div>
    
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- اسم التصنيف -->
            <div>
                <label class="block text-sm font-medium mb-1">اسم التصنيف *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                       placeholder="مثال: مواد غذائية">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- الأيقونة -->
            <div>
                <label class="block text-sm font-medium mb-1">الأيقونة (Emoji)</label>
                <input type="text" name="icon" value="{{ old('icon', '📦') }}" maxlength="10"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="مثال: 🍞، 📱، 👕">
                <p class="text-xs text-gray-500 mt-1">استخدم إيموجي مناسب للتصنيف</p>
                @error('icon')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- التصنيف الأب -->
            <div>
                <label class="block text-sm font-medium mb-1">التصنيف الأب (اختياري)</label>
                <select name="parent_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">— تصنيف رئيسي —</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('parent_id') == $cat->id ? 'selected' : '' }}>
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
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">الأرقام الأصغر تظهر أولاً</p>
                @error('sort_order')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- الحالة -->
            <div>
                <label class="block text-sm font-medium mb-1">الحالة</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="is_active" value="1" {{ old('is_active', 1) == 1 ? 'checked' : '' }}>
                        <span>✅ مفعل</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="is_active" value="0" {{ old('is_active') == 0 ? 'checked' : '' }}>
                        <span>⛔ معطل</span>
                    </label>
                </div>
                @error('is_active')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <!-- معلومات إضافية -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
            <h3 class="font-bold text-blue-800 mb-2 flex items-center gap-2">
                <span>ℹ️</span> معلومات مهمة
            </h3>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• التصنيفات تساعد المستخدمين في العثور على السلع بسهولة</li>
                <li>• يمكنك إنشاء تصنيفات رئيسية وتصنيفات فرعية</li>
                <li>• الأيقونة ستظهر بجانب اسم التصنيف في الموقع</li>
                <li>• التصنيفات المعطلة لن تظهر للمستخدمين</li>
            </ul>
        </div>
        
        <!-- أزرار الإجراء -->
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50 transition">
                إلغاء
            </a>
            <button type="submit" class="bg-green-600 text-white px-8 py-2 rounded-lg hover:bg-green-700 transition">
                ➕ إضافة التصنيف
            </button>
        </div>
    </form>
</div>
@endsection