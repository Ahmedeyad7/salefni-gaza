{{-- resources/views/admin/categories/tree.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'شجرة التصنيفات')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold">🌳 شجرة التصنيفات</h2>
            <p class="text-gray-500 text-sm mt-1">عرض هيكلي لجميع التصنيفات والتصنيفات الفرعية</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-700">
            ← العودة للقائمة
        </a>
    </div>
    
    <div class="space-y-4">
        @foreach($categories as $category)
        <div class="border rounded-lg overflow-hidden">
            <!-- Parent Category -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="text-3xl">{{ $category->icon ?? '📁' }}</div>
                    <div>
                        <h3 class="text-lg font-bold">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-500">Slug: {{ $category->slug }}</p>
                    </div>
                    <div class="flex gap-2 ml-4">
                        @if($category->is_active)
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">مفعل</span>
                        @else
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">معطل</span>
                        @endif
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">{{ $category->items_count }} سلعة</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.categories.show', $category) }}" class="text-blue-600 hover:underline text-sm">عرض</a>
                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-green-600 hover:underline text-sm">تعديل</a>
                </div>
            </div>
            
            <!-- Children Categories -->
            @if($category->children->count() > 0)
            <div class="bg-white border-t">
                @foreach($category->children as $child)
                <div class="px-6 py-3 border-b last:border-b-0 flex justify-between items-center hover:bg-gray-50">
                    <div class="flex items-center gap-3 ml-8">
                        <div class="text-2xl">{{ $child->icon ?? '📄' }}</div>
                        <div>
                            <span class="font-medium">{{ $child->name }}</span>
                            <p class="text-xs text-gray-500">Slug: {{ $child->slug }}</p>
                        </div>
                        <div class="flex gap-2 ml-4">
                            @if($child->is_active)
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">مفعل</span>
                            @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">معطل</span>
                            @endif
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">{{ $child->items_count }} سلعة</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.categories.show', $child) }}" class="text-blue-600 hover:underline text-sm">عرض</a>
                        <a href="{{ route('admin.categories.edit', $child) }}" class="text-green-600 hover:underline text-sm">تعديل</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="bg-gray-50 px-6 py-3 text-gray-400 text-sm">
                لا توجد تصنيفات فرعية
            </div>
            @endif
        </div>
        @endforeach
        
        @if($categories->count() == 0)
        <div class="text-center py-12 text-gray-500">
            <div class="text-6xl mb-4">🌳</div>
            <p>لا توجد تصنيفات حالياً</p>
            <a href="{{ route('admin.categories.create') }}" class="mt-4 inline-block text-blue-600 hover:underline">
                + إضافة أول تصنيف
            </a>
        </div>
        @endif
    </div>
</div>
@endsection