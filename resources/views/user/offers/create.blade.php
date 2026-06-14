{{-- resources/views/user/offers/create.blade.php --}}
@extends('layouts.app')

@section('title', 'تقديم عرض - ' . $item->name)

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8" style="margin-top: 100px">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="font-amiri text-3xl md:text-4xl font-bold text-pal-black flex items-center gap-3">
                        <i class="fas fa-exchange-alt text-pal-green"></i>
                        تقديم عرض
                    </h1>
                    <p class="text-gray-500 mt-1">قدم عرضاً للمقايضة على سلعة "{{ $item->name }}"</p>
                </div>
                <a href="{{ route('user.items.show', $item) }}" class="text-pal-green hover:underline">
                    ← العودة إلى السلعة
                </a>
            </div>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- معلومات السلعة -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden sticky top-24">
                    <div class="h-48 bg-gray-100">
                        @if($item->first_image)
                            <img src="{{ Storage::url($item->first_image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full text-4xl text-gray-400">
                                <i class="fas fa-box"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-xl text-pal-black mb-2">{{ $item->name }}</h3>
                        <div class="flex items-center gap-2 text-gray-600 mb-3">
                            <i class="fas fa-map-marker-alt text-pal-red"></i>
                            <span class="text-sm">{{ $item->seller->location_area }}</span>
                        </div>
                        {{-- <div class="bg-pal-green-soft rounded-lg p-3 mb-4">
                            <div class="text-sm text-pal-green mb-1">السعر المطلوب</div>
                            <div class="text-2xl font-bold text-pal-green">{{ number_format($item->requested_points) }} نقطة</div>
                        </div> --}}
                        <p class="text-sm text-gray-600 line-clamp-3">{{ Str::limit($item->description, 100) }}</p>
                    </div>
                </div>
            </div>
            
            <!-- نموذج تقديم العرض -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <form action="{{ route('user.offers.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-box-open ml-1 text-pal-green"></i>
                                    ماذا تقدم مقابل هذه السلعة؟ *
                                </label>
                                <textarea name="offered_items_details" rows="6" required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green"
                                          placeholder="مثال: أقدم 2 كيلو طحين + 1 زيت زيتون + نصف كيلو سكر&#10;&#10;يمكنك وصف السلع أو الخدمات التي لديك..."></textarea>
                                <p class="text-xs text-gray-500 mt-1">✍️ اكتب بالتفصيل ما لديك، هذا يساعد الطرف الآخر على تقييم العرض.</p>
                                @error('offered_items_details')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            {{-- <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-coins ml-1 text-pal-green"></i>
                                    عرض بديل بالنقاط (اختياري)
                                </label>
                                <input type="number" name="offered_points" value="{{ old('offered_points') }}" min="1"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pal-green"
                                       placeholder="مثال: 150">
                                <p class="text-xs text-gray-500 mt-1">إذا كنت تفضل الدفع بالنقاط بدلاً من السلع</p>
                                @error('offered_points')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div> --}}
                        </div>
                        
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mt-6">
                            <p class="text-yellow-800 text-sm flex items-center gap-2">
                                <i class="fas fa-info-circle"></i>
                                تذكر: بعد موافقة الطرف الآخر على عرضك، سترى رقم هاتفه للتواصل لترتيب المقايضة.
                            </p>
                        </div>
                        
                        <div class="flex justify-end gap-3 mt-8 pt-6 border-t">
                            <a href="{{ route('user.items.show', $item) }}" class="px-6 py-2 border border-gray-300 rounded-full hover:bg-gray-50 transition">
                                إلغاء
                            </a>
                            <button type="submit" class="bg-pal-green hover:bg-pal-green-light text-white px-8 py-2 rounded-full transition transform hover:scale-105">
                                <i class="fas fa-paper-plane ml-2"></i> إرسال العرض
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection