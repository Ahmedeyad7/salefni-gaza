<?php
// app/Http/Resources/SearchResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SearchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->getType(), // item, offer, user
            'url' => $this->getUrl(),
            'image' => $this->getImage(),
            'created_at' => $this->created_at,
        ];
    }

    private function getType()
    {
        if ($this->resource instanceof \App\Models\Item) {
            return 'item';
        }
        if ($this->resource instanceof \App\Models\Offer) {
            return 'offer';
        }
        if ($this->resource instanceof \App\Models\User) {
            return 'user';
        }
        return 'unknown';
    }

    private function getUrl()
    {
        if ($this->resource instanceof \App\Models\Item) {
            return route('api.items.show', $this->id);
        }
        return null;
    }

    private function getImage()
    {
        if ($this->resource instanceof \App\Models\Item) {
            return $this->first_image;
        }
        return null;
    }
}