{{-- resources/views/admin/transactions/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تعديل المعاملة #' . $transaction->id)

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">✏️ تعديل المعاملة #{{ $transaction->id }}</h2>
            <p class="text-gray-500 text-sm mt-1">تعديل بيانات المعاملة</p>
        </div>
        <a href="{{ route('admin.transactions.show', $transaction) }}" class="text-gray-500 hover:text-gray-700">← العودة</a>
    </div>
    
    <form action="{{ route('admin.transactions.update', $transaction) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- العرض المرتبط -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">العرض المرتبط (اختياري)</label>
                <select name="offer_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">— لا يوجد عرض مرتبط —</option>
                    @foreach($offers as $offer)
                    <option value="{{ $offer->id }}" {{ old('offer_id', $transaction->offer_id) == $offer->id ? 'selected' : '' }}>
                        #{{ $offer->id }} - {{ $offer->item->name }} - مقدم من: {{ $offer->offeredByUser->name }} - الحالة: {{ $offer->status }}
                    </option>
                    @endforeach
                </select>
                @if($transaction->offer_id)
                <p class="text-xs text-blue-600 mt-1">⚠️ تغيير العرض المرتبط قد يؤثر على حالة العرض الأصلي</p>
                @endif
            </div>
            
            <!-- من -->
            <div>
                <label class="block text-sm font-medium mb-1">المرسل (من) *</label>
                <select name="from_user_id" id="from_user_id" class="w-full px-4 py-2 border rounded-lg" required>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" data-points="{{ $user->points_balance }}" {{ old('from_user_id', $transaction->from_user_id) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->phone }}) - {{ number_format($user->points_balance) }} نقطة
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- إلى -->
            <div>
                <label class="block text-sm font-medium mb-1">المستلم (إلى) *</label>
                <select name="to_user_id" class="w-full px-4 py-2 border rounded-lg" required>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('to_user_id', $transaction->to_user_id) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->phone }}) - {{ number_format($user->points_balance) }} نقطة
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- عدد النقاط -->
            <div>
                <label class="block text-sm font-medium mb-1">عدد النقاط *</label>
                <input type="number" name="points_amount" id="points_amount" value="{{ old('points_amount', $transaction->points_amount) }}" min="1" required
                       class="w-full px-4 py-2 border rounded-lg">
                <p id="points_warning" class="text-red-500 text-xs mt-1 hidden"></p>
            </div>
            
            <!-- نوع المعاملة -->
            <div>
                <label class="block text-sm font-medium mb-1">نوع المعاملة *</label>
                <select name="transaction_type" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="points_transfer" {{ old('transaction_type', $transaction->transaction_type) == 'points_transfer' ? 'selected' : '' }}>💰 تحويل نقاط</option>
                    <option value="barter_exchange" {{ old('transaction_type', $transaction->transaction_type) == 'barter_exchange' ? 'selected' : '' }}>🔄 مقايضة</option>
                    <option value="admin_adjustment" {{ old('transaction_type', $transaction->transaction_type) == 'admin_adjustment' ? 'selected' : '' }}>⚙️ تعديل إداري</option>
                </select>
            </div>
            
            <!-- حالة المعاملة -->
            <div>
                <label class="block text-sm font-medium mb-1">حالة المعاملة *</label>
                <select name="status" id="status" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="pending" {{ old('status', $transaction->status) == 'pending' ? 'selected' : '' }}>⏳ معلقة</option>
                    <option value="completed" {{ old('status', $transaction->status) == 'completed' ? 'selected' : '' }}>✅ مكتملة</option>
                    <option value="failed" {{ old('status', $transaction->status) == 'failed' ? 'selected' : '' }}>❌ فاشلة</option>
                    <option value="disputed" {{ old('status', $transaction->status) == 'disputed' ? 'selected' : '' }}>⚠️ في نزاع</option>
                    <option value="refunded" {{ old('status', $transaction->status) == 'refunded' ? 'selected' : '' }}>🔄 مسترجعة</option>
                </select>
            </div>
            
            <!-- ملاحظات -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">ملاحظات</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('notes', $transaction->notes) }}</textarea>
            </div>
        </div>
        
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mt-6">
            <p class="text-red-800 text-sm flex items-center gap-2">
                <span>⚠️</span> تغيير حالة المعاملة أو بياناتها قد يؤثر على أرصدة المستخدمين وحالة العرض المرتبط.
            </p>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.transactions.show', $transaction) }}" class="px-6 py-2 border rounded-lg">إلغاء</a>
            <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg">💾 حفظ التغييرات</button>
        </div>
    </form>
</div>

<script>
    const fromUserSelect = document.getElementById('from_user_id');
    const pointsAmount = document.getElementById('points_amount');
    const pointsWarning = document.getElementById('points_warning');
    const statusSelect = document.getElementById('status');
    
    function checkUserBalance() {
        const selectedOption = fromUserSelect.options[fromUserSelect.selectedIndex];
        const userPoints = selectedOption.getAttribute('data-points') || 0;
        const amount = parseInt(pointsAmount.value) || 0;
        
        if (amount > userPoints && statusSelect.value === 'completed') {
            pointsWarning.textContent = `⚠️ رصيد المستخدم (${userPoints} نقطة) أقل من المبلغ المطلوب (${amount} نقطة)`;
            pointsWarning.classList.remove('hidden');
        } else {
            pointsWarning.classList.add('hidden');
        }
    }
    
    fromUserSelect.addEventListener('change', checkUserBalance);
    pointsAmount.addEventListener('input', checkUserBalance);
    statusSelect.addEventListener('change', checkUserBalance);
    
    // تنفيذ الفحص عند تحميل الصفحة
    checkUserBalance();
</script>
@endsection