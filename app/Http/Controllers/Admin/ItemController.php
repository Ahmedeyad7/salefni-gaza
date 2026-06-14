<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    // عرض قائمة السلع
    public function index(Request $request)
    {
        $query = Item::with(['seller', 'category']);
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        // فلتر حسب الحالة
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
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
        
        // فلتر حسب نوع السلعة (سلعة أو خدمة)
        if ($request->has('is_service') && $request->is_service !== '') {
            $query->where('is_service', $request->is_service);
        }
        
        $items = $query->latest()->paginate(20);
        $categories = Category::active()->ordered()->get();
        
        return view('admin.items.index', compact('items', 'categories'));
    }

    // عرض نموذج إضافة سلعة جديدة
public function create()
{
    $categories = Category::active()->ordered()->get();
    $users = User::where('is_banned', false)->orderBy('name')->get();
    
    return view('admin.items.create', compact('categories', 'users'));
}

// حفظ سلعة جديدة
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:200',
        'description' => 'required|string',
        'category_id' => 'required|exists:categories,id',
        'seller_id' => 'required|exists:users,id',
        'requested_points' => 'required|integer|min:1',
        'condition' => 'required|in:جديد,مثل جديد,جيد,مقبول',
        'status' => 'required|in:available,pending,bartered,expired,removed',
        'is_service' => 'boolean',
        'quantity_available' => 'integer|min:1',
        'images' => 'nullable|array|max:5',
        'images.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);
    
    // معالجة رفع الصور
    $images = [];
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('items', 'public');
            $images[] = $path;
        }
    }
    
    $item = Item::create([
        'seller_id' => $request->seller_id,
        'category_id' => $request->category_id,
        'name' => $request->name,
        'description' => $request->description,
        'is_service' => $request->is_service ?? false,
        'requested_points' => $request->requested_points,
        'quantity_available' => $request->quantity_available ?? 1,
        'remaining_quantity' => $request->quantity_available ?? 1,
        'condition' => $request->condition,
        'images' => $images,
        'status' => $request->status,
        'expires_at' => $request->status == 'available' ? now()->addDays(30) : null,
    ]);
    
    return redirect()->route('admin.items.show', $item)
        ->with('success', 'تم إضافة السلعة بنجاح');
}
    
    // عرض تفاصيل سلعة
    public function show(Item $item)
    {
        $item->load(['seller', 'category', 'offers.offeredByUser']);
        
        $stats = [
            'offers_count' => $item->offers()->count(),
            'pending_offers' => $item->offers()->where('status', 'pending')->count(),
            'accepted_offers' => $item->offers()->where('status', 'accepted')->count(),
            'rejected_offers' => $item->offers()->where('status', 'rejected')->count(),
            'views_count' => $item->views_count,
        ];
        
        return view('admin.items.show', compact('item', 'stats'));
    }
    
    // عرض نموذج تعديل سلعة
    public function edit(Item $item)
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.items.edit', compact('item', 'categories'));
    }
    
    // تحديث سلعة
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'requested_points' => 'required|integer|min:0',
            'condition' => 'required|in:جديد,مثل جديد,جيد,مقبول',
            'status' => 'required|in:available,pending,bartered,expired,removed',
            'is_service' => 'boolean',
            'quantity_available' => 'integer|min:1',
        ]);
        
        $item->update($request->except(['_token', '_method', 'images', 'existing_images']));
        
        // معالجة الصور إذا وجدت
        if ($request->has('existing_images')) {
            $images = json_decode($request->existing_images, true) ?? [];
            $item->images = $images;
            $item->save();
        }
        
        return redirect()->route('admin.items.show', $item)
            ->with('success', 'تم تحديث السلعة بنجاح');
    }
    
    // تغيير حالة السلعة
    public function changeStatus(Request $request, Item $item)
    {
        $request->validate([
            'status' => 'required|in:available,pending,bartered,expired,removed'
        ]);
        
        $item->update(['status' => $request->status]);
        
        return back()->with('success', 'تم تغيير حالة السلعة بنجاح');
    }
    
    // حذف سلعة
    public function destroy(Item $item)
    {
        // حذف الصور المرتبطة
        if ($item->images) {
            foreach ($item->images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                }
            }
        }
        
        $item->delete();
        
        return redirect()->route('admin.items.index')
            ->with('success', 'تم حذف السلعة بنجاح');
    }
    
    public function toggleActive(Item $item)
    {
        $newStatus = $item->status === 'available' ? 'removed' : 'available';
        $item->update(['status' => $newStatus]);
        
        $message = $newStatus === 'available' ? 'تم تفعيل السلعة' : 'تم تعطيل السلعة';
        return back()->with('success', $message);
    }
}