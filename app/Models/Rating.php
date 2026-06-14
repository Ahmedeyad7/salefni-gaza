<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;
    protected $fillable = [
        'transaction_id',
        'rater_id',
        'rated_id',
        'rating',
        'comment',
        'communication_score',
        'delivery_score',
    ];

    protected $casts = [
        'rating' => 'integer',
        'communication_score' => 'integer',
        'delivery_score' => 'integer',
        'created_at' => 'datetime',
    ];
    
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
    
    public function rater()
    {
        return $this->belongsTo(User::class, 'rater_id');
    }
    
    public function rated()
    {
        return $this->belongsTo(User::class, 'rated_id');
    }
    
    public function getAverageScoreAttribute()
    {
        $scores = [$this->rating];
        
        if ($this->communication_score) {
            $scores[] = $this->communication_score;
        }
        
        if ($this->delivery_score) {
            $scores[] = $this->delivery_score;
        }
        
        return round(array_sum($scores) / count($scores), 1);
    }
        
    public function scopeHighRated($query)
    {
        return $query->where('rating', '>=', 4);
    }
    
    public function scopeLowRated($query)
    {
        return $query->where('rating', '<=', 2);
    }
        
    protected static function booted()
    {
        static::created(function ($rating) {
            // تحديث متوسط تقييم المستخدم
            $rating->rated->updateRating();
        });
        
        static::updated(function ($rating) {
            $rating->rated->updateRating();
        });
    }
}