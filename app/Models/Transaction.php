<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id',
        'from_user_id',
        'to_user_id',
        'points_amount',
        'transaction_type',
        'status',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'points_amount' => 'integer',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========== العلاقات ==========
    
    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
    
    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }
    
    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
    
    public function dispute()
    {
        return $this->hasOne(Dispute::class);
    }
    
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
    
    public function pointsLog()
    {
        return $this->hasMany(UserPointsLog::class);
    }
    
    public function getStatusTextAttribute()
    {
        $statuses = [
            'pending' => 'قيد التنفيذ',
            'completed' => 'مكتملة ✅',
            'failed' => 'فشلت ❌',
            'disputed' => 'يوجد نزاع ⚠️',
            'refunded' => 'تم الاسترجاع',
        ];
        
        return $statuses[$this->status] ?? $this->status;
    }
    
    public function getTypeTextAttribute()
    {
        $types = [
            'points_transfer' => 'تحويل نقاط',
            'barter_exchange' => 'مقايضة سلع',
            'admin_adjustment' => 'تعديل إداري',
        ];
        
        return $types[$this->transaction_type] ?? $this->transaction_type;
    }
        
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    public function scopeForUser($query, $userId)
    {
        return $query->where('from_user_id', $userId)
                     ->orWhere('to_user_id', $userId);
    }
        
    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        
        return $this;
    }
    
    public function markAsDisputed()
    {
        $this->update(['status' => 'disputed']);
        
        return $this;
    }
    
    public function refund()
    {
        $this->update(['status' => 'refunded']);
        
        return $this;
    }
    
    public function hasRatingFromUser($userId)
    {
        return $this->ratings()->where('rater_id', $userId)->exists();
    }
}