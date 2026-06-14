<?php
// app/Http/Resources/VerificationResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VerificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'id_card_number' => $this->id_card_number,
            'id_card_image_front' => $this->id_card_image_front ? asset('storage/' . $this->id_card_image_front) : null,
            'id_card_image_back' => $this->id_card_image_back ? asset('storage/' . $this->id_card_image_back) : null,
            'verification_status' => $this->verification_status,
            'status_text' => $this->status_text,
            'is_verified' => $this->is_verified,
            'rejection_reason' => $this->rejection_reason,
            'verified_by' => $this->verified_by,
            'verified_by_user' => new UserResource($this->whenLoaded('verifiedBy')),
            'verified_at' => $this->verified_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}