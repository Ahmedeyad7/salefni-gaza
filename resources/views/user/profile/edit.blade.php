{{-- resources/views/user/profile/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'تعديل الملف الشخصي')

@section('content')
<div class="max-w-3xl mx-auto" style=" margin-bottom: 80px;">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 text-white" style="margin-top: 120px;">
            <h1 class="text-xl font-bold">✏️ تعديل الملف الشخصي</h1>
            <p class="text-blue-100 text-sm">قم بتحديث بياناتك الشخصية</p>
        </div>
        
        <div class="p-6">
            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- الصورة الشخصية -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2">الصورة الشخصية</label>
                        <div class="flex items-center gap-6">
                            <img src="{{ $user->avatar_url }}" 
                                 class="w-24 h-24 rounded-full object-cover border-2 border-gray-200">
                            <div class="flex-1">
                                <input type="file" name="avatar" accept="image/*"
                                       class="w-full text-sm text-gray-500 file:mr-2 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                @if($user->avatar)
                                <label class="flex items-center gap-2 mt-2">
                                    <input type="checkbox" name="remove_avatar" value="1">
                                    <span class="text-sm text-red-600">حذف الصورة الحالية</span>
                                </label>
                                @endif
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG (حد أقصى 2MB)</p>
                            </div>
                        </div>
                        @error('avatar')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- الاسم -->
                    <div>
                        <label class="block text-sm font-medium mb-1">الاسم الكامل *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- رقم الهاتف -->
                    <div>
                        <label class="block text-sm font-medium mb-1">رقم الهاتف *</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required dir="ltr"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- البريد الإلكتروني -->
                    <div>
                        <label class="block text-sm font-medium mb-1">البريد الإلكتروني (اختياري)</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" dir="ltr"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- المنطقة -->
                    <div>
                        <label class="block text-sm font-medium mb-1">المنطقة *</label>
                        <select name="location_area" class="w-full px-4 py-2 border rounded-lg" required>
                            <option value="شمال غزة" {{ $user->location_area == 'شمال غزة' ? 'selected' : '' }}>شمال غزة</option>
                            <option value="غزة" {{ $user->location_area == 'غزة' ? 'selected' : '' }}>غزة</option>
                            <option value="الوسطى" {{ $user->location_area == 'الوسطى' ? 'selected' : '' }}>الوسطى</option>
                            <option value="خان يونس" {{ $user->location_area == 'خان يونس' ? 'selected' : '' }}>خان يونس</option>
                            <option value="رفح" {{ $user->location_area == 'رفح' ? 'selected' : '' }}>رفح</option>
                        </select>
                        @error('location_area')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- الحي/المخيم -->
                    <div>
                        <label class="block text-sm font-medium mb-1">الحي/المخيم (اختياري)</label>
                        <input type="text" name="neighborhood" value="{{ old('neighborhood', $user->neighborhood) }}"
                               class="w-full px-4 py-2 border rounded-lg"
                               placeholder="مثال: الشجاعية، جباليا">
                        @error('neighborhood')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- أزرار الإجراء -->
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <a href="{{ route('user.profile.index') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        إلغاء
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        💾 حفظ التغييرات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection