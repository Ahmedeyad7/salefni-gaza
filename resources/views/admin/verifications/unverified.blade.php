{{-- resources/views/admin/verifications/unverified.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'المستخدمين غير الموثقين')

@section('content')
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">👤 المستخدمين غير الموثقين</h2>
            <p class="text-gray-500 text-sm mt-1">المستخدمون الذين لم يقدموا طلب توثيق هوية أو تم رفض طلبهم</p>
        </div>
        <a href="{{ route('admin.verifications.index') }}" class="text-gray-500 hover:text-gray-700">
            ← العودة للطلبات
        </a>
    </div>
    
    <!-- Users Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-4 text-right">المستخدم</th>
                    <th class="px-4 py-4 text-right">رقم الهاتف</th>
                    <th class="px-4 py-4 text-right">المنطقة</th>
                    <th class="px-4 py-4 text-right">تاريخ التسجيل</th>
                    <th class="px-4 py-4 text-right">حالة التوثيق</th>
                    <th class="px-4 py-4 text-center">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $user->avatar_url }}" class="w-8 h-8 rounded-full">
                            <span class="font-medium">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 font-mono">{{ $user->phone }}</td>
                    <td class="px-4 py-4">{{ $user->location_area }}</td>
                    <td class="px-4 py-4 text-sm">{{ $user->created_at->format('Y/m/d') }}</td>
                    <td class="px-4 py-4">
                        @if($user->verification && $user->verification->verification_status == 'rejected')
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">❌ مرفوض</span>
                        @else
                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">📝 لم يقدم طلباً</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:text-blue-800">👁️ عرض</a>
                            <form action="{{ route('admin.verifications.send-request', $user) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800" title="إنشاء طلب توثيق">
                                    📝 إنشاء طلب
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">🎉</div>
                        <p>جميع المستخدمين موثقون! لا يوجد مستخدمين غير موثقين.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t">
        {{ $users->links() }}
    </div>
</div>
@endsection