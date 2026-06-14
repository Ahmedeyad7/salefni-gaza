<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id',
        'item_name',
        'quantity',
        'unit',
        'estimated_points',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'estimated_points' => 'integer',
    ];
    
    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
    
    public function getQuantityFormattedAttribute()
    {
        $unit = $this->unit ? $this->unit : '';
        return "{$this->quantity} {$unit}";
    }
    
    public function getTotalEstimatedPointsAttribute()
    {
        if ($this->estimated_points) {
            return $this->estimated_points * $this->quantity;
        }
        return null;
    }
}