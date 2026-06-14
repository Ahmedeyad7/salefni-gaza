{{-- resources/views/admin/favorites/top-items.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'أكثر السلع تفضيلاً')

@section('content')
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold">🏆 أكثر السلع تفضيلاً</h2>
            <a href="{{ route('admin.favorites.index') }}" class="text-gray-500 hover:text-gray-700">← العودة</a>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-right">#</th>
                    <th class="px-4 py-3 text-right">السلعة</th>
                    <th class="px-4 py-3 text-right">البائع</th>
                    <th class="px-4 py-3 text-right">عدد المرات في المفضلة</th>
                    <th class="px-4 py-3 text-center"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($topItems as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-center font-bold">
                        @if($index == 0) 🥇
                        @elseif($index == 1) 🥈
                        @elseif($index == 2) 🥉
                        @else {{ $index + 1 }} @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            @if($item->item->first_image)
                            <img src="{{ Storage::url($item->item->first_image) }}" class="w-10 h-10 object-cover rounded">
                            @endif
                            <span class="font-medium">{{ $item->item->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $item->item->seller->name }}</td>
                    <td class="px-4 py-3">
                        <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded-full text-sm">
                            {{ number_format($item->favorites_count) }} مفضلة
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('admin.items.show', $item->item) }}" class="text-blue-600 hover:underline">عرض السلعة</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t">
        {{ $topItems->links() }}
    </div>
</div>
@endsection