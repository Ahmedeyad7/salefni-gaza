{{-- resources/views/admin/items/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إضافة سلعة جديدة')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">➕ إضافة سلعة جديدة</h2>
            <p class="text-gray-500 text-sm mt-1">إضافة سلعة أو خدمة جديدة للمنصة</p>
        </div>
        <a href="{{ route('admin.items.index') }}" class="text-gray-500 hover:text-gray-700">
            ← العودة للقائمة
        </a>
    </div>
    
    <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- اسم السلعة -->
            <div>
                <label class="block text-sm font-medium mb-1">اسم السلعة *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                       placeholder="مثال: طحين أبيض 5 كيلو">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- التصنيف -->
            <div>
                <label class="block text-sm font-medium mb-1">التصنيف *</label>
                <select name="category_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('category_id') border-red-500 @enderror">
                    <option value="">اختر التصنيف</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->icon }} {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- البائع -->
            <div>
                <label class="block text-sm font-medium mb-1">البائع *</label>
                <select name="seller_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('seller_id') border-red-500 @enderror">
                    <option value="">اختر البائع</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('seller_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->phone }})
                    </option>
                    @endforeach
                </select>
                @error('seller_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- السعر بالنقاط -->
            <div>
                <label class="block text-sm font-medium mb-1">السعر (نقاط) *</label>
                <input type="number" name="requested_points" value="{{ old('requested_points', 100) }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('requested_points') border-red-500 @enderror"
                       placeholder="مثال: 100">
                @error('requested_points')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- الحالة (Condition) -->
            <div>
                <label class="block text-sm font-medium mb-1">حالة السلعة *</label>
                <select name="condition" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="جديد" {{ old('condition') == 'جديد' ? 'selected' : '' }}>✨ جديد</option>
                    <option value="مثل جديد" {{ old('condition') == 'مثل جديد' ? 'selected' : '' }}>👍 مثل جديد</option>
                    <option value="جيد" {{ old('condition') == 'جيد' ? 'selected' : '' }}>📦 جيد</option>
                    <option value="مقبول" {{ old('condition') == 'مقبول' ? 'selected' : '' }}>🔄 مقبول</option>
                </select>
                @error('condition')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- حالة العرض (Status) -->
            <div>
                <label class="block text-sm font-medium mb-1">حالة العرض *</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>✅ متاحة - معروضة للجميع</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>⏳ قيد الانتظار - غير منشورة بعد</option>
                    <option value="bartered" {{ old('status') == 'bartered' ? 'selected' : '' }}>🔄 تمت المقايضة</option>
                    <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>⏰ منتهية الصلاحية</option>
                    <option value="removed" {{ old('status') == 'removed' ? 'selected' : '' }}>🗑️ محذوفة</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">"متاحة" تعني أن السلعة معروضة للمستخدمين</p>
            </div>
            
            <!-- نوع السلعة (سلعة / خدمة) -->
            <div>
                <label class="block text-sm font-medium mb-1">نوع السلعة</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="is_service" value="0" {{ old('is_service', 0) == 0 ? 'checked' : '' }}>
                        <span>📦 سلعة مادية</span>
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
            
            <!-- الكمية المتاحة -->
            <div>
                <label class="block text-sm font-medium mb-1">الكمية المتاحة</label>
                <input type="number" name="quantity_available" value="{{ old('quantity_available', 1) }}" min="1"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('quantity_available')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">كمية السلعة المتاحة للمقايضة</p>
            </div>
            
            <!-- وصف السلعة -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">وصف السلعة *</label>
                <textarea name="description" rows="6" required
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                          placeholder="وصف تفصيلي للسلعة... اذكر المواصفات والحالة وأي معلومات مهمة للمقايضة">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- رفع الصور -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">صور السلعة</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer"
                     onclick="document.getElementById('images-input').click()">
                    <input type="file" name="images[]" id="images-input" multiple accept="image/*" class="hidden" onchange="previewImages(this)">
                    <div class="text-4xl mb-2">🖼️</div>
                    <p class="text-gray-500">انقر لاختيار صور السلعة</p>
                    <p class="text-xs text-gray-400 mt-1">يمكنك اختيار ما يصل إلى 5 صور، الحد الأقصى لكل صورة 2MB</p>
                </div>
                <div id="image-preview" class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-4"></div>
                @error('images')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                @error('images.*')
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
                <li>• السلعة ستظهر للمستخدمين فوراً إذا اخترت حالة "متاحة"</li>
                <li>• يمكنك إضافة ما يصل إلى 5 صور للسلعة</li>
                <li>• النقاط تحدد قيمة السلعة في نظام المقايضة</li>
                <li>• يمكن تعديل جميع البيانات لاحقاً من صفحة تعديل السلعة</li>
            </ul>
        </div>
        
        <!-- أزرار الإجراء -->
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.items.index') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50 transition">
                إلغاء
            </a>
            <button type="submit" class="bg-green-600 text-white px-8 py-2 rounded-lg hover:bg-green-700 transition">
                ➕ إضافة السلعة
            </button>
        </div>
    </form>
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
            if (!file.type.startsWith('image/')) return;
            
            if (file.size > 2 * 1024 * 1024) {
                alert(`الصورة ${index + 1} حجمها يتجاوز 2MB`);
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative border rounded-lg p-2 bg-white';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-28 object-cover rounded">
                    <button type="button" onclick="removeImage(this, '${file.name}')" 
                            class="absolute top-0 right-0 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs transform translate-x-1 -translate-y-1">
                        ✕
                    </button>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
}

function removeImage(button, fileName) {
    button.closest('.relative').remove();
    
    // إزالة الملف من input
    const input = document.getElementById('images-input');
    const dt = new DataTransfer();
    const files = Array.from(input.files);
    
    files.forEach(file => {
        if (file.name !== fileName) {
            dt.items.add(file);
        }
    });
    
    input.files = dt.files;
}
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection