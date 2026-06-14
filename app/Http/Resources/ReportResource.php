<?php
// app/Http/Resources/ReportResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'item_id' => $this->item_id,
            'item' => new ItemResource($this->whenLoaded('item')),
            'reported_by' => $this->reported_by,
            'reported_by_user' => new UserResource($this->whenLoaded('reportedBy')),
            'reason' => $this->reason,
            'reason_text' => $this->reason_text,
            'description' => $this->description,
            'status' => $this->status,
            'status_text' => $this->status_text,
            'action_taken' => $this->action_taken,
            'reviewed_by' => $this->reviewed_by,
            'reviewed_by_user' => new UserResource($this->whenLoaded('reviewedBy')),
            'reviewed_at' => $this->reviewed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}