<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'parent_id',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
    
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
    
    public function items()
    {
        return $this->hasMany(Item::class);
    }
    
    public function allItems()
    {
        return $this->hasMany(Item::class)->orWhereHas('category', function($q) {
            $q->whereIn('id', $this->children->pluck('id'));
        });
    }
    
    public function getFullNameAttribute()
    {
        if ($this->parent) {
            return $this->parent->name . ' > ' . $this->name;
        }
        return $this->name;
    }
    
    public function getItemCountAttribute()
    {
        return $this->items()->available()->count();
    }
        
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }
    
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
        
    public function hasChildren()
    {
        return $this->children()->exists();
    }
    
    public function getBreadcrumb()
    {
        $breadcrumb = [$this];
        
        $parent = $this->parent;
        while ($parent) {
            array_unshift($breadcrumb, $parent);
            $parent = $parent->parent;
        }
        
        return $breadcrumb;
    }
}