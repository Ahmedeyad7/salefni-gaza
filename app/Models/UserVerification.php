<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'id_card_number',
        'id_card_image_front',
        'id_card_image_back',
        'verification_status',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
    
    public function getStatusTextAttribute()
    {
        $statuses = [
            'pending' => 'بانتظار المراجعة',
            'verified' => 'موثق ✅',
            'rejected' => 'مرفوض ❌',
        ];
        
        return $statuses[$this->verification_status] ?? $this->verification_status;
    }
    
    public function getIsVerifiedAttribute()
    {
        return $this->verification_status === 'verified';
    }
        
    public function scopePending($query)
    {
        return $query->where('verification_status', 'pending');
    }
    
    public function scopeVerified($query)
    {
        return $query->where('verification_status', 'verified');
    }
        
    public function verify($verifiedBy)
    {
        $this->update([
            'verification_status' => 'verified',
            'verified_by' => $verifiedBy,
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);
        
        return $this;
    }
    
    public function reject($reason, $rejectedBy)
    {
        $this->update([
            'verification_status' => 'rejected',
            'verified_by' => $rejectedBy,
            'verified_at' => now(),
            'rejection_reason' => $reason,
        ]);
        
        return $this;
    }
}