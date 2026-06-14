{{-- resources/views/admin/notifications/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إرسال إشعار جديد')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 text-white">
            <h1 class="text-xl font-bold">➕ إرسال إشعار جديد</h1>
            <p class="text-blue-100 text-sm">إرسال إشعار لمستخدم محدد</p>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.notifications.store') }}" method="POST">
                @csrf
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">المستخدم *</label>
                        <select name="user_id" class="w-full px-4 py-2 border rounded-lg" required>
                            <option value="">اختر المستخدم</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">نوع الإشعار *</label>
                        <select name="type" class="w-full px-4 py-2 border rounded-lg" required>
                            <option value="system">⚙️ نظام</option>
                            <option value="offer_received">🔄 عرض واصل</option>
                            <option value="offer_accepted">✅ عرض مقبول</option>
                            <option value="offer_rejected">❌ عرض مرفوض</option>
                            <option value="transaction_completed">💰 معاملة مكتملة</option>
                            <option value="dispute_resolved">⚖️ تم حل نزاع</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">العنوان *</label>
                        <input type="text" name="title" class="w-full px-4 py-2 border rounded-lg" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">المحتوى *</label>
                        <textarea name="body" rows="5" class="w-full px-4 py-2 border rounded-lg" required></textarea>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <a href="{{ route('admin.notifications.index') }}" class="px-6 py-2 border rounded-lg">إلغاء</a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">إرسال الإشعار</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection