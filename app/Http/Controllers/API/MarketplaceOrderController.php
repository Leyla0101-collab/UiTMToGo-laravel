<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\MarketplaceOrderResource;
use App\Models\MarketplaceOrder;
use App\Models\MarketplaceItem;
use Illuminate\Http\Request;

class MarketplaceOrderController extends Controller
{
    /**
     * Create a new reservation/order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:marketplace_items,id',
            'meetup_location' => 'required|string|max:255',
            'meetup_time' => 'required|date|after:now',
            'buyer_notes' => 'nullable|string|max:500',
        ]);

        $item = MarketplaceItem::findOrFail($validated['item_id']);

        // Check if item is available
        if ($item->status !== 'active') {
            return json_custom_response([
                'status' => false,
                'message' => 'This item is no longer available',
            ], 400);
        }

        // Check if buyer is not the seller
        if ($item->user_id === auth()->id()) {
            return json_custom_response([
                'status' => false,
                'message' => 'You cannot reserve your own item',
            ], 400);
        }

        // Check for existing pending order on this item by this buyer
        $existingOrder = MarketplaceOrder::where('buyer_id', auth()->id())
            ->where('item_id', $item->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($existingOrder) {
            return json_custom_response([
                'status' => false,
                'message' => 'You already have a pending reservation for this item',
            ], 400);
        }

        $order = MarketplaceOrder::create([
            'buyer_id' => auth()->id(),
            'seller_id' => $item->user_id,
            'item_id' => $item->id,
            'quantity' => 1,
            'item_price' => $item->price,
            'total_amount' => $item->price,
            'delivery_method' => 'self_meetup',
            'meetup_location' => $validated['meetup_location'],
            'meetup_time' => $validated['meetup_time'],
            'payment_method' => 'cash',
            'payment_status' => 'pending',
            'status' => 'pending',
            'buyer_notes' => $validated['buyer_notes'] ?? null,
        ]);

        $order->load(['item', 'buyer', 'seller']);

        return json_custom_response([
            'status' => true,
            'message' => 'Reservation created successfully! Waiting for seller confirmation.',
            'data' => new MarketplaceOrderResource($order),
        ], 201);
    }

    /**
     * List orders for current user (as buyer or seller)
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $role = $request->get('role', 'all'); // 'buyer', 'seller', or 'all'

        $query = MarketplaceOrder::with(['item', 'buyer', 'seller'])
            ->latest();

        if ($role === 'buyer') {
            $query->where('buyer_id', $user->id);
        } elseif ($role === 'seller') {
            $query->where('seller_id', $user->id);
        } else {
            $query->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                    ->orWhere('seller_id', $user->id);
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate($request->get('per_page', 15));

        return json_custom_response([
            'status' => true,
            'data' => MarketplaceOrderResource::collection($orders),
            'pagination' => [
                'total' => $orders->total(),
                'per_page' => $orders->perPage(),
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
            ],
        ]);
    }

    /**
     * Get order details
     */
    public function show($id)
    {
        $order = MarketplaceOrder::with(['item', 'buyer', 'seller'])
            ->findOrFail($id);

        // Check if user is buyer or seller
        if ($order->buyer_id !== auth()->id() && $order->seller_id !== auth()->id()) {
            return json_custom_response([
                'status' => false,
                'message' => 'You are not authorized to view this order',
            ], 403);
        }

        return json_custom_response([
            'status' => true,
            'data' => new MarketplaceOrderResource($order),
        ]);
    }

    /**
     * Seller confirms the reservation
     */
    public function confirm($id)
    {
        $order = MarketplaceOrder::findOrFail($id);

        // Only seller can confirm
        if ($order->seller_id !== auth()->id()) {
            return json_custom_response([
                'status' => false,
                'message' => 'Only the seller can confirm this order',
            ], 403);
        }

        if ($order->status !== 'pending') {
            return json_custom_response([
                'status' => false,
                'message' => 'This order cannot be confirmed',
            ], 400);
        }

        $order->update(['status' => 'confirmed']);
        $order->load(['item', 'buyer', 'seller']);

        return json_custom_response([
            'status' => true,
            'message' => 'Order confirmed! Meetup details have been shared with the buyer.',
            'data' => new MarketplaceOrderResource($order),
        ]);
    }

    /**
     * Seller rejects the reservation
     */
    public function reject(Request $request, $id)
    {
        $order = MarketplaceOrder::findOrFail($id);

        // Only seller can reject
        if ($order->seller_id !== auth()->id()) {
            return json_custom_response([
                'status' => false,
                'message' => 'Only the seller can reject this order',
            ], 403);
        }

        if ($order->status !== 'pending') {
            return json_custom_response([
                'status' => false,
                'message' => 'This order cannot be rejected',
            ], 400);
        }

        $order->update([
            'status' => 'cancelled',
            'seller_notes' => $request->get('reason', 'Rejected by seller'),
        ]);

        return json_custom_response([
            'status' => true,
            'message' => 'Order has been rejected',
        ]);
    }

    /**
     * Mark order as completed (buyer or seller can do this)
     */
    public function complete($id)
    {
        $order = MarketplaceOrder::findOrFail($id);

        // Check if user is buyer or seller
        if ($order->buyer_id !== auth()->id() && $order->seller_id !== auth()->id()) {
            return json_custom_response([
                'status' => false,
                'message' => 'You are not authorized to complete this order',
            ], 403);
        }

        if ($order->status !== 'confirmed') {
            return json_custom_response([
                'status' => false,
                'message' => 'Only confirmed orders can be marked as completed',
            ], 400);
        }

        $order->update([
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $order->load(['item', 'buyer', 'seller']);

        return json_custom_response([
            'status' => true,
            'message' => 'Transaction completed successfully!',
            'data' => new MarketplaceOrderResource($order),
        ]);
    }

    /**
     * Cancel order (buyer can cancel pending orders)
     */
    public function cancel($id)
    {
        $order = MarketplaceOrder::findOrFail($id);

        // Only buyer can cancel, and only if pending
        if ($order->buyer_id !== auth()->id()) {
            return json_custom_response([
                'status' => false,
                'message' => 'Only the buyer can cancel this order',
            ], 403);
        }

        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return json_custom_response([
                'status' => false,
                'message' => 'This order cannot be cancelled',
            ], 400);
        }

        $order->update(['status' => 'cancelled']);

        return json_custom_response([
            'status' => true,
            'message' => 'Order has been cancelled',
        ]);
    }
}
