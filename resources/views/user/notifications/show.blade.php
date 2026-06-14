{{-- resources/views/user/notifications/show.blade.php --}}
@extends('layouts.app')

@section('title', $notification->title)

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6" style="margin-top: 100px">
            <a href="{{ route('user.notifications.index') }}" class="text-pal-green hover:underline inline-flex items-center gap-1">
                <i class="fas fa-arrow-right"></i> العودة إلى الإشعارات
            </a>
        </div>
        
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-pal-green to-pal-green-light px-6 py-6 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            @switch($notification->type)
                                @case('offer_received')
                                    <i class="fas fa-exchange-alt text-2xl"></i>
                                    @break
                                @case('offer_accepted')
                                    <i class="fas fa-check-circle text-2xl"></i>
                                    @break
                                @case('offer_rejected')
                                    <i class="fas fa-times-circle text-2xl"></i>
                                    @break
                                @case('transaction_completed')
                                    <i class="fas fa-hand-holding-usd text-2xl"></i>
                                    @break
                                @default
                                    <i class="fas fa-bell text-2xl"></i>
                            @endswitch
                            <span class="text-sm bg-white/20 px-2 py-1 rounded-full">{{ $notification->type_text }}</span>
                        </div>
                        <h1 class="text-2xl font-bold">{{ $notification->title }}</h1>
                        <p class="text-green-100 text-sm mt-2">{{ $notification->created_at->format('Y/m/d H:i:s') }}</p>
                    </div>
                    <div class="flex gap-2">
                        @if(!$notification->is_read)
                            <form action="{{ route('user.notifications.read', $notification) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-white text-pal-green px-3 py-1 rounded-lg text-sm hover:bg-gray-100">
                                    تحديث كمقروء
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('user.notifications.destroy', $notification) }}" method="POST" 
                              onsubmit="return confirm('حذف هذا الإشعار؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-700">
                                حذف
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Body -->
            <div class="p-6">
                <div class="prose max-w-none">
                    <p class="text-gray-700 text-lg leading-relaxed">{{ $notification->body }}</p>
                </div>
                
                @if($notification->data && isset($notification->data['url']))
                <div class="mt-6 pt-4 border-t">
                    <a href="{{ $notification->data['url'] }}" class="bg-pal-green text-white px-6 py-2 rounded-full inline-flex items-center gap-2 hover:bg-pal-green-light transition">
                        <i class="fas fa-eye"></i> عرض التفاصيل
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection