<?php
// app/Http/Resources/OfferItemResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'offer_id' => $this->offer_id,
            'item_name' => $this->item_name,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'quantity_formatted' => $this->quantity_formatted,
            'estimated_points' => $this->estimated_points,
            'total_estimated_points' => $this->total_estimated_points,
            'created_at' => $this->created_at,
        ];
    }
}