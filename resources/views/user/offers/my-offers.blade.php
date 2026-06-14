{{-- resources/views/user/offers/my-offers.blade.php --}}
@extends('layouts.app')

@section('title', 'عروضي')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8" style="margin-top: 100px">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="font-amiri text-3xl md:text-4xl font-bold text-pal-black flex items-center gap-3">
                        <i class="fas fa-paper-plane text-pal-green"></i>
                        عروضي
                    </h1>
                    <p class="text-gray-500 mt-1">العروض التي قدمتها على سلع الآخرين</p>
                </div>
                <a href="{{ route('user.items.index') }}" class="bg-pal-green text-white px-4 py-2 rounded-full text-sm hover:bg-pal-green-light transition">
                    <i class="fas fa-search ml-1"></i> تصفح السلع
                </a>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-pal-green">{{ number_format($stats['total']) }}</div>
                <div class="text-sm text-gray-500">إجمالي العروض</div>
            </div>
            <div class="bg-yellow-50 rounded-2xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['pending']) }}</div>
                <div class="text-sm text-yellow-600">قيد الانتظار</div>
            </div>
            <div class="bg-green-50 rounded-2xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-green-600">{{ number_format($stats['accepted']) }}</div>
                <div class="text-sm text-green-600">مقبولة</div>
            </div>
            <div class="bg-red-50 rounded-2xl shadow-md p-4 text-center">
                <div class="text-2xl font-bold text-red-600">{{ number_format($stats['rejected']) }}</div>
                <div class="text-sm text-red-600">مرفوضة</div>
            </div>
        </div>
        
        <!-- Offers List -->
        @if($offers->count() > 0)
        <div class="space-y-4">
            @foreach($offers as $offer)
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="p-6">
                    <div class="flex flex-wrap justify-between items-start gap-4">
                        <!-- السلعة المطلوبة -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                @if($offer->item->first_image)
                                    <img src="{{ Storage::url($offer->item->first_image) }}" class="w-12 h-12 object-cover rounded-lg">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-box text-gray-400 text-xl"></i>
                                    </div>
                                @endif
                                <div>
                                    <h3 class="font-bold text-lg">{{ $offer->item->name }}</h3>
                                    <p class="text-sm text-gray-500">
                                        <i class="fas fa-user ml-1"></i> {{ $offer->item->seller->name }}
                                        <i class="fas fa-map-marker-alt mr-2 ml-1"></i> {{ $offer->item->seller->location_area }}
                                    </p>
                                </div>
                            </div>
                            
                            <!-- العرض المقدم -->
                            {{-- <div class="bg-gray-50 rounded-xl p-3 mb-3">
                                <div class="text-sm text-pal-green mb-1">
                                    <i class="fas fa-exchange-alt ml-1"></i> عرضك:
                                </div>
                                <p class="text-gray-700">{{ $offer->offered_items_details }}</p>
                                @if($offer->offered_points)
                                    <div class="mt-2 text-sm text-pal-red">
                                        <i class="fas fa-coins ml-1"></i> أو {{ number_format($offer->offered_points) }} نقطة
                                    </div>
                                @endif
                            </div> --}}
                            
                            <!-- الحالة -->
                            <div class="flex items-center gap-3">
                                @if($offer->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                        <i class="fas fa-clock ml-1"></i> قيد الانتظار
                                    </span>
                                @elseif($offer->status == 'accepted')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                        <i class="fas fa-check-circle ml-1"></i> مقبول
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                        <i class="fas fa-times-circle ml-1"></i> مرفوض
                                    </span>
                                @endif
                                <span class="text-xs text-gray-400">{{ $offer->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        
                        <!-- الإجراءات -->
                        <div class="flex gap-2">
                            @if($offer->status == 'pending')
                                <a href="{{ route('user.offers.create', $offer->item) }}" class="text-blue-600 hover:text-blue-800 p-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('user.offers.destroy', $offer) }}" method="POST" 
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا العرض؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 p-2">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('user.items.show', $offer->item) }}" class="text-pal-green hover:underline text-sm">
                                عرض التفاصيل <i class="fas fa-arrow-left mr-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-6">
            {{ $offers->links() }}
        </div>
        @else
        <div class="bg-white rounded-2xl shadow-md p-12 text-center">
            <div class="text-6xl mb-4">📭</div>
            <h3 class="text-xl font-bold text-pal-black mb-2">لا توجد عروض</h3>
            <p class="text-gray-500 mb-6">لم تقدم أي عروض على سلع الآخرين بعد</p>
            <a href="{{ route('items.index') }}" class="bg-pal-green text-white px-6 py-2 rounded-full inline-flex items-center gap-2 hover:bg-pal-green-light transition">
                <i class="fas fa-search"></i> تصفح السلع وقدم عرضاً
            </a>
        </div>
        @endif
    </div>
</div>
@endsection