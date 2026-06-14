{{-- resources/views/admin/favorites/top-users.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'أكثر المستخدمين تفضيلاً')

@section('content')
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold">🏆 أكثر المستخدمين إضافة للمفضلة</h2>
            <a href="{{ route('admin.favorites.index') }}" class="text-gray-500 hover:text-gray-700">← العودة</a>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-4 text-right">#</th>
                    <th class="px-6 py-4 text-right">المستخدم</th>
                    <th class="px-6 py-4 text-right">رقم الهاتف</th>
                    <th class="px-6 py-4 text-right">عدد المفضلات</th>
                    <th class="px-6 py-4 text-right">تاريخ التسجيل</th>
                    <th class="px-6 py-4 text-center"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($topUsers as $index => $top)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-center font-bold text-lg">
                        @if($index == 0) 
                            <span class="text-yellow-500">🥇</span>
                        @elseif($index == 1) 
                            <span class="text-gray-400">🥈</span>
                        @elseif($index == 2) 
                            <span class="text-amber-600">🥉</span>
                        @else 
                            <span class="text-gray-500">{{ $index + 1 }}</span>
                        @endif
                     </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $top->user->avatar_url }}" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <p class="font-semibold">{{ $top->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $top->user->email ?? 'لا يوجد بريد' }}</p>
                            </div>
                        </div>
                     </td>
                    <td class="px-6 py-4 font-mono text-sm">{{ $top->user->phone }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm font-semibold">
                            ⭐ {{ number_format($top->favorites_count) }} مفضلة
                        </span>
                     </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $top->user->created_at->format('Y/m/d') }}
                        <br>
                        <span class="text-xs">{{ $top->user->created_at->diffForHumans() }}</span>
                     </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.users.show', $top->user) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm" title="عرض المستخدم">
                                👁️ عرض
                            </a>
                            <form action="{{ route('admin.favorites.clear-user', $top->user) }}" method="POST" class="inline"
                                  onsubmit="return confirm('⚠️ هل أنت متأكد من حذف جميع مفضلات هذا المستخدم؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" title="مسح المفضلات">
                                    🗑️ مسح
                                </button>
                            </form>
                        </div>
                     </td>
                 </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">⭐</div>
                        <p>لا توجد بيانات لعرضها</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($topUsers->count() > 0)
    <div class="px-6 py-4 border-t">
        {{ $topUsers->links() }}
    </div>
    @endif
</div>
@endsection