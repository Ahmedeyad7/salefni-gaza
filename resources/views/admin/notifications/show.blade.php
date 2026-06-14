{{-- resources/views/admin/notifications/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل الإشعار #' . $notification->id)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 text-white">
            <div class="flex justify-between items-center">
                <h1 class="text-xl font-bold">تفاصيل الإشعار #{{ $notification->id }}</h1>
                <a href="{{ route('admin.notifications.index') }}" class="text-white hover:text-blue-200">← العودة</a>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-500 text-sm">المستخدم</p>
                    <div class="flex items-center gap-2 mt-1">
                        <img src="{{ $notification->user->avatar_url }}" class="w-8 h-8 rounded-full">
                        <span class="font-medium">{{ $notification->user->name }}</span>
                        <span class="text-gray-500 text-sm">({{ $notification->user->phone }})</span>
                    </div>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">النوع</p>
                    <p class="font-medium mt-1">{{ $notification->type_text }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">الحالة</p>
                    <p class="mt-1">
                        @if($notification->is_read)
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ مقروء</span>
                        <span class="text-gray-500 text-sm ml-2">في {{ $notification->read_at ? $notification->read_at->format('Y/m/d H:i') : '' }}</span>
                        @else
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">📬 غير مقروء</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">تاريخ الإرسال</p>
                    <p class="font-medium mt-1">{{ $notification->created_at->format('Y/m/d H:i:s') }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-gray-500 text-sm">العنوان</p>
                    <p class="font-bold text-lg mt-1">{{ $notification->title }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-gray-500 text-sm">المحتوى</p>
                    <div class="bg-gray-50 rounded-lg p-4 mt-1">
                        <p class="text-gray-700">{{ $notification->body }}</p>
                    </div>
                </div>
                @if($notification->data)
                <div class="md:col-span-2">
                    <p class="text-gray-500 text-sm">بيانات إضافية</p>
                    <pre class="bg-gray-50 rounded-lg p-4 mt-1 text-sm overflow-x-auto">{{ json_encode($notification->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
                @endif
            </div>
            
            <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                <form action="{{ route('admin.notifications.toggle-read', $notification) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        @if($notification->is_read) 📬 تحديث كغير مقروء @else ✅ تحديث كمقروء @endif
                    </button>
                </form>
                <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST" class="inline"
                      onsubmit="return confirm('حذف الإشعار؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
                        🗑️ حذف الإشعار
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection