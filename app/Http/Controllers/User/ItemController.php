<?php
// app/Http/Controllers/User/ItemController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }
    
    // عرض جميع السلع (للمستخدم العادي)
    public function index(Request $request)
    {
        $query = Item::with(['seller', 'category'])
            ->where('status', 'available');
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        // فلتر حسب التصنيف
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }
        
        // فلتر حسب المنطقة
        if ($request->has('location') && $request->location) {
            $query->whereHas('seller', function($q) use ($request) {
                $q->where('location_area', $request->location);
            });
        }
        
        $items = $query->latest()->paginate(12);
        $categories = Category::where('is_active', true)->get();
        
        return view('user.items.index', compact('items', 'categories'));
    }
    
    // عرض سلعة محددة
    public function show(Item $item)
    {
        // زيادة عدد المشاهدات
        $item->increment('views_count');
        
        $relatedItems = Item::where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->where('status', 'available')
            ->limit(4)
            ->get();
        
        // التحقق من وجود عرض سابق من المستخدم الحالي
        $existingOffer = null;
        if (auth()->check()) {
            $existingOffer = \App\Models\Offer::where('item_id', $item->id)
                ->where('offered_by', auth()->id())
                ->where('status', 'pending')
                ->first();
        }
        
        return view('user.items.show', compact('item', 'relatedItems', 'existingOffer'));
    }
    
    // عرض سلعاتي (للمستخدم فقط)
    public function myItems()
    {
        $items = Item::where('seller_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(10);
        
        return view('user.items.my-items', compact('items'));
    }
    
    // عرض نموذج إضافة سلعة
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('user.items.create', compact('categories'));
    }
    
    public function test()
    {
        $categories = Category::where('is_active', true)->get();
        return view('user.items.create', compact('categories'));
    }
    
    // حفظ سلعة جديدة (بدون نقاط)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'description' => 'required|string|min:20',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:جديد,مثل جديد,جيد,مقبول',
            'is_service' => 'boolean',
            'quantity_available' => 'integer|min:1',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        // رفع الصور
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('items', 'public');
                $images[] = $path;
            }
        }
        
        $item = Item::create([
            'seller_id' => auth()->id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'is_service' => $request->is_service ?? false,
            'requested_points' => 0, // قيمة افتراضية
            'quantity_available' => $request->quantity_available ?? 1,
            'remaining_quantity' => $request->quantity_available ?? 1,
            'condition' => $request->condition,
            'images' => $images,
            'status' => 'available',
            'expires_at' => now()->addDays(30),
        ]);
        
        return redirect()->route('user.items.show', $item)
            ->with('success', 'تم إضافة السلعة بنجاح! 🎉');
    }
    
    // عرض نموذج تعديل سلعة
    public function edit(Item $item)
    {
        // التحقق من أن المستخدم هو صاحب السلعة
        if ($item->seller_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بتعديل هذه السلعة');
        }
        
        $categories = Category::where('is_active', true)->get();
        return view('user.items.edit', compact('item', 'categories'));
    }
    
    // تحديث سلعة (بدون نقاط)
    public function update(Request $request, Item $item)
    {
        // التحقق من أن المستخدم هو صاحب السلعة
        if ($item->seller_id !== auth()->id()) {
            abort(403);
        }
        
        $request->validate([
            'name' => 'required|string|max:200',
            'description' => 'required|string|min:20',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:جديد,مثل جديد,جيد,مقبول',
            'is_service' => 'boolean',
            'quantity_available' => 'integer|min:1',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            'remove_images' => 'nullable|array',
        ]);
        
        // حذف الصور المحددة
        if ($request->has('remove_images')) {
            $currentImages = $item->images ?? [];
            foreach ($request->remove_images as $index) {
                if (isset($currentImages[$index])) {
                    Storage::disk('public')->delete($currentImages[$index]);
                    unset($currentImages[$index]);
                }
            }
            $item->images = array_values($currentImages);
        }
        
        // رفع صور جديدة
        if ($request->hasFile('images')) {
            $newImages = $item->images ?? [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('items', 'public');
                $newImages[] = $path;
            }
            $item->images = $newImages;
        }
        
        // تحديث البيانات (بدون نقاط)
        $item->update([
            'name' => $request->name,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'condition' => $request->condition,
            'is_service' => $request->is_service ?? false,
            'quantity_available' => $request->quantity_available ?? 1,
            'remaining_quantity' => $request->quantity_available ?? 1,
            // 'requested_points' لا يتم تحديثه
        ]);
        
        return redirect()->route('user.items.show', $item)
            ->with('success', 'تم تحديث السلعة بنجاح! ✏️');
    }
    
    // حذف سلعة
    public function destroy(Item $item)
    {
        // التحقق من أن المستخدم هو صاحب السلعة
        if ($item->seller_id !== auth()->id()) {
            abort(403);
        }
        
        // حذف الصور
        if ($item->images) {
            foreach ($item->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $item->delete();
        
        return redirect()->route('user.items.index')
            ->with('success', 'تم حذف السلعة بنجاح! 🗑️');
    }
}