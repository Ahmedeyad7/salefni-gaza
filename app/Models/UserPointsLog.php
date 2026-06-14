<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPointsLog extends Model
{
    use HasFactory;
protected $table = 'user_points_log';
    protected $fillable = [
        'user_id',
        'transaction_id',
        'amount',
        'balance_before',
        'balance_after',
        'reason',
    ];

    protected $casts = [
        'amount' => 'integer',
        'balance_before' => 'integer',
        'balance_after' => 'integer',
        'created_at' => 'datetime',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
    
    public function getAmountFormattedAttribute()
    {
        $prefix = $this->amount > 0 ? '+' : '';
        return $prefix . $this->amount;
    }
    
    public function getIsCreditAttribute()
    {
        return $this->amount > 0;
    }
    
    public function getIsDebitAttribute()
    {
        return $this->amount < 0;
    }
        
    public function scopeCredits($query)
    {
        return $query->where('amount', '>', 0);
    }
    
    public function scopeDebits($query)
    {
        return $query->where('amount', '<', 0);
    }
    
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}