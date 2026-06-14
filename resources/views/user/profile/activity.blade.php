{{-- resources/views/user/profile/activity.blade.php --}}
@extends('layouts.app')

@section('title', 'نشاطاتي')

@section('content')
<div class="max-w-4xl mx-auto" style=" margin-bottom: 80px;">
    <div class="bg-white rounded-xl shadow-md overflow-hidden" >
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 text-white" style="margin-top: 120px;">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-xl font-bold">📊 نشاطاتي</h1>
                    <p class="text-blue-100 text-sm">أحدث أنشطتك على المنصة</p>
                </div>
                <a href="{{ route('user.profile.index') }}" class="text-white hover:text-blue-200">
                    ← العودة
                </a>
            </div>
        </div>
        
        <div class="divide-y">
            @forelse($activities as $activity)
            <div class="px-6 py-4 hover:bg-gray-50 transition flex items-start gap-3">
                <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center
                    @if($activity['type'] == 'item') bg-green-100 text-green-600
                    @elseif($activity['type'] == 'offer') bg-blue-100 text-blue-600
                    @else bg-purple-100 text-purple-600 @endif">
                    @if($activity['type'] == 'item') 📦
                    @elseif($activity['type'] == 'offer') 🔄
                    @else 💰 @endif
                </div>
                <div class="flex-1">
                    <p class="font-medium">{{ $activity['title'] }}</p>
                    <p class="text-sm text-gray-500">{{ $activity['date']->diffForHumans() }}</p>
                </div>
                <a href="{{ $activity['link'] }}" class="text-blue-600 hover:underline text-sm">
                    عرض ←
                </a>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-gray-500">
                <div class="text-6xl mb-4">📭</div>
                <p>لا توجد أنشطة بعد</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection