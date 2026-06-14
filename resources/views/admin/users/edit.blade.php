@extends('admin.layouts.app')

@section('title', 'تعديل مستخدم - ' . $user->name)

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">✏️ تعديل بيانات المستخدم</h2>
            <a href="{{ route('admin.users.show', $user) }}" class="text-gray-500 hover:text-gray-700">
                ← العودة للتفاصيل
            </a>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- الاسم -->
                <div>
                    <label class="block text-sm font-medium mb-1">الاسم الكامل *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- رقم الهاتف -->
                <div>
                    <label class="block text-sm font-medium mb-1">رقم الهاتف *</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required dir="ltr"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- البريد الإلكتروني -->
                <div>
                    <label class="block text-sm font-medium mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" dir="ltr"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- كلمة المرور (اختياري) -->
                <div>
                    <label class="block text-sm font-medium mb-1">كلمة المرور الجديدة</label>
                    <input type="password" name="password"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="اتركه فارغاً إذا لا تريد التغيير">
                    <p class="text-xs text-gray-500 mt-1">اتركه فارغاً للحفاظ على كلمة المرور الحالية</p>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- المنطقة -->
                <div>
                    <label class="block text-sm font-medium mb-1">المنطقة *</label>
                    <select name="location_area"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="شمال غزة"
                            {{ old('location_area', $user->location_area) == 'شمال غزة' ? 'selected' : '' }}>شمال غزة
                        </option>
                        <option value="غزة" {{ old('location_area', $user->location_area) == 'غزة' ? 'selected' : '' }}>
                            غزة</option>
                        <option value="الوسطى"
                            {{ old('location_area', $user->location_area) == 'الوسطى' ? 'selected' : '' }}>الوسطى</option>
                        <option value="خان يونس"
                            {{ old('location_area', $user->location_area) == 'خان يونس' ? 'selected' : '' }}>خان يونس
                        </option>
                        <option value="رفح" {{ old('location_area', $user->location_area) == 'رفح' ? 'selected' : '' }}>
                            رفح</option>
                    </select>
                    @error('location_area')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- الحي/المخيم -->
                <div>
                    <label class="block text-sm font-medium mb-1">الحي/المخيم</label>
                    <input type="text" name="neighborhood" value="{{ old('neighborhood', $user->neighborhood) }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="مثال: الشجاعية، جباليا...">
                    @error('neighborhood')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">الصورة الشخصية الحالية</label>
                    <div class="flex items-center gap-4">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                            class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">
                        <div class="flex-1">
                            <input type="file" name="avatar" accept="image/*"
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-gray-500 mt-1">اتركه فارغاً للحفاظ على الصورة الحالية</p>
                        </div>
                        @if ($user->avatar)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="remove_avatar" value="1">
                                <span class="text-sm text-red-600">حذف الصورة</span>
                            </label>
                        @endif
                    </div>
                    @error('avatar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- رصيد النقاط -->
                <div>
                    <label class="block text-sm font-medium mb-1">رصيد النقاط</label>
                    <input type="number" name="points_balance" value="{{ old('points_balance', $user->points_balance) }}"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('points_balance')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- نوع المستخدم -->
                <div>
                    <label class="block text-sm font-medium mb-1">نوع المستخدم</label>
                    <select name="is_admin"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="0" {{ old('is_admin', $user->is_admin) == 0 ? 'selected' : '' }}>👤 مستخدم عادي
                        </option>
                        <option value="1" {{ old('is_admin', $user->is_admin) == 1 ? 'selected' : '' }}>👑 مدير
                        </option>
                    </select>
                    @if ($user->is_admin && \App\Models\User::where('is_admin', true)->count() === 1)
                        <p class="text-yellow-600 text-xs mt-1">⚠️ هذا هو المدير الوحيد في النظام</p>
                    @endif
                </div>

                <!-- الحالة -->
                <div>
                    <label class="block text-sm font-medium mb-1">الحالة</label>
                    <select name="is_active"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1" {{ old('is_active', $user->is_active) == 1 ? 'selected' : '' }}>✅ نشط
                        </option>
                        <option value="0" {{ old('is_active', $user->is_active) == 0 ? 'selected' : '' }}>⚫ غير نشط
                        </option>
                    </select>
                </div>

                <!-- حالة الحظر -->
                <div>
                    <label class="block text-sm font-medium mb-1">حالة الحظر</label>
                    <select name="is_banned"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="0" {{ old('is_banned', $user->is_banned) == 0 ? 'selected' : '' }}>✅ غير محظور
                        </option>
                        <option value="1" {{ old('is_banned', $user->is_banned) == 1 ? 'selected' : '' }}>⛔ محظور
                        </option>
                    </select>
                </div>

                <!-- سبب الحظر -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">سبب الحظر (إذا كان محظوراً)</label>
                    <textarea name="ban_reason" rows="3"
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="سبب حظر هذا المستخدم...">{{ old('ban_reason', $user->ban_reason) }}</textarea>
                    @error('ban_reason')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                <a href="{{ route('admin.users.show', $user) }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                    إلغاء
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    💾 حفظ التغييرات
                </button>
            </div>
        </form>
    </div>
@endsection
