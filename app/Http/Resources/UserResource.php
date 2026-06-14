<?php
// app/Http/Resources/UserResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'avatar' => $this->avatar_url,
            'location_area' => $this->location_area,
            'neighborhood' => $this->neighborhood,
            'points_balance' => $this->points_balance,
            'rating_avg' => $this->rating_avg,
            'total_ratings' => $this->total_ratings,
            'successful_barters' => $this->successful_barters,
            'is_verified' => $this->is_verified,
            'is_admin' => $this->is_admin,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}