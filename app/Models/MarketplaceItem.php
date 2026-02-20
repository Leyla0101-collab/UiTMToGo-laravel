<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MarketplaceItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'condition',
        'stock_quantity',
        'location',
        'images',
        'tags',
        'status',
        'delivery_available',
        'meetup_only',
        'views_count',
        'favorites_count',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'images' => 'array',
        'tags' => 'array',
        'delivery_available' => 'boolean',
        'meetup_only' => 'boolean',
        'views_count' => 'integer',
        'favorites_count' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(MarketplaceCategory::class, 'category_id');
    }

    public function favorites()
    {
        return $this->hasMany(MarketplaceFavorite::class, 'item_id');
    }

    public function orders()
    {
        return $this->hasMany(MarketplaceOrder::class, 'item_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'active')->where('stock_quantity', '>', 0);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhereJsonContains('tags', $search);
        });
    }

    // Accessors
    public function getFirstImageAttribute()
    {
        if (!empty($this->images) && is_array($this->images)) {
            return $this->images[0] ?? null;
        }
        return null;
    }

    public function getPriceFormattedAttribute()
    {
        return 'RM ' . number_format($this->price, 2);
    }

    public function getIsAvailableAttribute()
    {
        return $this->status === 'active' && $this->stock_quantity > 0;
    }

    // Methods
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function isFavoritedBy($userId)
    {
        return $this->favorites()->where('user_id', $userId)->exists();
    }

    // Auto-generate slug
    public static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->title) . '-' . Str::random(6);
            }
        });
    }
}
