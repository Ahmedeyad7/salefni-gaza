<?php
// app/Http/Controllers/API/SearchController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Offer;
use App\Models\User;
use App\Http\Resources\ItemResource;
use App\Http\Resources\SearchResource;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    // البحث العام
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2'
        ]);

        $query = $request->get('q');
        $type = $request->get('type', 'all'); // all, items, offers, users

        $results = [];

        if ($type == 'all' || $type == 'items') {
            $items = Item::with(['seller', 'category'])
                ->where('status', 'available')
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', '%' . $query . '%')
                      ->orWhere('description', 'like', '%' . $query . '%');
                })
                ->limit(20)
                ->get();
            
            foreach ($items as $item) {
                $results[] = $item;
            }
        }

        if ($type == 'all' || $type == 'offers') {
            $offers = Offer::with(['item', 'offeredByUser'])
                ->where('status', 'pending')
                ->where(function($q) use ($query) {
                    $q->where('offered_items_details', 'like', '%' . $query . '%')
                      ->orWhereHas('item', function($q2) use ($query) {
                          $q2->where('name', 'like', '%' . $query . '%');
                      });
                })
                ->limit(20)
                ->get();
            
            foreach ($offers as $offer) {
                $results[] = $offer;
            }
        }

        // ترتيب النتائج حسب التاريخ
        $results = collect($results)->sortByDesc('created_at')->values();

        return response()->json([
            'success' => true,
            'query' => $query,
            'type' => $type,
            'total' => $results->count(),
            'results' => SearchResource::collection($results)
        ]);
    }

    // البحث المتقدم للسلع فقط
    public function advanced(Request $request)
    {
        $query = Item::with(['seller', 'category'])
            ->where('status', 'available');

        if ($request->has('q') && $request->q) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('location') && $request->location) {
            $query->whereHas('seller', function($q) use ($request) {
                $q->where('location_area', $request->location);
            });
        }

        if ($request->has('condition') && $request->condition) {
            $query->where('condition', $request->condition);
        }

        if ($request->has('is_service')) {
            $query->where('is_service', $request->is_service);
        }

        $items = $query->latest()->paginate($request->per_page ?? 20);

        return ItemResource::collection($items);
    }

    // بحث سريع (AutoComplete)
    public function autocomplete(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1'
        ]);

        $query = $request->get('q');

        $items = Item::where('status', 'available')
            ->where('name', 'like', '%' . $query . '%')
            ->limit(10)
            ->get(['id', 'name', 'first_image']);

        return response()->json([
            'success' => true,
            'results' => $items->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'image' => $item->first_image,
                    'url' => route('api.items.show', $item->id)
                ];
            })
        ]);
    }
}