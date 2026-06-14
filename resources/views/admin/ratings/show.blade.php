{{-- resources/views/admin/ratings/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'تفاصيل التقييم #' . $rating->id)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-yellow-600 to-orange-600 px-6 py-4 text-white">
            <div class="flex justify-between items-center">
                <h1 class="text-xl font-bold">⭐ تفاصيل التقييم #{{ $rating->id }}</h1>
                <a href="{{ route('admin.ratings.index') }}" class="text-white hover:text-yellow-200">← العودة</a>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Rater -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500 text-sm mb-2">المقيّم</p>
                    <div class="flex items-center gap-3">
                        <img src="{{ $rating->rater->avatar_url }}" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-bold">{{ $rating->rater->name }}</p>
                            <p class="text-sm text-gray-500">{{ $rating->rater->phone }}</p>
                            <p class="text-xs text-gray-400">تقييم: ⭐ {{ number_format($rating->rater->rating_avg, 1) }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.show', $rating->rater) }}" class="block mt-3 text-center text-blue-600 text-sm hover:underline">
                        عرض ملف المستخدم
                    </a>
                </div>
                
                <!-- Rated -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500 text-sm mb-2">المُقيَّم</p>
                    <div class="flex items-center gap-3">
                        <img src="{{ $rating->rated->avatar_url }}" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-bold">{{ $rating->rated->name }}</p>
                            <p class="text-sm text-gray-500">{{ $rating->rated->phone }}</p>
                            <p class="text-xs text-gray-400">تقييم: ⭐ {{ number_format($rating->rated->rating_avg, 1) }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.show', $rating->rated) }}" class="block mt-3 text-center text-blue-600 text-sm hover:underline">
                        عرض ملف المستخدم
                    </a>
                </div>
                
                <!-- Transaction -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500 text-sm mb-2">المعاملة المرتبطة</p>
                    <p class="font-mono text-lg">#TRX-{{ $rating->transaction_id }}</p>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $rating->transaction->fromUser->name }} → {{ $rating->transaction->toUser->name }}
                    </p>
                    <p class="text-sm text-gray-500">{{ number_format($rating->transaction->points_amount) }} نقطة</p>
                    <a href="{{ route('admin.transactions.show', $rating->transaction) }}" class="block mt-3 text-center text-blue-600 text-sm hover:underline">
                        عرض المعاملة
                    </a>
                </div>
                
                <!-- Scores -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500 text-sm mb-2">الدرجات</p>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span>التقييم العام</span>
                            <div class="flex text-yellow-500">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $rating->rating) ★ @else ☆ @endif
                                @endfor
                                <span class="mr-2 text-gray-600">({{ $rating->rating }})</span>
                            </div>
                        </div>
                        @if($rating->communication_score)
                        <div class="flex justify-between">
                            <span>التواصل</span>
                            <div class="flex text-yellow-500">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $rating->communication_score) ★ @else ☆ @endif
                                @endfor
                                <span class="mr-2 text-gray-600">({{ $rating->communication_score }})</span>
                            </div>
                        </div>
                        @endif
                        @if($rating->delivery_score)
                        <div class="flex justify-between">
                            <span>التسليم</span>
                            <div class="flex text-yellow-500">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $rating->delivery_score) ★ @else ☆ @endif
                                @endfor
                                <span class="mr-2 text-gray-600">({{ $rating->delivery_score }})</span>
                            </div>
                        </div>
                        @endif
                        <div class="flex justify-between pt-2 border-t">
                            <span class="font-bold">المتوسط</span>
                            <span class="font-bold text-blue-600 text-lg">{{ number_format($rating->average_score, 1) }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Comment -->
                @if($rating->comment)
                <div class="md:col-span-2 bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500 text-sm mb-2">التعليق</p>
                    <div class="bg-white rounded-lg p-3">
                        <p class="text-gray-700">{{ $rating->comment }}</p>
                    </div>
                </div>
                @endif
                
                <!-- Metadata -->
                <div class="md:col-span-2 bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500 text-sm mb-2">معلومات إضافية</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-gray-500 text-sm">تاريخ الإنشاء:</span>
                            <p>{{ $rating->created_at->format('Y/m/d H:i:s') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 text-sm">آخر تحديث:</span>
                            <p>{{ $rating->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                <a href="{{ route('admin.ratings.edit', $rating) }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                    ✏️ تعديل التقييم
                </a>
                <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST" class="inline"
                      onsubmit="return confirm('حذف التقييم؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
                        🗑️ حذف التقييم
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection