<?php
// app/Http/Resources/TransactionResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'offer_id' => $this->offer_id,
            'offer' => new OfferResource($this->whenLoaded('offer')),
            'from_user_id' => $this->from_user_id,
            'from_user' => new UserResource($this->whenLoaded('fromUser')),
            'to_user_id' => $this->to_user_id,
            'to_user' => new UserResource($this->whenLoaded('toUser')),
            'points_amount' => $this->points_amount,
            'transaction_type' => $this->transaction_type,
            'transaction_type_text' => $this->type_text,
            'status' => $this->status,
            'status_text' => $this->status_text,
            'completed_at' => $this->completed_at,
            'notes' => $this->notes,
            'has_dispute' => $this->dispute ? true : false,
            'dispute' => new DisputeResource($this->whenLoaded('dispute')),
            'ratings' => RatingResource::collection($this->whenLoaded('ratings')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}