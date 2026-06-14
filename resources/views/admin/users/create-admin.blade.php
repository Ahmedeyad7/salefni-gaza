@extends('admin.layouts.app')

@section('title', 'إضافة مستخدم جديد')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">➕ إضافة مستخدم جديد</h2>
            <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700">
                ← العودة للقائمة
            </a>
        </div>

        <form action="{{ route('admin.admins.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- الاسم -->
                <div>
                    <label class="block text-sm font-medium mb-1">الاسم الكامل *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- رقم الهاتف -->
                <div>
                    <label class="block text-sm font-medium mb-1">رقم الهاتف *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required dir="ltr"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- البريد الإلكتروني -->
                <div>
                    <label class="block text-sm font-medium mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" value="{{ old('email') }}" dir="ltr"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- كلمة المرور -->
                <div>
                    <label class="block text-sm font-medium mb-1">كلمة المرور *</label>
                    <input type="password" name="password" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- تأكيد كلمة المرور -->
                <div>
                    <label class="block text-sm font-medium mb-1">تأكيد كلمة المرور *</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- المنطقة -->
                <div>
                    <label class="block text-sm font-medium mb-1">المنطقة *</label>
                    <select name="location_area"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">اختر المنطقة</option>
                        <option value="شمال غزة" {{ old('location_area') == 'شمال غزة' ? 'selected' : '' }}>شمال غزة
                        </option>
                        <option value="غزة" {{ old('location_area') == 'غزة' ? 'selected' : '' }}>غزة</option>
                        <option value="الوسطى" {{ old('location_area') == 'الوسطى' ? 'selected' : '' }}>الوسطى</option>
                        <option value="خان يونس" {{ old('location_area') == 'خان يونس' ? 'selected' : '' }}>خان يونس
                        </option>
                        <option value="رفح" {{ old('location_area') == 'رفح' ? 'selected' : '' }}>رفح</option>
                    </select>
                    @error('location_area')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- الحي/المخيم -->
                <div>
                    <label class="block text-sm font-medium mb-1">الحي/المخيم</label>
                    <input type="text" name="neighborhood" value="{{ old('neighborhood') }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="مثال: الشجاعية، جباليا...">
                    @error('neighborhood')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">الصورة الشخصية</label>
                    <input type="file" name="avatar" accept="image/*"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">الصيغ المسموحة: JPG, PNG, GIF (حد أقصى 2MB)</p>
                    @error('avatar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <!-- الرصيد الافتتاحي للنقاط -->
                <div>
                    <label class="block text-sm font-medium mb-1">رصيد النقاط الافتتاحي</label>
                    <input type="number" name="points_balance" value="{{ old('points_balance', 50) }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">الافتراضي: 50 نقطة</p>
                    @error('points_balance')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- نوع المستخدم -->
                <div>
                    <label class="block text-sm font-medium mb-1">نوع المستخدم</label>
                    <select name="is_admin"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="0" {{ old('is_admin') == '0' ? 'selected' : '' }}>👤 مستخدم عادي</option>
                        <option value="1" {{ old('is_admin') == '1' ? 'selected' : '' }}>👑 مدير</option>
                    </select>
                </div>

                <!-- الحالة -->
                <div>
                    <label class="block text-sm font-medium mb-1">الحالة</label>
                    <select name="is_active"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>✅ نشط</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>⚫ غير نشط</option>
                    </select>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-6">
                <p class="text-yellow-800 text-sm">
                    ⚠️ ملاحظة: المستخدم العادي يمكنه استخدام المنصة بشكل طبيعي (إضافة سلع، مقايضة، إلخ).
                    المدير لديه صلاحية الوصول إلى لوحة التحكم بالكامل.
                </p>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                    إلغاء
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    ➕ إضافة مستخدم
                </button>
            </div>
        </form>
    </div>
@endsection
