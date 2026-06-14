{{-- resources/views/admin/offers/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تعديل العرض #' . $offer->id)

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">✏️ تعديل العرض #{{ $offer->id }}</h2>
            <p class="text-gray-500 text-sm mt-1">تعديل بيانات عرض المقايضة</p>
        </div>
        <a href="{{ route('admin.offers.show', $offer) }}" class="text-gray-500 hover:text-gray-700">
            ← العودة للتفاصيل
        </a>
    </div>
    
    <form action="{{ route('admin.offers.update', $offer) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- السلعة المطلوبة -->
            <div>
                <label class="block text-sm font-medium mb-1">السلعة المطلوبة *</label>
                <select name="item_id" id="item_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('item_id') border-red-500 @enderror" required>
                    <option value="">اختر السلعة</option>
                    @foreach($items as $item)
                    <option value="{{ $item->id }}" 
                            data-seller="{{ $item->seller_id }}"
                            data-seller-name="{{ $item->seller->name }}"
                            data-status="{{ $item->status }}"
                            {{ old('item_id', $offer->item_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->name }} - {{ number_format($item->requested_points) }} نقطة ({{ $item->seller->name }}) 
                        @if($item->status != 'available') [{{ $item->status }}] @endif
                    </option>
                    @endforeach
                </select>
                @error('item_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p id="item-status-warning" class="text-xs text-yellow-600 mt-1 hidden"></p>
            </div>
            
            <!-- مقدم العرض -->
            <div>
                <label class="block text-sm font-medium mb-1">مقدم العرض *</label>
                <select name="offered_by" id="offered_by" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('offered_by') border-red-500 @enderror" required>
                    <option value="">اختر المستخدم</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('offered_by', $offer->offered_by) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->phone }}) - {{ number_format($user->points_balance) }} نقطة
                        @if($user->is_admin) [مدير] @endif
                    </option>
                    @endforeach
                </select>
                @error('offered_by')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- تفاصيل العرض -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">تفاصيل العرض *</label>
                <textarea name="offered_items_details" rows="5" required
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('offered_items_details') border-red-500 @enderror"
                          placeholder="مثال: أقدم 2 كيلو طحين + 1 زيت زيتون + نصف كيلو سكر">{{ old('offered_items_details', $offer->offered_items_details) }}</textarea>
                @error('offered_items_details')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">صف بالتفصيل ما يقدمه المستخدم مقابل السلعة</p>
            </div>
            
            <!-- نقاط بديلة -->
            <div>
                <label class="block text-sm font-medium mb-1">نقاط بديلة (اختياري)</label>
                <input type="number" name="offered_points" value="{{ old('offered_points', $offer->offered_points) }}" min="1"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="مثال: 150">
                @error('offered_points')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">إذا كان العرض بنقاط بدلاً من سلع</p>
            </div>
            
            <!-- حالة العرض -->
            <div>
                <label class="block text-sm font-medium mb-1">حالة العرض *</label>
                <select name="status" id="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="pending" {{ old('status', $offer->status) == 'pending' ? 'selected' : '' }}>⏳ معلق (بانتظار الرد)</option>
                    <option value="accepted" {{ old('status', $offer->status) == 'accepted' ? 'selected' : '' }}>✅ مقبول</option>
                    <option value="rejected" {{ old('status', $offer->status) == 'rejected' ? 'selected' : '' }}>❌ مرفوض</option>
                    <option value="countered" {{ old('status', $offer->status) == 'countered' ? 'selected' : '' }}>🔄 عرض مضاد</option>
                    <option value="expired" {{ old('status', $offer->status) == 'expired' ? 'selected' : '' }}>⏰ منتهي</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <!-- تحذير إذا كان مقدم العرض هو صاحب السلعة -->
        <div id="same-user-warning" class="hidden bg-red-50 border border-red-200 rounded-lg p-4 mt-4">
            <p class="text-red-700 text-sm flex items-center gap-2">
                <span>⚠️</span> تحذير: مقدم العرض هو نفسه صاحب السلعة! لا يمكن للمستخدم تقديم عرض على سلعته الخاصة.
            </p>
        </div>
        
        <!-- تحذير تغيير الحالة -->
        <div id="status-change-warning" class="hidden bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-4">
            <p class="text-yellow-700 text-sm flex items-center gap-2">
                <span>⚠️</span> تغيير حالة العرض سيؤثر على حالة السلعة المرتبطة به.
            </p>
        </div>
        
        <!-- معلومات إضافية -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
            <h3 class="font-bold text-blue-800 mb-2 flex items-center gap-2">
                <span>ℹ️</span> معلومات العرض الحالي
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <span class="text-gray-500">تاريخ الإنشاء:</span>
                    <span>{{ $offer->created_at->format('Y/m/d H:i') }}</span>
                </div>
                <div>
                    <span class="text-gray-500">تاريخ الرد:</span>
                    <span>{{ $offer->responded_at ? $offer->responded_at->format('Y/m/d H:i') : '—' }}</span>
                </div>
                <div>
                    <span class="text-gray-500">حالة السلعة الحالية:</span>
                    <span id="current-item-status">{{ $offer->item->status }}</span>
                </div>
                <div>
                    <span class="text-gray-500">صاحب السلعة:</span>
                    <span>{{ $offer->item->seller->name }}</span>
                </div>
            </div>
        </div>
        
        <!-- أزرار الإجراء -->
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.offers.show', $offer) }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50 transition">
                إلغاء
            </a>
            <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg hover:bg-blue-700 transition">
                💾 حفظ التغييرات
            </button>
        </div>
    </form>
</div>

<script>
    const itemSelect = document.getElementById('item_id');
    const offeredBySelect = document.getElementById('offered_by');
    const statusSelect = document.getElementById('status');
    const warningDiv = document.getElementById('same-user-warning');
    const statusWarningDiv = document.getElementById('status-change-warning');
    const currentItemStatusSpan = document.getElementById('current-item-status');
    
    function checkSameUser() {
        const selectedItem = itemSelect.options[itemSelect.selectedIndex];
        const sellerId = selectedItem.getAttribute('data-seller');
        const offeredById = offeredBySelect.value;
        
        if (sellerId && offeredById && sellerId === offeredById) {
            warningDiv.classList.remove('hidden');
        } else {
            warningDiv.classList.add('hidden');
        }
    }
    
    function checkItemStatus() {
        const selectedItem = itemSelect.options[itemSelect.selectedIndex];
        const itemStatus = selectedItem.getAttribute('data-status');
        const statusWarning = document.getElementById('item-status-warning');
        
        if (itemStatus && itemStatus !== 'available') {
            statusWarning.textContent = `⚠️ هذه السلعة حالياً ${itemStatus}. قد لا يكون العرض مناسباً.`;
            statusWarning.classList.remove('hidden');
        } else {
            statusWarning.classList.add('hidden');
            statusWarning.textContent = '';
        }
    }
    
    function checkStatusChange() {
        const oldStatus = "{{ $offer->status }}";
        const newStatus = statusSelect.value;
        
        if (oldStatus !== newStatus) {
            statusWarningDiv.classList.remove('hidden');
        } else {
            statusWarningDiv.classList.add('hidden');
        }
    }
    
    itemSelect.addEventListener('change', () => {
        checkSameUser();
        checkItemStatus();
    });
    offeredBySelect.addEventListener('change', checkSameUser);
    statusSelect.addEventListener('change', checkStatusChange);
    
    // Initial checks
    checkSameUser();
    checkItemStatus();
</script>
@endsection