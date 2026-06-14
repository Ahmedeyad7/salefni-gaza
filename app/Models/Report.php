<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'reported_by',
        'reason',
        'description',
        'status',
        'reviewed_by',
        'reviewed_at',
        'action_taken',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    
    public function reportedBy()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
    
    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
    
    public function getReasonTextAttribute()
    {
        $reasons = [
            'duplicate' => 'منشور مكرر',
            'prohibited_item' => 'سلعة ممنوعة',
            'fake_item' => 'سلعة مزيفة',
            'misleading' => 'وصف مضلل',
            'other' => 'سبب آخر',
        ];
        
        return $reasons[$this->reason] ?? $this->reason;
    }
    
    public function getStatusTextAttribute()
    {
        $statuses = [
            'pending' => 'قيد المراجعة',
            'reviewed' => 'تمت المراجعة',
            'dismissed' => 'تم الرفض',
            'action_taken' => 'تم اتخاذ إجراء',
        ];
        
        return $statuses[$this->status] ?? $this->status;
    }
        
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    public function scopeReviewed($query)
    {
        return $query->whereIn('status', ['reviewed', 'action_taken']);
    }
        
    public function review($status, $actionTaken, $reviewedBy)
    {
        $this->update([
            'status' => $status,
            'action_taken' => $actionTaken,
            'reviewed_by' => $reviewedBy,
            'reviewed_at' => now(),
        ]);
        
        if ($status === 'action_taken') {
            $this->item->update(['status' => 'removed']);
        }
        
        return $this;
    }
}