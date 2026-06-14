{{-- resources/views/admin/reports/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إضافة بلاغ جديد')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">➕ إضافة بلاغ جديد</h2>
            <p class="text-gray-500 text-sm mt-1">إضافة بلاغ يدوياً نيابة عن مستخدم</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="text-gray-500 hover:text-gray-700">
            ← العودة للبلاغات
        </a>
    </div>
    
    <form action="{{ route('admin.reports.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- السلعة المبلغ عنها -->
            <div>
                <label class="block text-sm font-medium mb-1">السلعة المبلغ عنها *</label>
                <select name="item_id" id="item_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('item_id') border-red-500 @enderror" required>
                    <option value="">اختر السلعة</option>
                    @foreach($items as $item)
                    <option value="{{ $item->id }}" data-seller="{{ $item->seller->name }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->name }} - ({{ $item->seller->name }}) - {{ $item->status }}
                    </option>
                    @endforeach
                </select>
                @error('item_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- المبلغ (من قام بالإبلاغ) -->
            <div>
                <label class="block text-sm font-medium mb-1">مقدم البلاغ *</label>
                <select name="reported_by" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('reported_by') border-red-500 @enderror" required>
                    <option value="">اختر المستخدم</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('reported_by') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->phone }}) @if($user->is_admin) [مدير] @endif
                    </option>
                    @endforeach
                </select>
                @error('reported_by')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- سبب البلاغ -->
            <div>
                <label class="block text-sm font-medium mb-1">سبب البلاغ *</label>
                <select name="reason" id="reason" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('reason') border-red-500 @enderror" required>
                    <option value="">اختر السبب</option>
                    <option value="duplicate" {{ old('reason') == 'duplicate' ? 'selected' : '' }}>🔄 منشور مكرر</option>
                    <option value="prohibited_item" {{ old('reason') == 'prohibited_item' ? 'selected' : '' }}>🚫 سلعة ممنوعة</option>
                    <option value="fake_item" {{ old('reason') == 'fake_item' ? 'selected' : '' }}>🎭 سلعة مزيفة</option>
                    <option value="misleading" {{ old('reason') == 'misleading' ? 'selected' : '' }}>📝 وصف مضلل</option>
                    <option value="other" {{ old('reason') == 'other' ? 'selected' : '' }}>❓ سبب آخر</option>
                </select>
                @error('reason')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- حالة البلاغ -->
            <div>
                <label class="block text-sm font-medium mb-1">حالة البلاغ *</label>
                <select name="status" id="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>⏳ قيد المراجعة</option>
                    <option value="reviewed" {{ old('status') == 'reviewed' ? 'selected' : '' }}>📋 تمت المراجعة</option>
                    <option value="dismissed" {{ old('status') == 'dismissed' ? 'selected' : '' }}>❌ مرفوض</option>
                    <option value="action_taken" {{ old('status') == 'action_taken' ? 'selected' : '' }}>✅ تم اتخاذ إجراء</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- الإجراء المتخذ (يظهر فقط عند اختيار action_taken) -->
            <div id="action_div" style="display: {{ old('status') == 'action_taken' ? 'block' : 'none' }}">
                <label class="block text-sm font-medium mb-1">الإجراء المتخذ *</label>
                <select name="action_taken" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">اختر الإجراء</option>
                    <option value="remove_item" {{ old('action_taken') == 'remove_item' ? 'selected' : '' }}>🗑️ حذف السلعة نهائياً</option>
                    <option value="hide_item" {{ old('action_taken') == 'hide_item' ? 'selected' : '' }}>👁️ إخفاء السلعة (تعليق)</option>
                    <option value="warn_seller" {{ old('action_taken') == 'warn_seller' ? 'selected' : '' }}>⚠️ تحذير البائع</option>
                    <option value="ban_seller" {{ old('action_taken') == 'ban_seller' ? 'selected' : '' }}>⛔ حظر البائع</option>
                    <option value="nothing" {{ old('action_taken') == 'nothing' ? 'selected' : '' }}>📝 تسجيل بلاغ فقط</option>
                </select>
                @error('action_taken')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- وصف البلاغ -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">وصف البلاغ *</label>
                <textarea name="description" rows="5" required
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                          placeholder="صف بالتفصيل سبب الإبلاغ...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">اشرح بالتفصيل سبب الإبلاغ عن هذه السلعة</p>
            </div>
        </div>
        
        <!-- معلومات إضافية -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
            <h3 class="font-bold text-blue-800 mb-2 flex items-center gap-2">
                <span>ℹ️</span> معلومات مهمة
            </h3>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• هذا البلاغ سيضاف نيابة عن المستخدم المختار</li>
                <li>• إذا اخترت حالة "تم اتخاذ إجراء"، سيتم تطبيق الإجراء تلقائياً على السلعة</li>
                <li>• يمكنك تعديل البلاغ لاحقاً من صفحة التعديل</li>
            </ul>
        </div>
        
        <!-- أزرار الإجراء -->
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.reports.index') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50 transition">
                إلغاء
            </a>
            <button type="submit" class="bg-green-600 text-white px-8 py-2 rounded-lg hover:bg-green-700 transition">
                ➕ إضافة البلاغ
            </button>
        </div>
    </form>
</div>

<script>
    const statusSelect = document.getElementById('status');
    const actionDiv = document.getElementById('action_div');
    
    statusSelect.addEventListener('change', function() {
        if (this.value === 'action_taken') {
            actionDiv.style.display = 'block';
        } else {
            actionDiv.style.display = 'none';
        }
    });
</script>
@endsection