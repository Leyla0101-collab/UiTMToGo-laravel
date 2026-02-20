<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketplaceItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $userId = auth()->id();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => (float) $this->price,
            'price_formatted' => $this->price_formatted,
            'condition' => $this->condition,
            'stock_quantity' => $this->stock_quantity,
            'location' => $this->location,
            'images' => $this->images ? array_map(function ($image) {
                return asset('storage/' . $image);
            }, $this->images) : [],
            'first_image' => $this->first_image ? asset('storage/' . $this->first_image) : null,
            'tags' => $this->tags ?? [],
            'status' => $this->status,
            'delivery_available' => (bool) $this->delivery_available,
            'meetup_only' => (bool) $this->meetup_only,
            'is_available' => $this->is_available,
            'views_count' => $this->views_count,
            'favorites_count' => $this->favorites_count,
            'is_favorite' => $userId ? $this->isFavoritedBy($userId) : false,

            // Relationships
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'icon' => $this->category->icon,
                ];
            }),

            'seller' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name ?? $this->user->username,
                    'profile_image' => $this->user->profile_image ?? null,
                ];
            }),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
