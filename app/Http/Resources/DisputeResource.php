<?php
// app/Http/Resources/DisputeResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DisputeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transaction_id' => $this->transaction_id,
            'transaction' => new TransactionResource($this->whenLoaded('transaction')),
            'reported_by' => $this->reported_by,
            'reported_by_user' => new UserResource($this->whenLoaded('reportedBy')),
            'reason' => $this->reason,
            'reason_text' => $this->reason_text,
            'description' => $this->description,
            'evidence_images' => $this->evidence_images,
            'status' => $this->status,
            'resolution' => $this->resolution,
            'resolution_text' => $this->resolution_text,
            'resolution_notes' => $this->resolution_notes,
            'resolved_by' => $this->resolved_by,
            'resolved_by_user' => new UserResource($this->whenLoaded('resolvedBy')),
            'resolved_at' => $this->resolved_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}