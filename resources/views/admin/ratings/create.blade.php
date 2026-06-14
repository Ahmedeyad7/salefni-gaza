{{-- resources/views/admin/ratings/create.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'إضافة تقييم جديد')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 text-white">
            <h1 class="text-xl font-bold">➕ إضافة تقييم جديد</h1>
            <p class="text-blue-100 text-sm">إضافة تقييم يدوياً للمستخدمين</p>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.ratings.store') }}" method="POST">
                @csrf
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">المعاملة *</label>
                        <select name="transaction_id" class="w-full px-4 py-2 border rounded-lg" required>
                            <option value="">اختر المعاملة</option>
                            @foreach($transactions as $transaction)
                            <option value="{{ $transaction->id }}">
                                #TRX-{{ $transaction->id }} - {{ $transaction->fromUser->name }} → {{ $transaction->toUser->name }} ({{ number_format($transaction->points_amount) }} نقطة)
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">المقيّم *</label>
                            <select name="rater_id" class="w-full px-4 py-2 border rounded-lg" required>
                                <option value="">اختر المستخدم</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">المُقيَّم *</label>
                            <select name="rated_id" class="w-full px-4 py-2 border rounded-lg" required>
                                <option value="">اختر المستخدم</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">التقييم العام *</label>
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $i }}" class="hidden rating-star" required>
                                <span class="text-3xl text-gray-300 hover:text-yellow-400 rating-star-label">☆</span>
                            </label>
                            @endfor
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">درجة التواصل (اختياري)</label>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="communication_score" value="{{ $i }}" class="hidden comm-star">
                                    <span class="text-2xl text-gray-300 hover:text-purple-400 comm-star-label">☆</span>
                                </label>
                                @endfor
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">درجة التسليم (اختياري)</label>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="delivery_score" value="{{ $i }}" class="hidden delivery-star">
                                    <span class="text-2xl text-gray-300 hover:text-green-400 delivery-star-label">☆</span>
                                </label>
                                @endfor
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">تعليق (اختياري)</label>
                        <textarea name="comment" rows="4" class="w-full px-4 py-2 border rounded-lg" placeholder="أضف تعليقاً..."></textarea>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <a href="{{ route('admin.ratings.index') }}" class="px-6 py-2 border rounded-lg">إلغاء</a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">إضافة التقييم</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // تقييم عام
    document.querySelectorAll('.rating-star').forEach((radio, index) => {
        radio.addEventListener('change', function() {
            const stars = document.querySelectorAll('.rating-star-label');
            stars.forEach((star, i) => {
                if (i < this.value) {
                    star.textContent = '★';
                    star.classList.add('text-yellow-500');
                    star.classList.remove('text-gray-300');
                } else {
                    star.textContent = '☆';
                    star.classList.remove('text-yellow-500');
                    star.classList.add('text-gray-300');
                }
            });
        });
    });
    
    // درجة التواصل
    document.querySelectorAll('.comm-star').forEach((radio, index) => {
        radio.addEventListener('change', function() {
            const stars = document.querySelectorAll('.comm-star-label');
            stars.forEach((star, i) => {
                if (i < this.value) {
                    star.textContent = '★';
                    star.classList.add('text-purple-500');
                    star.classList.remove('text-gray-300');
                } else {
                    star.textContent = '☆';
                    star.classList.remove('text-purple-500');
                    star.classList.add('text-gray-300');
                }
            });
        });
    });
    
    // درجة التسليم
    document.querySelectorAll('.delivery-star').forEach((radio, index) => {
        radio.addEventListener('change', function() {
            const stars = document.querySelectorAll('.delivery-star-label');
            stars.forEach((star, i) => {
                if (i < this.value) {
                    star.textContent = '★';
                    star.classList.add('text-green-500');
                    star.classList.remove('text-gray-300');
                } else {
                    star.textContent = '☆';
                    star.classList.remove('text-green-500');
                    star.classList.add('text-gray-300');
                }
            });
        });
    });
</script>
@endpush
@endsection