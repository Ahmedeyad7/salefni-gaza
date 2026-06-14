{{-- resources/views/admin/ratings/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تعديل التقييم #' . $rating->id)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-600 to-orange-600 px-6 py-4 text-white">
            <h1 class="text-xl font-bold">✏️ تعديل التقييم #{{ $rating->id }}</h1>
            <p class="text-yellow-100 text-sm">تعديل بيانات التقييم</p>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.ratings.update', $rating) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- نفس حقول create ولكن مع تعبئة old values -->
                <div class="space-y-4">
                    <!-- المعاملة -->
                    <div>
                        <label class="block text-sm font-medium mb-1">المعاملة *</label>
                        <select name="transaction_id" class="w-full px-4 py-2 border rounded-lg" required>
                            @foreach($transactions as $transaction)
                            <option value="{{ $transaction->id }}" {{ $rating->transaction_id == $transaction->id ? 'selected' : '' }}>
                                #TRX-{{ $transaction->id }} - {{ $transaction->fromUser->name }} → {{ $transaction->toUser->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- باقي الحقول مشابهة لـ create مع old values -->
                    <!-- ... -->
                </div>
                
                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <a href="{{ route('admin.ratings.show', $rating) }}" class="px-6 py-2 border rounded-lg">إلغاء</a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">💾 حفظ التغييرات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection