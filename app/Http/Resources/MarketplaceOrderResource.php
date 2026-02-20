<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketplaceOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'buyer_id' => $this->buyer_id,
            'seller_id' => $this->seller_id,
            'item_id' => $this->item_id,
            'quantity' => $this->quantity,
            'item_price' => $this->item_price,
            'total_amount' => $this->total_amount,
            'total_amount_formatted' => 'RM ' . number_format($this->total_amount, 2),
            'delivery_method' => $this->delivery_method,
            'meetup_location' => $this->meetup_location,
            'meetup_time' => $this->meetup_time?->format('Y-m-d H:i:s'),
            'meetup_time_formatted' => $this->meetup_time?->format('d M Y, h:i A'),
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'status' => $this->status,
            'status_label' => $this->getStatusLabel(),
            'buyer_notes' => $this->buyer_notes,
            'seller_notes' => $this->seller_notes,
            'item' => $this->whenLoaded('item', function () {
                return [
                    'id' => $this->item->id,
                    'title' => $this->item->title,
                    'price' => $this->item->price,
                    'price_formatted' => 'RM ' . number_format($this->item->price, 2),
                    'condition' => $this->item->condition,
                    'first_image' => $this->item->first_image ? asset('storage/' . $this->item->first_image) : null,
                    'status' => $this->item->status,
                ];
            }),
            'buyer' => $this->whenLoaded('buyer', function () {
                return [
                    'id' => $this->buyer->id,
                    'name' => $this->buyer->name,
                    'profile_image' => $this->buyer->profile_image,
                    'contact_number' => $this->buyer->contact_number,
                ];
            }),
            'seller' => $this->whenLoaded('seller', function () {
                return [
                    'id' => $this->seller->id,
                    'name' => $this->seller->name,
                    'profile_image' => $this->seller->profile_image,
                    'contact_number' => $this->seller->contact_number,
                ];
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    private function getStatusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Waiting for Confirmation',
            'confirmed' => 'Confirmed',
            'in_delivery' => 'In Delivery',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }
}
