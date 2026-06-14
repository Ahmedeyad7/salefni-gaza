{{-- resources/views/admin/transactions/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'المعاملات')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
        <div class="bg-white rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-gray-800">{{ number_format($stats['total']) }}</div>
            <div class="text-sm text-gray-500">إجمالي المعاملات</div>
        </div>
        <div class="bg-blue-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['total_points']) }}</div>
            <div class="text-sm text-blue-600">💰 إجمالي النقاط</div>
        </div>
        <div class="bg-green-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['completed']) }}</div>
            <div class="text-sm text-green-600">✅ مكتملة</div>
        </div>
        <div class="bg-yellow-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['pending']) }}</div>
            <div class="text-sm text-yellow-600">⏳ معلقة</div>
        </div>
        <div class="bg-red-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-red-600">{{ number_format($stats['disputed']) }}</div>
            <div class="text-sm text-red-600">⚠️ في نزاع</div>
        </div>
        <div class="bg-purple-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['refunded']) }}</div>
            <div class="text-sm text-purple-600">🔄 مسترجعة</div>
        </div>
        <div class="bg-gray-50 rounded-xl shadow-md p-4 text-center">
            <div class="text-2xl font-bold text-gray-600">{{ number_format($stats['failed']) }}</div>
            <div class="text-sm text-gray-600">❌ فاشلة</div>
        </div>
    </div>
    
    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">💰 إدارة المعاملات</h2>
                <p class="text-gray-500 text-sm mt-1">مراقبة وإدارة جميع معاملات النقاط والمقايضات</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.transactions.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    + إضافة معاملة جديدة
                </a>
                <a href="{{ route('admin.transactions.statistics') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    📊 إحصائيات
                </a>
                <a href="{{ route('admin.transactions.export') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    📥 تصدير CSV
                </a>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="px-6 py-4 border-b bg-gray-50">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" placeholder="🔍 بحث بالمعاملة أو المستخدم..." 
                           value="{{ request('search') }}"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <select name="status" class="px-4 py-2 border rounded-lg">
                        <option value="">📊 كل الحالات</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>✅ مكتملة</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ معلقة</option>
                        <option value="disputed" {{ request('status') == 'disputed' ? 'selected' : '' }}>⚠️ في نزاع</option>
                        <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>🔄 مسترجعة</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>❌ فاشلة</option>
                    </select>
                </div>
                <div>
                    <select name="transaction_type" class="px-4 py-2 border rounded-lg">
                        <option value="">🔄 كل الأنواع</option>
                        <option value="points_transfer" {{ request('transaction_type') == 'points_transfer' ? 'selected' : '' }}>💰 تحويل نقاط</option>
                        <option value="barter_exchange" {{ request('transaction_type') == 'barter_exchange' ? 'selected' : '' }}>🔄 مقايضة</option>
                        <option value="admin_adjustment" {{ request('transaction_type') == 'admin_adjustment' ? 'selected' : '' }}>⚙️ تعديل إداري</option>
                    </select>
                </div>
                <div>
                    <input type="number" name="min_points" placeholder="الحد الأدنى للنقاط" value="{{ request('min_points') }}"
                           class="w-32 px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <input type="number" name="max_points" placeholder="الحد الأقصى" value="{{ request('max_points') }}"
                           class="w-32 px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-4 py-2 border rounded-lg">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    فلترة
                </button>
                @if(request()->anyFilled(['search', 'status', 'transaction_type', 'min_points', 'max_points', 'date_from', 'date_to']))
                <a href="{{ route('admin.transactions.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                    إلغاء الفلتر
                </a>
                @endif
            </form>
        </div>
        
        <!-- Transactions Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">#ID</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">من</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">إلى</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">النقاط</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">النوع</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">الحالة</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">التاريخ</th>
                        <th class="px-4 py-4 text-right text-xs font-bold text-gray-600">تاريخ الإكمال</th>
                        <th class="px-4 py-4 text-center text-xs font-bold text-gray-600">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($transactions as $transaction)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-4 text-sm font-mono">#{{ $transaction->id }}</td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $transaction->fromUser->avatar_url }}" class="w-8 h-8 rounded-full">
                            <div>
                                <p class="font-medium">{{ $transaction->fromUser->name }}</p>
                                <p class="text-xs text-gray-500">{{ $transaction->fromUser->phone }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $transaction->toUser->avatar_url }}" class="w-8 h-8 rounded-full">
                            <div>
                                <p class="font-medium">{{ $transaction->toUser->name }}</p>
                                <p class="text-xs text-gray-500">{{ $transaction->toUser->phone }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <span class="font-bold text-green-600">{{ number_format($transaction->points_amount) }}</span>
                    </td>
                    <td class="px-4 py-4">
                        @if($transaction->transaction_type == 'points_transfer')
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">💰 تحويل نقاط</span>
                        @elseif($transaction->transaction_type == 'barter_exchange')
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">🔄 مقايضة</span>
                        @else
                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">⚙️ تعديل إداري</span>
                        @endif
                    </td>
                    <td class="px-4 py-4">
                        @if($transaction->status == 'completed')
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">✅ مكتملة</span>
                        @elseif($transaction->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">⏳ معلقة</span>
                        @elseif($transaction->status == 'disputed')
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">⚠️ في نزاع</span>
                        @elseif($transaction->status == 'refunded')
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">🔄 مسترجعة</span>
                        @else
                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">❌ فاشلة</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm">
                        {{ $transaction->created_at->format('Y/m/d') }}
                        <br>
                        <span class="text-xs text-gray-400">{{ $transaction->created_at->diffForHumans() }}</span>
                    </td>
                    <td class="px-4 py-4 text-sm">
                        @if($transaction->completed_at)
                        {{ $transaction->completed_at->format('Y/m/d') }}
                        @else
                        <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.transactions.show', $transaction) }}" 
                               class="text-blue-600 hover:text-blue-800" title="عرض">
                                👁️
                            </a>
                            <a href="{{ route('admin.transactions.edit', $transaction) }}" 
                               class="text-green-600 hover:text-green-800" title="تعديل">
                                ✏️
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-6xl mb-4">💰</div>
                        <p>لا توجد معاملات</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t bg-white rounded-xl shadow-md">
        {{ $transactions->appends(request()->query())->links() }}
    </div>
</div>
@endsection