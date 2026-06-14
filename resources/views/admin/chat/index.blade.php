{{-- resources/views/admin/chat/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'المحادثات')

@section('content')
<div class="bg-white rounded-xl shadow-md overflow-hidden h-[calc(100vh-200px)]">
    <div class="flex h-full">
        <!-- قائمة المحادثات -->
        <div class="w-80 border-l flex flex-col">
            <div class="p-4 border-b bg-gray-50">
                <h2 class="font-bold text-lg">💬 المحادثات</h2>
            </div>
            <div class="flex-1 overflow-y-auto">
                @forelse($conversations as $conv)
                <a href="{{ route('admin.chat.conversation', $conv['user']) }}" 
                   class="block p-4 border-b hover:bg-gray-50 transition">
                    <div class="flex items-center gap-3">
                        <img src="{{ $conv['user']->avatar_url }}" class="w-10 h-10 rounded-full">
                        <div class="flex-1">
                            <p class="font-semibold">{{ $conv['user']->name }}</p>
                            <p class="text-sm text-gray-500 truncate">{{ Str::limit($conv['last_message']->message, 40) }}</p>
                        </div>
                        @if($conv['unread_count'] > 0)
                        <span class="bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $conv['unread_count'] }}
                        </span>
                        @endif
                    </div>
                </a>
                @empty
                <div class="p-8 text-center text-gray-500">
                    <div class="text-4xl mb-2">💬</div>
                    <p>لا توجد محادثات بعد</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- منطقة الترحيب -->
        <div class="flex-1 flex items-center justify-center bg-gray-50">
            <div class="text-center">
                <div class="text-6xl mb-4">💬</div>
                <h3 class="text-xl font-bold text-gray-600">مرحباً في مركز المحادثات</h3>
                <p class="text-gray-500 mt-2">اختر محادثة من القائمة</p>
            </div>
        </div>
    </div>
</div>
@endsection