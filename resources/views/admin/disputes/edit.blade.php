{{-- resources/views/admin/disputes/edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تعديل النزاع #' . $dispute->id)

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">✏️ تعديل النزاع #{{ $dispute->id }}</h2>
            <p class="text-gray-500 text-sm mt-1">تعديل بيانات النزاع</p>
        </div>
        <a href="{{ route('admin.disputes.show', $dispute) }}" class="text-gray-500 hover:text-gray-700">← العودة</a>
    </div>
    
    <form action="{{ route('admin.disputes.update', $dispute) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- نفس حقول create ولكن مع تعبئة القيم الحالية -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- المعاملة -->
            <div>
                <label class="block text-sm font-medium mb-1">المعاملة *</label>
                <select name="transaction_id" class="w-full px-4 py-2 border rounded-lg" required>
                    @foreach($transactions as $transaction)
                    <option value="{{ $transaction->id }}" {{ $dispute->transaction_id == $transaction->id ? 'selected' : '' }}>
                        #TRX-{{ $transaction->id }} - {{ $transaction->fromUser->name }} ↔ {{ $transaction->toUser->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- مقدم النزاع -->
            <div>
                <label class="block text-sm font-medium mb-1">مقدم النزاع *</label>
                <select name="reported_by" class="w-full px-4 py-2 border rounded-lg" required>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $dispute->reported_by == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->phone }})
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- باقي الحقول مشابهة لـ create -->
            <!-- ... -->
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('admin.disputes.show', $dispute) }}" class="px-6 py-2 border rounded-lg">إلغاء</a>
            <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg">💾 حفظ التغييرات</button>
        </div>
    </form>
</div>
@endsection