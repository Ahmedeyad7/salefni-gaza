<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'body',
        'data',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function getTypeTextAttribute()
    {
        $types = [
            'offer_received' => 'عرض واصل',
            'offer_accepted' => 'تم قبول عرضك',
            'offer_rejected' => 'تم رفض عرضك',
            'transaction_completed' => 'اكتملت المعاملة',
            'dispute_resolved' => 'تم حل النزاع',
            'system' => 'إشعار النظام',
        ];
        
        return $types[$this->type] ?? $this->type;
    }
    
    public function getIsNewAttribute()
    {
        return !$this->is_read;
    }
        
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
    
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }
    
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
        
    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
        
        return $this;
    }
    
    public function markAsUnread()
    {
        if ($this->is_read) {
            $this->update([
                'is_read' => false,
                'read_at' => null,
            ]);
        }
        
        return $this;
    }
}