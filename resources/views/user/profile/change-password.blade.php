{{-- resources/views/user/profile/change-password.blade.php --}}
@extends('layouts.app')

@section('title', 'تغيير كلمة المرور')

@section('content')
<div class="max-w-lg mx-auto" style=" margin-bottom: 80px;">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-orange-600 to-red-600 px-6 py-4 text-white" style="margin-top: 120px;">
            <h1 class="text-xl font-bold">🔒 تغيير كلمة المرور</h1>
            <p class="text-orange-100 text-sm">قم بتحديث كلمة المرور الخاصة بحسابك</p>
        </div>
        
        <div class="p-6">
            <form action="{{ route('user.profile.change-password.update') }}" method="POST">
                @csrf
                
                <div class="space-y-4">
                    <!-- كلمة المرور الحالية -->
                    <div>
                        <label class="block text-sm font-medium mb-1">كلمة المرور الحالية *</label>
                        <input type="password" name="current_password" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('current_password') border-red-500 @enderror">
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- كلمة المرور الجديدة -->
                    <div>
                        <label class="block text-sm font-medium mb-1">كلمة المرور الجديدة *</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                        <p class="text-xs text-gray-500 mt-1">يجب أن تكون 8 أحرف على الأقل</p>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- تأكيد كلمة المرور -->
                    <div>
                        <label class="block text-sm font-medium mb-1">تأكيد كلمة المرور الجديدة *</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <!-- أزرار الإجراء -->
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <a href="{{ route('user.profile.index') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        إلغاء
                    </a>
                    <button type="submit" class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700">
                        🔒 تغيير كلمة المرور
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection