{{-- resources/views/user/chat/index.blade.php --}}
@extends('layouts.app')

@section('title', 'المحادثات')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8" style="margin-top: 100px">
            <h1 class="font-amiri text-3xl md:text-4xl font-bold text-pal-black flex items-center gap-3">
                <i class="fas fa-comments text-pal-green"></i>
                محادثاتي
            </h1>
            <p class="text-gray-500 mt-1">المحادثات مع المستخدمين بعد قبول العروض</p>
        </div>
        
        @if(count($conversations) > 0)
        <div class="space-y-4">
            @foreach($conversations as $conv)
            <a href="{{ route('user.chat.conversation', $conv['user']) }}" 
               class="block bg-white rounded-2xl shadow-md hover:shadow-lg transition overflow-hidden">
                <div class="p-4 flex items-center gap-4">
                    <img src="{{ $conv['user']->avatar_url }}" class="w-14 h-14 rounded-full object-cover">
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-bold text-lg">{{ $conv['user']->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $conv['user']->location_area }}</p>
                            </div>
                            @if($conv['unread_count'] > 0)
                                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $conv['unread_count'] }}</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center mt-1">
                            <p class="text-sm text-gray-600 truncate">
                                {{ $conv['last_message'] ? $conv['last_message']->message : 'ابدأ المحادثة' }}
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ $conv['last_message'] ? $conv['last_message']->created_at->diffForHumans() : '' }}
                            </p>
                        </div>
                        <p class="text-xs text-pal-green mt-1">
                            <i class="fas fa-exchange-alt ml-1"></i> عرض على سلعة: {{ $conv['offer']->item->name }}
                        </p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-2xl shadow-md p-12 text-center">
            <div class="text-6xl mb-4">💬</div>
            <h3 class="text-xl font-bold text-pal-black mb-2">لا توجد محادثات</h3>
            <p class="text-gray-500 mb-6">ستظهر هنا المحادثات بعد قبول العروض</p>
            <a href="{{ route('items.index') }}" class="bg-pal-green text-white px-6 py-2 rounded-full inline-flex items-center gap-2 hover:bg-pal-green-light transition">
                <i class="fas fa-search"></i> تصفح السلع
            </a>
        </div>
        @endif
    </div>
</div>
@endsection