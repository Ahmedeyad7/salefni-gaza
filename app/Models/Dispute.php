<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'reported_by',
        'reason',
        'description',
        'evidence_images',
        'status',
        'resolution',
        'resolution_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'evidence_images' => 'array',
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
    
    public function reportedBy()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
    
    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
    
    public function getReasonTextAttribute()
    {
        $reasons = [
            'item_not_received' => 'لم أستلم السلعة',
            'item_not_as_described' => 'السلعة غير مطابقة للوصف',
            'wrong_item' => 'سلعة خاطئة',
            'fraud' => 'احتيال',
            'other' => 'سبب آخر',
        ];
        
        return $reasons[$this->reason] ?? $this->reason;
    }
    
    public function getResolutionTextAttribute()
    {
        $resolutions = [
            'refund_points' => 'استرجاع النقاط',
            'compromise' => 'حل وسط',
            'ban_user' => 'حظر المستخدم',
            'dismiss' => 'رفض الشكوى',
            'partial_refund' => 'استرجاع جزئي',
        ];
        
        return $resolutions[$this->resolution] ?? $this->resolution;
    }
        
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }
    
    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }
    
    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }
        
    public function resolve($resolution, $notes, $resolvedBy)
    {
        $this->update([
            'status' => 'resolved',
            'resolution' => $resolution,
            'resolution_notes' => $notes,
            'resolved_by' => $resolvedBy,
            'resolved_at' => now(),
        ]);
        
        return $this;
    }
    
    public function escalateToReview()
    {
        $this->update(['status' => 'under_review']);
        
        return $this;
    }
}