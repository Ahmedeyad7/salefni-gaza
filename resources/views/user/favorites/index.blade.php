{{-- resources/views/user/favorites/index.blade.php --}}
@extends('layouts.app')

@section('title', 'المفضلة')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8" style="margin-top: 100px">
            <div class="flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h1 class="font-amiri text-3xl md:text-4xl font-bold text-pal-black flex items-center gap-3">
                        <i class="fas fa-heart text-pal-red"></i>
                        المفضلة
                    </h1>
                    <p class="text-gray-500 mt-1">السلع التي قمت بحفظها لمتابعتها</p>
                </div>
                <div class="bg-white rounded-full px-4 py-2 shadow-sm">
                    <span class="text-pal-green font-bold">{{ number_format($stats['total']) }}</span>
                    <span class="text-gray-500">سلعة في المفضلة</span>
                </div>
            </div>
        </div>
        
        <!-- Favorites Grid -->
        @if($favorites->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($favorites as $favorite)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 relative">
                
                <!-- Remove Button -->
                <form action="{{ route('user.favorites.destroy', $favorite) }}" method="POST" class="absolute top-3 right-3 z-10">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-white rounded-full p-2 shadow-md hover:bg-red-50 transition group-hover:scale-110"
                            onclick="return confirm('هل أنت متأكد من إزالة هذه السلعة من المفضلة؟')">
                        <i class="fas fa-trash text-red-500 text-sm"></i>
                    </button>
                </form>
                
                <!-- Image -->
                <div class="h-48 bg-gray-100 relative overflow-hidden">
                    @if($favorite->item->first_image)
                        <img src="{{ Storage::url($favorite->item->first_image) }}" 
                             alt="{{ $favorite->item->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="flex items-center justify-center h-full text-5xl text-gray-400">
                            <i class="fas fa-box-open"></i>
                        </div>
                    @endif
                    
                    <!-- Category Badge -->
                    <span class="absolute bottom-3 right-3 bg-black bg-opacity-60 text-white text-xs px-2 py-1 rounded-full">
                        {{ $favorite->item->category->icon ?? '📁' }} {{ $favorite->item->category->name ?? 'سلعة' }}
                    </span>
                </div>
                
                <!-- Content -->
                <div class="p-4">
                    <h3 class="font-bold text-lg mb-1 line-clamp-1">
                        <a href="{{ route('user.items.show', $favorite->item) }}" class="hover:text-pal-green transition">
                            {{ $favorite->item->name }}
                        </a>
                    </h3>
                    
                    {{-- <div class="flex justify-between items-center mb-2">
                        <div class="flex items-center text-yellow-500">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-600 text-sm mr-1">{{ number_format($favorite->item->seller->rating_avg, 1) }}</span>
                        </div>
                        <div class="text-pal-green font-bold">
                            {{ number_format($favorite->item->requested_points) }} نقطة
                        </div>
                    </div> --}}
                    
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-map-marker-alt ml-1 text-pal-red"></i> {{ $favorite->item->seller->location_area }}</span>
                        <span><i class="fas fa-user ml-1"></i> {{ Str::limit($favorite->item->seller->name, 15) }}</span>
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="{{ route('user.items.show', $favorite->item) }}" 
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
            {{ $favorites->links() }}
        </div>
        
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-md p-12 text-center">
            <div class="text-7xl mb-4">❤️</div>
            <h3 class="text-xl font-bold text-pal-black mb-2">لا توجد سلع في المفضلة</h3>
            <p class="text-gray-500 mb-6">قم بإضافة السلع التي تعجبك إلى المفضلة لمتابعتها</p>
            <a href="{{ route('user.items.index') }}" class="bg-pal-green text-white px-6 py-2 rounded-full inline-flex items-center gap-2 hover:bg-pal-green-light transition">
                <i class="fas fa-search"></i> استعرض السلع
            </a>
        </div>
        @endif
    </div>
</div>
@endsection