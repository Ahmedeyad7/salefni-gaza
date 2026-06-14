{{-- resources/views/user/offers/received-offers.blade.php --}}
@extends('layouts.app')

@section('title', 'العروض المستلمة')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8" style="margin-top: 100px">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="font-amiri text-3xl md:text-4xl font-bold text-pal-black flex items-center gap-3">
                        <i class="fas fa-inbox text-pal-green"></i>
                        العروض المستلمة
                    </h1>
                    <p class="text-gray-500 mt-1">العروض التي وصلتك على سلعك</p>
                </div>
                <a href="{{ route('user.items.test') }}" class="bg-pal-green text-white px-4 py-2 rounded-full text-sm hover:bg-pal-green-light transition">
                    <i class="fas fa-plus ml-1"></i> أضف سلعة جديدة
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
                <div class="text-sm text-yellow-600">تنتظر ردك</div>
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
                        <!-- معلومات مقدم العرض والسلعة -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <img src="{{ $offer->offeredByUser->avatar_url }}" class="w-12 h-12 rounded-full">
                                <div>
                                    <h3 class="font-bold text-lg">{{ $offer->offeredByUser->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $offer->offeredByUser->location_area }}</p>
                                </div>
                            </div>
                            
                            <div class="bg-gray-50 rounded-xl p-3 mb-3">
                                <div class="text-sm text-pal-green mb-1">
                                    <i class="fas fa-exchange-alt ml-1"></i> العرض المقدم:
                                </div>
                                <p class="text-gray-700">{{ $offer->offered_items_details }}</p>
                                {{-- @if($offer->offered_points)
                                    <div class="mt-2 text-sm text-pal-red">
                                        <i class="fas fa-coins ml-1"></i> أو {{ number_format($offer->offered_points) }} نقطة
                                    </div>
                                @endif --}}
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-500">
                                    <i class="fas fa-box ml-1"></i> على سلعة: {{ $offer->item->name }}
                                </span>
                                <span class="text-xs text-gray-400">{{ $offer->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        
                        <!-- إجراءات القبول/الرفض -->
                        <div class="flex gap-2">
                            @if($offer->status == 'pending')
                                <form action="{{ route('user.offers.accept', $offer) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm hover:bg-green-200 transition"
                                            onclick="return confirm('هل أنت متأكد من قبول هذا العرض؟')">
                                        <i class="fas fa-check ml-1"></i> قبول
                                    </button>
                                </form>
                                <form action="{{ route('user.offers.reject', $offer) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm hover:bg-red-200 transition"
                                            onclick="return confirm('هل أنت متأكد من رفض هذا العرض؟')">
                                        <i class="fas fa-times ml-1"></i> رفض
                                    </button>
                                </form>
                            @elseif($offer->status == 'accepted')
                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">
                                    <i class="fas fa-check-circle ml-1"></i> تم القبول
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm">
                                    <i class="fas fa-times-circle ml-1"></i> تم الرفض
                                </span>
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
            <h3 class="text-xl font-bold text-pal-black mb-2">لا توجد عروض مستلمة</h3>
            <p class="text-gray-500 mb-6">لم يصلك أي عروض على سلعك بعد</p>
            <a href="{{ route('user.items.test') }}" class="bg-pal-green text-white px-6 py-2 rounded-full inline-flex items-center gap-2 hover:bg-pal-green-light transition">
                <i class="fas fa-plus"></i> أضف سلعة لاستقبال العروض
            </a>
        </div>
        @endif
    </div>
</div>
@endsection