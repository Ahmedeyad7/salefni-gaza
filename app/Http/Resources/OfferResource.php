<?php
// app/Http/Resources/OfferResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'item_id' => $this->item_id,
            'item' => new ItemResource($this->whenLoaded('item')),
            'offered_by' => $this->offered_by,
            'offered_by_user' => new UserResource($this->whenLoaded('offeredByUser')),
            'offered_items_details' => $this->offered_items_details,
            'offered_points' => $this->offered_points,
            'status' => $this->status,
            'status_text' => $this->status_text,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}