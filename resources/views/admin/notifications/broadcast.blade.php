{{-- resources/views/admin/notifications/broadcast.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إرسال إشعار للجميع')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4 text-white">
            <h1 class="text-xl font-bold">📢 إرسال إشعار للجميع</h1>
            <p class="text-purple-100 text-sm">إرسال إشعار إلى جميع المستخدمين</p>
        </div>
        
        <div class="p-6">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-yellow-800 text-sm flex items-center gap-2">
                    <span>⚠️</span> سيتم إرسال هذا الإشعار إلى جميع المستخدمين المسجلين في المنصة.
                </p>
            </div>
            
            <form action="{{ route('admin.notifications.broadcast.send') }}" method="POST">
                @csrf
                
                <div class="space-y-4">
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
                        <input type="text" name="title" class="w-full px-4 py-2 border rounded-lg" required
                               placeholder="مثال: تحديث جديد في المنصة">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">المحتوى *</label>
                        <textarea name="body" rows="5" class="w-full px-4 py-2 border rounded-lg" required
                                  placeholder="محتوى الإشعار..."></textarea>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <a href="{{ route('admin.notifications.index') }}" class="px-6 py-2 border rounded-lg">إلغاء</a>
                    <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                        📢 إرسال للجميع
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection