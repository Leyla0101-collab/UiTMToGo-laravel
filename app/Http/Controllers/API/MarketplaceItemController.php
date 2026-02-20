<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\MarketplaceItemResource;
use App\Models\MarketplaceItem;
use App\Models\MarketplaceFavorite;
use Illuminate\Http\Request;

class MarketplaceItemController extends Controller
{
    /**
     * Display a listing of marketplace items with filters.
     */
    public function index(Request $request)
    {
        $query = MarketplaceItem::with(['category', 'user'])
            ->active()
            ->latest();

        // Filter by category
        if ($request->has('category_id')) {
            $query->byCategory($request->category_id);
        }

        // Search filter
        if ($request->has('search') && !empty($request->search)) {
            $query->search($request->search);
        }

        // Filter by condition
        if ($request->has('condition')) {
            $query->where('condition', $request->condition);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by delivery availability
        if ($request->has('delivery_available')) {
            $query->where('delivery_available', $request->delivery_available);
        }

        // Pagination
        $perPage = $request->get('per_page', 12);
        $items = $query->paginate($perPage);

        return json_custom_response([
            'status' => true,
            'data' => MarketplaceItemResource::collection($items),
            'pagination' => [
                'total' => $items->total(),
                'per_page' => $items->perPage(),
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
            ],
        ]);
    }

    /**
     * Display the specified item.
     */
    public function show($id)
    {
        $item = MarketplaceItem::with(['category', 'user'])
            ->findOrFail($id);

        // Increment views
        $item->incrementViews();

        return json_custom_response([
            'status' => true,
            'data' => new MarketplaceItemResource($item),
        ]);
    }

    /**
     * Store a newly created item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:marketplace_categories,id',
            'description' => 'required|string|min:10',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|in:new,like_new,used,poor',
            'stock_quantity' => 'nullable|integer|min:1',
            'location' => 'nullable|string|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'delivery_available' => 'nullable|boolean',
            'meetup_only' => 'nullable|boolean',
        ]);

        // Generate unique slug
        $baseSlug = \Illuminate\Support\Str::slug($validated['title']);
        $slug = $baseSlug . '-' . \Illuminate\Support\Str::random(6);

        $validated['slug'] = $slug;
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'active';
        $validated['delivery_available'] = $request->boolean('delivery_available', false);
        $validated['meetup_only'] = $request->boolean('meetup_only', true);
        $validated['stock_quantity'] = $validated['stock_quantity'] ?? 1;

        // Handle image uploads
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('marketplace', 'public');
                $images[] = $path;
            }
            $validated['images'] = $images;
        }

        $item = MarketplaceItem::create($validated);
        $item->load(['category', 'user']);

        return json_custom_response([
            'status' => true,
            'message' => 'Item listed successfully!',
            'data' => new MarketplaceItemResource($item),
        ], 201);
    }

    /**
     * Update the specified item (owner only).
     */
    public function update(Request $request, $id)
    {
        $item = MarketplaceItem::findOrFail($id);

        // Check if user owns this item
        if ($item->user_id !== auth()->id()) {
            return json_custom_response([
                'status' => false,
                'message' => 'You are not authorized to update this item',
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:marketplace_categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|in:new,like_new,used,poor',
            'stock_quantity' => 'nullable|integer|min:0',
            'location' => 'nullable|string|max:255',
            'delivery_available' => 'nullable|boolean',
            'meetup_only' => 'nullable|boolean',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle new images if uploaded
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('marketplace', 'public');
                $images[] = $path;
            }
            $validated['images'] = $images;
        }

        $item->update($validated);
        $item->load(['category', 'user']);

        return json_custom_response([
            'status' => true,
            'message' => 'Item updated successfully!',
            'data' => new MarketplaceItemResource($item),
        ]);
    }

    /**
     * Mark item as sold
     */
    public function markAsSold($id)
    {
        $item = MarketplaceItem::findOrFail($id);

        // Check if user owns this item
        if ($item->user_id !== auth()->id()) {
            return json_custom_response([
                'status' => false,
                'message' => 'You are not authorized to update this item',
            ], 403);
        }

        $item->update(['status' => 'sold']);

        return json_custom_response([
            'status' => true,
            'message' => 'Item marked as sold!',
            'data' => new MarketplaceItemResource($item),
        ]);
    }

    /**
     * Get current user's items
     */
    public function myItems(Request $request)
    {
        $user = auth()->user();

        $query = MarketplaceItem::with(['category'])
            ->where('user_id', $user->id)
            ->latest();

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $perPage = $request->get('per_page', 12);
        $items = $query->paginate($perPage);

        return json_custom_response([
            'status' => true,
            'data' => MarketplaceItemResource::collection($items),
            'stats' => [
                'total_items' => MarketplaceItem::where('user_id', $user->id)->count(),
                'active_items' => MarketplaceItem::where('user_id', $user->id)->where('status', 'active')->count(),
                'sold_items' => MarketplaceItem::where('user_id', $user->id)->where('status', 'sold')->count(),
            ],
            'pagination' => [
                'total' => $items->total(),
                'per_page' => $items->perPage(),
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
            ],
        ]);
    }

    /**
     * Remove the specified item (Phase 2).
     */
    public function destroy($id)
    {
        // Will be implemented in Phase 2
        return json_custom_response([
            'status' => false,
            'message' => 'Feature coming soon in Phase 2',
        ], 501);
    }

    /**
     * Toggle favorite status for an item
     */
    public function toggleFavorite($id)
    {
        $item = MarketplaceItem::findOrFail($id);
        $user = auth()->user();

        $favorite = MarketplaceFavorite::where('user_id', $user->id)
            ->where('item_id', $id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $item->decrement('favorites_count');
            $status = false;
            $message = 'Removed from favorites';
        } else {
            MarketplaceFavorite::create([
                'user_id' => $user->id,
                'item_id' => $id,
            ]);
            $item->increment('favorites_count');
            $status = true;
            $message = 'Added to favorites';
        }

        return json_custom_response([
            'status' => true,
            'is_favorite' => $status,
            'message' => $message,
            'favorites_count' => $item->favorites_count,
        ]);
    }

    /**
     * Get user's favorite items
     */
    public function myFavorites(Request $request)
    {
        $user = auth()->user();

        $items = MarketplaceItem::whereHas('favorites', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with(['category', 'user'])
            ->latest()
            ->paginate($request->get('per_page', 12));

        return json_custom_response([
            'status' => true,
            'data' => MarketplaceItemResource::collection($items),
            'pagination' => [
                'total' => $items->total(),
                'per_page' => $items->perPage(),
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
            ],
        ]);
    }
}
