{{-- resources/views/user/items/show.blade.php --}}
@extends('layouts.app')

@section('title', $item->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-md overflow-hidden" style="margin-top: 120px">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-6">
            <!-- Images Gallery -->
            <div>
                <div class="bg-gray-100 rounded-xl h-96 flex items-center justify-center overflow-hidden">
                    @if($item->first_image)
                    <img id="main-image" src="{{ Storage::url($item->first_image) }}" class="w-full h-full object-contain">
                    @else
                    <div class="text-6xl text-gray-400">📦</div>
                    @endif
                </div>
                @if($item->images && count($item->images) > 1)
                <div class="flex gap-2 mt-4 overflow-x-auto">
                    @foreach($item->images as $image)
                    <img src="{{ Storage::url($image) }}" class="w-20 h-20 object-cover rounded-lg cursor-pointer border-2 hover:border-green-500 transition"
                         onclick="document.getElementById('main-image').src = this.src">
                    @endforeach
                </div>
                @endif
            </div>
            
            <!-- Item Details -->
            <div>
                <div class="flex justify-between items-start">
                    <h1 class="text-2xl md:text-3xl font-bold mb-2">{{ $item->name }}</h1>
                    
                    @auth
                    @php $isFavorite = auth()->user()->favorites()->where('item_id', $item->id)->exists(); @endphp
                    <button onclick="toggleFavorite()" class="p-2 rounded-full hover:bg-gray-100 transition">
                        <i class="fas fa-heart text-2xl {{ $isFavorite ? 'text-red-500' : 'text-gray-400' }}"></i>
                    </button>
                    @endauth
                </div>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-tag ml-1"></i> {{ $item->category->name }}
                    </span>
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-map-marker-alt ml-1"></i> {{ $item->seller->location_area }}
                    </span>
                    @if($item->condition)
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-clipboard-list ml-1"></i> {{ $item->condition }}
                    </span>
                    @endif
                </div>
                
                {{-- <div class="text-3xl font-bold text-green-600 mb-4">
                    {{ number_format($item->requested_points) }} نقطة
                </div> --}}
                
                <div class="border-t pt-4 mb-4">
                    <h3 class="font-bold text-lg mb-2">📝 الوصف</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $item->description }}</p>
                </div>
                
                <div class="border-t pt-4 mb-4">
                    <h3 class="font-bold text-lg mb-2">👤 معلومات البائع</h3>
                    <div class="flex items-center gap-3">
                        <img src="{{ $item->seller->avatar_url }}" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-semibold">{{ $item->seller->name }}</p>
                            {{-- <div class="flex items-center text-yellow-500">
                                <i class="fas fa-star"></i>
                                <span class="text-gray-600 text-sm mr-1">{{ number_format($item->seller->rating_avg, 1) }}</span>
                                <span class="text-gray-400 text-sm mr-2">({{ $item->seller->total_ratings }} تقييم)</span>
                            </div> --}}
                            {{-- <p class="text-sm text-gray-500">{{ $item->seller->successful_barters }} مقايضة ناجحة</p> --}}
                        </div>
                    </div>
                </div>
                
                @if(auth()->check() && auth()->id() !== $item->seller_id && $item->status == 'available')
                <a href="{{ route('user.offers.create', $item) }}" class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    <i class="fas fa-exchange-alt ml-2"></i> قدم عرضاً للمقايضة
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function toggleFavorite() {
    fetch('{{ route("user.favorites.toggle", $item) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endsection