{{-- resources/views/user/profile/show.blade.php --}}
@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- User Header -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-gray-600 to-gray-800 px-6 py-6 text-white">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <img src="{{ $user->avatar_url }}" 
                     alt="{{ $user->name }}"
                     class="w-24 h-24 rounded-full border-4 border-white shadow-lg object-cover">
                <div class="flex-1 text-center md:text-right">
                    <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                    <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-2">
                        <span class="flex items-center gap-1">📍 {{ $user->location_area }}</span>
                        <span class="flex items-center gap-1">📅 انضم {{ $user->created_at->format('M Y') }}</span>
                    </div>
                    <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-3">
                        @if($user->verification && $user->verification->verification_status == 'verified')
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm">✅ موثق</span>
                        @endif
                        {{-- <div class="flex items-center gap-1 bg-yellow-500 text-white px-3 py-1 rounded-full text-sm">
                            <span>⭐</span> {{ number_format($stats['rating'], 1) }}
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4 p-6">
            <div class="text-center">
                <div class="text-xl font-bold text-blue-600">{{ number_format($stats['items_count']) }}</div>
                <div class="text-xs text-gray-500">سلعة</div>
            </div>
            <div class="text-center">
                <div class="text-xl font-bold text-green-600">{{ number_format($stats['successful_barters']) }}</div>
                <div class="text-xs text-gray-500">مقايضة ناجحة</div>
            </div>
            {{-- <div class="text-center">
                <div class="text-xl font-bold text-yellow-500">{{ number_format($stats['rating'], 1) }}</div>
                <div class="text-xs text-gray-500">تقييم</div>
            </div> --}}
        </div>
    </div>
    
    <!-- User Items -->
    @if($items->count() > 0)
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">📦 سلع {{ $user->name }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($items as $item)
            <div class="border rounded-lg overflow-hidden hover:shadow-lg transition">
                <div class="h-32 bg-gray-200">
                    @if($item->first_image)
                    <img src="{{ Storage::url($item->first_image) }}" class="w-full h-full object-cover">
                    @else
                    <div class="flex items-center justify-center h-full text-3xl text-gray-400">📦</div>
                    @endif
                </div>
                {{-- <div class="p-3">
                    <h3 class="font-bold text-sm line-clamp-1">{{ $item->name }}</h3>
                    <p class="text-green-600 font-bold text-sm">{{ number_format($item->requested_points) }} نقطة</p>
                    <a href="{{ route('user.items.show', $item) }}" class="block mt-2 text-center text-blue-600 text-sm hover:underline">
                        عرض التفاصيل
                    </a>
                </div> --}}
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection