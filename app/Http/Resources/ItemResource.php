<?php
// app/Http/Resources/ItemResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'seller_id' => $this->seller_id,
            'seller' => new UserResource($this->whenLoaded('seller')),
            'category_id' => $this->category_id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'name' => $this->name,
            'description' => $this->description,
            'is_service' => $this->is_service,
            'requested_points' => $this->requested_points,
            'quantity_available' => $this->quantity_available,
            'remaining_quantity' => $this->remaining_quantity,
            'condition' => $this->condition,
            'images' => $this->images,
            'first_image' => $this->first_image,
            'status' => $this->status,
            'views_count' => $this->views_count,
            'offers_count' => $this->offers_count,
            'is_favorited' => $this->when(auth()->check(), function() {
                return $this->isFavoritedByUser();
            }, false),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}