<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MarketplaceCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
        'status',
        'display_order',
    ];

    protected $casts = [
        'status' => 'integer',
        'display_order' => 'integer',
    ];

    // Relationships
    public function items()
    {
        return $this->hasMany(MarketplaceItem::class, 'category_id');
    }

    public function activeItems()
    {
        return $this->hasMany(MarketplaceItem::class, 'category_id')->where('status', 'active');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc')->orderBy('name', 'asc');
    }

    // Accessors
    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }

    public function getActiveItemsCountAttribute()
    {
        return $this->activeItems()->count();
    }

    // Auto-generate slug
    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name') && empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
