<?php
// app/Http/Resources/PointLogResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PointLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'transaction_id' => $this->transaction_id,
            'transaction' => new TransactionResource($this->whenLoaded('transaction')),
            'amount' => $this->amount,
            'amount_formatted' => $this->amount_formatted,
            'is_credit' => $this->is_credit,
            'is_debit' => $this->is_debit,
            'balance_before' => $this->balance_before,
            'balance_after' => $this->balance_after,
            'reason' => $this->reason,
            'created_at' => $this->created_at,
        ];
    }
}