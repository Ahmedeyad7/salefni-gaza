<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'offered_by',
        'offered_items_details',
        'offered_points',
        'status',
        'parent_offer_id',
        'counter_offer_details',
        'viewed_by_seller',
        'responded_at',
        'expires_at',
    ];

    protected $casts = [
        'offered_points' => 'integer',
        'viewed_by_seller' => 'boolean',
        'responded_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    
    public function offeredByUser()
    {
        return $this->belongsTo(User::class, 'offered_by');
    }
    
    public function parentOffer()
    {
        return $this->belongsTo(Offer::class, 'parent_offer_id');
    }
    
    public function counterOffers()
    {
        return $this->hasMany(Offer::class, 'parent_offer_id');
    }
    
    public function offerItems()
    {
        return $this->hasMany(OfferItem::class);
    }
    
    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }
    
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
    
    public function getIsCounterOfferAttribute()
    {
        return !is_null($this->parent_offer_id);
    }
    
    public function getStatusTextAttribute()
    {
        $statuses = [
            'pending' => 'قيد الانتظار',
            'accepted' => 'مقبول ✅',
            'rejected' => 'مرفوض ❌',
            'countered' => 'تم الرد بعرض مضاد',
            'expired' => 'منتهي الصلاحية',
        ];
        
        return $statuses[$this->status] ?? $this->status;
    }
    
    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'yellow',
            'accepted' => 'green',
            'rejected' => 'red',
            'countered' => 'blue',
            'expired' => 'gray',
        ];
        
        return $colors[$this->status] ?? 'gray';
    }
        
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }
    
    public function scopeForSeller($query, $sellerId)
    {
        return $query->whereHas('item', function($q) use ($sellerId) {
            $q->where('seller_id', $sellerId);
        });
    }
    
    public function scopeForBuyer($query, $buyerId)
    {
        return $query->where('offered_by', $buyerId);
    }
    
    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
        });
    }
    
    
    public function accept()
    {
        Offer::where('item_id', $this->item_id)
            ->where('id', '!=', $this->id)
            ->where('status', 'pending')
            ->update(['status' => 'rejected']);
        
        $this->update([
            'status' => 'accepted',
            'responded_at' => now(),
        ]);
        
        $this->item->update(['status' => 'bartered']);
        
        return $this;
    }
    
    public function reject()
    {
        $this->update([
            'status' => 'rejected',
            'responded_at' => now(),
        ]);
        
        return $this;
    }
    
    public function counter($counterDetails)
    {
        $counterOffer = Offer::create([
            'item_id' => $this->item_id,
            'offered_by' => $this->item->seller_id,
            'offered_items_details' => $counterDetails,
            'parent_offer_id' => $this->id,
            'status' => 'countered',
        ]);
        
        $this->update(['status' => 'countered']);
        
        return $counterOffer;
    }
    
    public function markAsViewed()
    {
        if (!$this->viewed_by_seller) {
            $this->update(['viewed_by_seller' => true]);
        }
    }
    
    public function isExpired()
    {
        if ($this->expires_at) {
            return $this->expires_at->isPast();
        }
        return false;
    }
}