{{-- resources/views/user/category-items.blade.php --}}
@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="bg-white min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12" style="margin-top: 100px">
            <div class="text-6xl mb-4">{{ $category->icon ?? '📁' }}</div>
            <h1 class="font-amiri text-4xl font-bold text-pal-black mb-4">
                {{ $category->name }}
            </h1>
            <div class="w-24 h-1 bg-pal-red mx-auto rounded-full"></div>
            <p class="text-gray-500 mt-4">{{ $items->total() }} سلعة في هذا التصنيف</p>
        </div>
        
        @if($items->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($items as $item)
            <div class="group bg-pal-cream rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <!-- صورة السلعة -->
                <div class="h-48 bg-gray-100 relative overflow-hidden">
                    @if($item->first_image)
                        <img src="{{ Storage::url($item->first_image) }}" 
                             alt="{{ $item->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="flex items-center justify-center h-full text-5xl text-gray-400">
                            <i class="fas fa-box-open"></i>
                        </div>
                    @endif
                    
                    <!-- Category Badge -->
                    <span class="absolute bottom-3 right-3 bg-black bg-opacity-60 text-white text-xs px-2 py-1 rounded-full">
                        {{ $item->category->icon ?? '📁' }} {{ $item->category->name ?? 'سلعة' }}
                    </span>
                </div>
                
                <div class="p-4">
                    <h3 class="font-bold text-lg mb-1 line-clamp-1">
                        <a href="{{ route('user.items.show', $item) }}" class="hover:text-pal-green transition">
                            {{ $item->name }}
                        </a>
                    </h3>
                    
                    {{-- <div class="flex justify-between items-center mb-2">
                        <div class="flex items-center text-yellow-500">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-600 text-sm mr-1">{{ number_format($item->seller->rating_avg, 1) }}</span>
                        </div>
                        <div class="text-pal-green font-bold">
                            {{ number_format($item->requested_points) }} نقطة
                        </div>
                    </div> --}}
                    
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-map-marker-alt ml-1 text-pal-red"></i> {{ $item->seller->location_area }}</span>
                        <span><i class="fas fa-user ml-1"></i> {{ Str::limit($item->seller->name, 15) }}</span>
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="{{ route('user.items.show', $item) }}" 
                           class="flex-1 text-center bg-pal-green text-white py-2 rounded-lg hover:bg-pal-green-light transition">
                            عرض التفاصيل
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-8">
            {{ $items->appends(request()->query())->links() }}
        </div>
        
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-md p-12 text-center">
            <div class="text-7xl mb-4">📭</div>
            <h3 class="text-xl font-bold text-pal-black mb-2">لا توجد سلع في هذا التصنيف</h3>
            <p class="text-gray-500 mb-6">سيتم إضافة سلع جديدة قريباً</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('home') }}" class="bg-pal-green text-white px-6 py-2 rounded-full inline-flex items-center gap-2 hover:bg-pal-green-light transition">
                    <i class="fas fa-home"></i> العودة للرئيسية
                </a>
                <a href="{{ route('user.items.index') }}" class="border-2 border-pal-green text-pal-green px-6 py-2 rounded-full inline-flex items-center gap-2 hover:bg-pal-green hover:text-white transition">
                    <i class="fas fa-box"></i> عرض جميع السلع
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
@endsection