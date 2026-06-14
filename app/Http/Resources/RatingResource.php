<?php
// app/Http/Resources/RatingResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RatingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transaction_id' => $this->transaction_id,
            'transaction' => new TransactionResource($this->whenLoaded('transaction')),
            'rater_id' => $this->rater_id,
            'rater' => new UserResource($this->whenLoaded('rater')),
            'rated_id' => $this->rated_id,
            'rated' => new UserResource($this->whenLoaded('rated')),
            'rating' => $this->rating,
            'comment' => $this->comment,
            'communication_score' => $this->communication_score,
            'delivery_score' => $this->delivery_score,
            'average_score' => $this->average_score,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}