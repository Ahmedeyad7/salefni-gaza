<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'location_area',
        'neighborhood',
        'points_balance',
        'rating_avg',
        'total_ratings',
        'successful_barters',
        'failed_barters',
        'is_active',
        'is_banned',
        'is_admin',        
        'ban_reason',
        'last_seen_at',
        'last_admin_login',
        'avatar'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_banned' => 'boolean',
        'is_admin' => 'boolean',
        'last_seen_at' => 'datetime',
        'last_admin_login' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getAvatarUrlAttribute()
{
    if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
        return Storage::url($this->avatar);
    }
    
    return 'https://ui-avatars.com/api/?background=4F46E5&color=fff&name=' . urlencode($this->name);
}

public function getAvatarInitialAttribute()
{
    return substr($this->name, 0, 1);
}
    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }
    
    public function isRegularUser(): bool
    {
        return !$this->is_admin;
    }
    
    public function getRoleNameAttribute(): string
    {
        return $this->is_admin ? 'مدير' : 'مستخدم';
    }
    
    public function getRoleBadgeAttribute(): string
    {
        if ($this->is_admin) {
            return '<span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">👑 مدير</span>';
        }
        return '<span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">👤 مستخدم</span>';
    }

    
    public function items()
    {
        return $this->hasMany(Item::class, 'seller_id');
    }
    
    public function offersMade()
    {
        return $this->hasMany(Offer::class, 'offered_by');
    }
    
    public function offersReceived()
    {
        return $this->hasManyThrough(Offer::class, Item::class, 'seller_id', 'item_id');
    }
    
    public function transactionsFrom()
    {
        return $this->hasMany(Transaction::class, 'from_user_id');
    }
    
    public function transactionsTo()
    {
        return $this->hasMany(Transaction::class, 'to_user_id');
    }
    
    public function allTransactions()
    {
        return Transaction::where('from_user_id', $this->id)
            ->orWhere('to_user_id', $this->id);
    }
    
    public function ratingsGiven()
    {
        return $this->hasMany(Rating::class, 'rater_id');
    }
    
    public function ratingsReceived()
    {
        return $this->hasMany(Rating::class, 'rated_id');
    }
    
    public function disputesReported()
    {
        return $this->hasMany(Dispute::class, 'reported_by');
    }
    
    public function disputesResolved()
    {
        return $this->hasMany(Dispute::class, 'resolved_by');
    }
    
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    
    public function favorites()
    {
        return $this->belongsToMany(Item::class, 'favorites')->withTimestamps();
    }
    
    public function verification()
    {
        return $this->hasOne(UserVerification::class);
    }
    
    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
    
    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
    
    public function pointsLog()
    {
        return $this->hasMany(UserPointsLog::class);
    }
    
    public function reports()
    {
        return $this->hasMany(Report::class, 'reported_by');
    }
    
    public function reportsReviewed()
    {
        return $this->hasMany(Report::class, 'reviewed_by');
    }

    // ========== الدوال الإضافية ==========
    
    public function addPoints($points, $reason, $transactionId = null)
    {
        $oldBalance = $this->points_balance;
        $this->points_balance += $points;
        $this->save();
        
        UserPointsLog::create([
            'user_id' => $this->id,
            'transaction_id' => $transactionId,
            'amount' => $points,
            'balance_before' => $oldBalance,
            'balance_after' => $this->points_balance,
            'reason' => $reason,
        ]);
        
        return $this;
    }
    
    public function deductPoints($points, $reason, $transactionId = null)
    {
        if ($this->points_balance < $points) {
            throw new \Exception('رصيد النقاط غير كافٍ');
        }
        
        return $this->addPoints(-$points, $reason, $transactionId);
    }
    
    public function updateRating()
    {
        $avg = $this->ratingsReceived()->avg('rating') ?? 0;
        $this->rating_avg = round($avg, 2);
        $this->total_ratings = $this->ratingsReceived()->count();
        $this->save();
        
        return $this;
    }
    
    public function canBarter()
    {
        return $this->is_active && !$this->is_banned;
    }
    
    public function markAsActive()
    {
        $this->last_seen_at = now();
        $this->save();
    }
}