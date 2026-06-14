<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'description',
        'is_service',
        'requested_points',
        'quantity_available',
        'remaining_quantity',
        'condition',
        'images',
        'status',
        'views_count',
        'offers_count',
        'expires_at',
    ];

    protected $casts = [
        'is_service' => 'boolean',
        'images' => 'array',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
    
    public function acceptedOffer()
    {
        return $this->hasOne(Offer::class)->where('status', 'accepted');
    }
    
    public function pendingOffers()
    {
        return $this->hasMany(Offer::class)->where('status', 'pending');
    }
    
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    
    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
    
    public function reports()
    {
        return $this->hasMany(Report::class);
    }
    
    public function transactions()
    {
        return $this->hasManyThrough(Transaction::class, Offer::class);
    }
    
    public function getFirstImageAttribute()
    {
        if ($this->images && count($this->images) > 0) {
            return $this->images[0];
        }
        return null;
    }
    
    public function getImagesUrlsAttribute()
    {
        if (!$this->images) return [];
        
        return array_map(function($image) {
            return asset('storage/items/' . $image);
        }, $this->images);
    }
    
    public function getIsAvailableAttribute()
    {
        return $this->status === 'available' && $this->remaining_quantity > 0;
    }
    
    public function getPointsValueInUSDAttribute()
    {
        return round($this->requested_points / 100, 2);
    }
        
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')
                     ->where('remaining_quantity', '>', 0);
    }
    
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
    
    public function scopeBySeller($query, $sellerId)
    {
        return $query->where('seller_id', $sellerId);
    }
    
    public function scopeByLocation($query, $location)
    {
        return $query->whereHas('seller', function($q) use ($location) {
            $q->where('location_area', $location);
        });
    }
    
    public function scopeByPointsRange($query, $min, $max)
    {
        return $query->whereBetween('requested_points', [$min, $max]);
    }
    
    public function scopeSearch($query, $searchTerm)
    {
        return $query->whereFullText(['name', 'description'], $searchTerm);
    }
        
    public function incrementViews()
    {
        $this->increment('views_count');
    }
    
    public function incrementOffersCount()
    {
        $this->increment('offers_count');
    }
    
    public function decrementRemainingQuantity()
    {
        $this->decrement('remaining_quantity');
        
        if ($this->remaining_quantity <= 0) {
            $this->update(['status' => 'bartered']);
        }
    }
    
    public function isOwner($userId)
    {
        return $this->seller_id === $userId;
    }
    
    public function canAcceptOffer()
    {
        return $this->status === 'available' && $this->remaining_quantity > 0;
    }

public function isFavoritedByUser()
{
    if (!auth()->check()) {
        return false;
    }
    return $this->favorites()->where('user_id', auth()->id())->exists();
}

}