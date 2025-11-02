<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Order\StoreOrderRequest;
use App\Models\Order;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Get the order history for the authenticated user with pagination.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // This method gets the authenticated user's orders using their token.
        // It returns 15 orders at a time, ordered by most recent first.
        $orders = Auth::user()->orders()->latest()->paginate(15);

        return response()->json([
            'message' => 'Order history retrieved successfully.',
            'data' => $orders,
        ]);
    }

    /**
     * Store a newly created order in storage.
     *
     * @param  \App\Http\Requests\Api\v1\Order\StoreOrderRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreOrderRequest $request)
    {
        $validatedData = $request->validated();

        $imageUrl = null;
        if ($request->hasFile('package_image')) {
            $path = $request->file('package_image')->store('packages', 'public');
            $imageUrl = url('storage/' . $path);
        }

        $trackingId = 'GE-' . now()->format('ymd') . '-' . strtoupper(Str::random(6));

        $order = Auth::user()->orders()->create([
            'tracking_id' => $trackingId,
            'pickup_address' => $validatedData['pickup_address'],
            'delivery_address' => $validatedData['delivery_address'],
            'item_description' => $validatedData['item_description'],
            'quantity' => $validatedData['quantity'],
            'recipient_name' => $validatedData['recipient_name'],
            'recipient_phone' => $validatedData['recipient_phone'],
            'payment_by' => $validatedData['payment_by'],
            'payment_method' => $validatedData['payment_method'],
            'total_amount' => $validatedData['total_amount'],
            'package_image_url' => $imageUrl,
            'status' => 'pending',
        ]);

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewOrderNotification($order));
        }

        return response()->json([
            'message' => 'Order created successfully. Searching for a rider.',
            'order' => $order,
        ], 201);
    }

    /**
     * Get all pending orders, excluding those the current rider has declined.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPendingOrders()
    {
        // Get the ID of the authenticated rider.
        $riderId = Auth::id();
        
        // Fetch all orders with a 'pending' status.
        // Then, filter out any orders that the current rider has declined.
        $orders = Order::where('status', 'pending')
                       ->whereDoesntHave('declinedRiders', function ($query) use ($riderId) {
                           $query->where('rider_id', $riderId);
                       })
                       ->latest()
                       ->paginate(15);

        return response()->json([
            'message' => 'Pending orders retrieved successfully.',
            'data' => $orders,
        ]);
    }

    /**
     * Accept a pending order.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\JsonResponse
     */
    public function accept(Order $order, Request $request)
    {
        // Check if the order is still pending.
        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'This order has already been accepted or declined.',
            ], 409); // 409 Conflict
        }
        
        $riderId = Auth::id();

        // Use milliseconds from the client to handle near-simultaneous requests.
        $timestamp = $request->input('timestamp');
        
        if ($order->update([
            'status' => 'accepted', 
            'rider_id' => $riderId, 
            'assigned_at' => now(), // <-- FIX: Add the assigned_at timestamp here
            'accepted_at' => now(), 
            'accepted_timestamp' => $timestamp
        ])) {
            return response()->json([
                'message' => 'Order accepted successfully.',
                'order' => $order,
            ]);
        }

        return response()->json([
            'message' => 'Failed to accept order.',
        ], 500);
    }

    /**
     * Decline a pending order.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\JsonResponse
     */
    public function decline(Order $order)
    {
        // The authenticated rider is declining the order.
        $riderId = Auth::id();
        
        // This attaches the rider to the order in the pivot table,
        // effectively marking it as 'declined' for this specific rider.
        $order->declinedRiders()->attach($riderId);

        return response()->json([
            'message' => 'Order declined successfully. It will no longer appear in your list.',
        ], 200);
    }


    /**
     * Get all orders accepted by the authenticated rider.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAcceptedOrders()
    {
        $riderId = Auth::id();

        $orders = Order::where('rider_id', $riderId)
                       ->where('status', '!=', 'pending')
                       ->where('status', '!=', 'declined')
                       ->latest()
                       ->paginate(15);

        return response()->json([
            'message' => 'Accepted orders retrieved successfully.',
            'data' => $orders,
        ]);
    }

    public function updateStatus(Order $order, Request $request)
    {
        $riderId = Auth::id();

        // FIX: Update the validation rules to include more status options
        $request->validate([
            'status' => ['required', 'in:accepted,picked_up,in_transit,near_delivery,completed,cancelled'],
        ]);

        if ($order->rider_id != $riderId) {
            return response()->json([
                'message' => 'You are not authorized to update this order.',
            ], 403);
        }

        $order->status = $request->input('status');
        
        if ($order->status === 'completed') {
            $order->completed_at = now();
        } elseif ($order->status === 'cancelled') {
            $order->cancelled_at = now();
        }
        
        if ($order->save()) {
            return response()->json([
                'message' => 'Order status updated to ' . $order->status . '.',
                'order' => $order,
            ]);
        }

        return response()->json([
            'message' => 'Failed to update order status.',
        ], 500);
    }

}
