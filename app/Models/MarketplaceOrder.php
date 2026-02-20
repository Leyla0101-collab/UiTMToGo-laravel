<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketplaceOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'buyer_id',
        'seller_id',
        'item_id',
        'quantity',
        'item_price',
        'total_amount',
        'delivery_method',
        'delivery_order_id',
        'meetup_location',
        'meetup_time',
        'payment_method',
        'payment_status',
        'status',
        'buyer_notes',
        'seller_notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'item_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'meetup_time' => 'datetime',
    ];

    // Relationships
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function item()
    {
        return $this->belongsTo(MarketplaceItem::class, 'item_id');
    }

    public function deliveryOrder()
    {
        return $this->belongsTo(Order::class, 'delivery_order_id');
    }

    // Scopes
    public function scopeForBuyer($query, $userId)
    {
        return $query->where('buyer_id', $userId);
    }

    public function scopeForSeller($query, $userId)
    {
        return $query->where('seller_id', $userId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Methods
    public function hasDelivery()
    {
        return $this->delivery_method === 'delivery_service' && !empty($this->delivery_order_id);
    }

    public function isUsingDeliveryService()
    {
        return $this->delivery_method === 'delivery_service';
    }
}
