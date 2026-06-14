<?php
// app/Http/Controllers/API/ItemController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use App\Http\Resources\ItemResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    // عرض جميع السلع
    public function index(Request $request)
    {
        $query = Item::with(['seller', 'category'])
            ->where('status', 'available');

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('location')) {
            $query->whereHas('seller', function($q) use ($request) {
                $q->where('location_area', $request->location);
            });
        }

        $items = $query->latest()->paginate($request->per_page ?? 15);

        return ItemResource::collection($items);
    }

    // عرض سلعة محددة
    public function show(Item $item)
    {
        $item->increment('views_count');
        $item->load(['seller', 'category']);

        return response()->json([
            'success' => true,
            'item' => new ItemResource($item)
        ]);
    }

    // إضافة سلعة جديدة
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:200',
            'description' => 'required|string|min:20',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:جديد,مثل جديد,جيد,مقبول',
            'is_service' => 'boolean',
            'quantity_available' => 'integer|min:1',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('items', 'public');
                $images[] = $path;
            }
        }

        $item = Item::create([
            'seller_id' => $request->user()->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'is_service' => $request->is_service ?? false,
            'requested_points' => 0,
            'quantity_available' => $request->quantity_available ?? 1,
            'remaining_quantity' => $request->quantity_available ?? 1,
            'condition' => $request->condition,
            'images' => $images,
            'status' => 'available',
            'expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            'success' => true,
            'item' => new ItemResource($item),
            'message' => 'تم إضافة السلعة بنجاح'
        ], 201);
    }

    // تحديث سلعة
    public function update(Request $request, Item $item)
    {
        if ($item->seller_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:200',
            'description' => 'required|string|min:20',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:جديد,مثل جديد,جيد,مقبول',
            'is_service' => 'boolean',
            'quantity_available' => 'integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $item->update($request->only([
            'name', 'description', 'category_id', 'condition', 'is_service', 'quantity_available'
        ]));

        return response()->json([
            'success' => true,
            'item' => new ItemResource($item),
            'message' => 'تم تحديث السلعة بنجاح'
        ]);
    }

    // حذف سلعة
    public function destroy(Request $request, Item $item)
    {
        if ($item->seller_id !== $request->user()->id) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        if ($item->images) {
            foreach ($item->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف السلعة بنجاح'
        ]);
    }

    // سلعاتي (عروض المستخدم)
    public function myItems(Request $request)
    {
        $items = Item::where('seller_id', $request->user()->id)
            ->with('category')
            ->latest()
            ->paginate($request->per_page ?? 15);

        return ItemResource::collection($items);
    }
}