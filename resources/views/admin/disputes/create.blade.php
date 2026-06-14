{{-- resources/views/admin/disputes/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إضافة نزاع جديد')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">➕ إضافة نزاع جديد</h2>
            <p class="text-gray-500 text-sm mt-1">إضافة نزاع يدوياً</p>
        </div>
        <a href="{{ route('admin.disputes.index') }}" class="text-gray-500 hover:text-gray-700">← العودة</a>
    </div>
    
    <form action="{{ route('admin.disputes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- المعاملة -->
            <div>
                <label class="block text-sm font-medium mb-1">المعاملة *</label>
                <select name="transaction_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">اختر المعاملة</option>
                    @foreach($transactions as $transaction)
                    <option value="{{ $transaction->id }}">
                        #TRX-{{ $transaction->id }} - {{ $transaction->fromUser->name }} ↔ {{ $transaction->toUser->name }} - {{ number_format($transaction->points_amount) }} نقطة
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- مقدم النزاع -->
            <div>
                <label class="block text-sm font-medium mb-1">مقدم النزاع *</label>
                <select name="reported_by" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">اختر المستخدم</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->phone }})</option>
                    @endforeach
                </select>
            </div>
            
            <!-- سبب النزاع -->
            <div>
                <label class="block text-sm font-medium mb-1">سبب النزاع *</label>
                <select name="reason" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">اختر السبب</option>
                    <option value="item_not_received">📦 لم أستلم السلعة</option>
                    <option value="item_not_as_described">📝 السلعة غير مطابقة للوصف</option>
                    <option value="wrong_item">❌ سلعة خاطئة</option>
                    <option value="fraud">🎭 احتيال</option>
                    <option value="other">❓ سبب آخر</option>
                </select>
            </div>
            
            <!-- حالة النزاع -->
            <div>
                <label class="block text-sm font-medium mb-1">حالة النزاع</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg">
                    <option value="open">🔴 مفتوحة</option>
                    <option value="under_review">🟡 قيد المراجعة</option>
                    <option value="resolved">🟢 تم الحل</option>
                    <option value="closed">⚫ مغلقة</option>
                </select>
            </div>
            
            <!-- وصف النزاع -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">وصف النزاع *</label>
                <textarea name="description" rows="5" class="w-full px-4 py-2 border rounded-lg" required placeholder="صف النزاع بالتفصيل..."></textarea>
            </div>
            
            <!-- الأدلة والصور -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">الأدلة والصور</label>
                <input type="file" name="evidence_images[]" multiple accept="image/*"
                       class="w-full px-4 py-2 border rounded-lg">
                <p class="text-xs text-gray-500 mt-1">يمكنك رفع ما يصل إلى 5 صور كأدلة</p>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.disputes.index') }}" class="px-6 py-2 border rounded-lg">إلغاء</a>
            <button type="submit" class="bg-green-600 text-white px-8 py-2 rounded-lg">➕ إضافة النزاع</button>
        </div>
    </form>
</div>
@endsection