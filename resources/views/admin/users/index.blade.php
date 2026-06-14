{{-- resources/views/admin/users/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'المستخدمين')

@section('content')
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">👥 إدارة المستخدمين</h2>
                <p class="text-gray-500 text-sm mt-1">إدارة جميع المستخدمين والمديرين في المنصة</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.admins.create') }}"
                    class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    + إضافة مدير جديد
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="px-6 py-4 border-b bg-gray-50">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" placeholder="🔍 بحث بالاسم أو البريد أو الهاتف..."
                        value="{{ request('search') }}"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <select name="type"
                        class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">👤 كل المستخدمين</option>
                        <option value="admin" {{ request('type') == 'admin' ? 'selected' : '' }}>👑 المديرين</option>
                        <option value="user" {{ request('type') == 'user' ? 'selected' : '' }}>👤 المستخدمين العاديين
                        </option>
                    </select>
                </div>
                <div>
                    <select name="status"
                        class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">📊 كل الحالات</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>✅ نشط</option>
                        <option value="banned" {{ request('status') == 'banned' ? 'selected' : '' }}>⛔ محظور</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>⚫ غير نشط</option>
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    فلترة
                </button>
                @if (request()->anyFilled(['search', 'type', 'status']))
                    <a href="{{ route('admin.users.index') }}"
                        class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                        إلغاء الفلتر
                    </a>
                @endif
            </form>
        </div>

        <!-- Users Table with ALL Columns -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">#ID</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">الصورة</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">الاسم</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">رقم الهاتف</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">البريد الإلكتروني</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">المنطقة</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">الحي</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">النقاط</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">النوع</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">الحالة</th>
                        <th class="px-3 py-4 text-right text-xs font-bold text-gray-600">تاريخ التسجيل</th>
                        <th class="px-3 py-4 text-center text-xs font-bold text-gray-600">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-3 py-4 text-sm font-mono">#{{ $user->id }}</td>
                            <td class="px-3 py-4">
                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                    class="w-10 h-10 rounded-full object-cover border-2 border-gray-200">
                            </td>
                            <td class="px-3 py-4">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="font-medium">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-3 py-4 text-sm font-mono dir-ltr">{{ $user->phone }}</td>
                            <td class="px-3 py-4 text-sm">{{ $user->email ?? '—' }}</td>
                            <td class="px-3 py-4 text-sm">{{ $user->location_area }}</td>
                            <td class="px-3 py-4 text-sm">{{ $user->neighborhood ?? '—' }}</td>
                            <td class="px-3 py-4">
                                <span class="font-bold text-green-600">{{ number_format($user->points_balance) }}</span>
                            </td>
                            <td class="px-3 py-4">
                                @if ($user->is_admin)
                                    <span
                                        class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-semibold">👑
                                        مدير</span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-semibold">👤
                                        مستخدم</span>
                                @endif
                            </td>
                            <td class="px-3 py-4">
                                @if ($user->is_banned)
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">⛔ محظور</span>
                                @elseif(!$user->is_active)
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⚫ غير نشط</span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ نشط</span>
                                @endif
                            </td>
                            <td class="px-3 py-4 text-sm">
                                {{ $user->created_at->format('Y/m/d') }}
                                <br>
                                <span class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-3 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                        class="text-blue-600 hover:text-blue-800 p-1" title="عرض">
                                        👁️
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="text-green-600 hover:text-green-800 p-1" title="تعديل">
                                        ✏️
                                    </a>
                                    <button type="button" onclick="confirmDelete({{ $user->id }})"
                                        class="text-red-600 hover:text-red-800 p-1" title="حذف">
                                        🗑️
                                    </button>
                                </div>
                                <form id="delete-form-{{ $user->id }}"
                                    action="{{ route('admin.users.destroy', $user) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="15" class="px-6 py-12 text-center text-gray-500">
                                <div class="text-6xl mb-4">📭</div>
                                <p>لا يوجد مستخدمين</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t">
            {{ $users->appends(request()->query())->links() }}
        </div>
    </div>

    <script>
        function confirmDelete(userId) {
            if (confirm('⚠️ هل أنت متأكد من حذف هذا المستخدم نهائياً؟ لا يمكن التراجع عن هذا الإجراء.')) {
                document.getElementById('delete-form-' + userId).submit();
            }
        }
    </script>
@endsection
