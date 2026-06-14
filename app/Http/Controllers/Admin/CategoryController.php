<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // عرض قائمة التصنيفات
    public function index(Request $request)
    {
        $query = Category::withCount('items');
        
        // بحث
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // فلتر حسب الحالة
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }
        
        $categories = $query->orderBy('sort_order')->orderBy('name')->paginate(20);
        
        return view('admin.categories.index', compact('categories'));
    }
    
    // عرض نموذج إضافة تصنيف جديد
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.categories.create', compact('categories'));
    }
    
    // حفظ تصنيف جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'icon' => 'nullable|string|max:10',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        
        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon' => $request->icon,
            'parent_id' => $request->parent_id,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->is_active ?? true,
        ]);
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'تم إضافة التصنيف بنجاح');
    }
    
    // عرض تفاصيل تصنيف
    public function show(Category $category)
    {
        $category->load('parent', 'children');
        
        $stats = [
            'items_count' => $category->items()->count(),
            'children_count' => $category->children()->count(),
            'active_items' => $category->items()->where('status', 'available')->count(),
        ];
        
        $recentItems = $category->items()->with('seller')->latest()->take(10)->get();
        
        return view('admin.categories.show', compact('category', 'stats', 'recentItems'));
    }
    
    // عرض نموذج تعديل تصنيف
    public function edit(Category $category)
    {
        $categories = Category::where('id', '!=', $category->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
            
        return view('admin.categories.edit', compact('category', 'categories'));
    }
    
    // تحديث تصنيف
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'icon' => 'nullable|string|max:10',
            'parent_id' => 'nullable|exists:categories,id|not_in:' . $category->id,
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        
        // منع جعل التصنيف أباً لنفسه
        if ($request->parent_id == $category->id) {
            return back()->with('error', 'لا يمكن جعل التصنيف أباً لنفسه');
        }
        
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'icon' => $request->icon,
            'parent_id' => $request->parent_id,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->is_active ?? true,
        ]);
        
        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'تم تحديث التصنيف بنجاح');
    }
    
    // تبديل حالة التصنيف (تفعيل/تعطيل)
    public function toggleActive(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        
        $status = $category->is_active ? 'مفعل' : 'معطل';
        return back()->with('success', "تم {$status} التصنيف بنجاح");
    }
    
    // حذف تصنيف
    public function destroy(Category $category)
    {
        // التحقق من وجود سلع في هذا التصنيف
        if ($category->items()->count() > 0) {
            return back()->with('error', 'لا يمكن حذف هذا التصنيف لأنه يحتوي على سلع. قم بنقل السلع إلى تصنيف آخر أولاً.');
        }
        
        // التحقق من وجود تصنيفات فرعية
        if ($category->children()->count() > 0) {
            return back()->with('error', 'لا يمكن حذف هذا التصنيف لأنه يحتوي على تصنيفات فرعية.');
        }
        
        $category->delete();
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'تم حذف التصنيف بنجاح');
    }
    
    // إعادة ترتيب التصنيفات
    public function reorder(Request $request)
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*' => 'exists:categories,id',
        ]);
        
        foreach ($request->orders as $index => $id) {
            Category::where('id', $id)->update(['sort_order' => $index]);
        }
        
        return response()->json(['success' => true]);
    }
    
    // عرض جميع التصنيفات بشكل شجري (لإدارة العروض)
    public function tree()
    {
        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->get();
            
        return view('admin.categories.tree', compact('categories'));
    }
}