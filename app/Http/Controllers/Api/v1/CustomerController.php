<?php

namespace App\Http\Controllers\Api\v1; // <-- FIX: Changed namespace

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\User;

class CustomerController extends Controller
{
    /**
     * Get profile statistics for the authenticated customer.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProfileStats()
    {
        $user = Auth::user();

        $totalOrders = $user->orders()->count();

        // Assuming you have a 'ratings' relationship
        $averageRating = 0;

        $createdAt = new \DateTime($user->created_at);
        $now = new \DateTime();
        $monthsWithUs = $createdAt->diff($now)->m + ($createdAt->diff($now)->y * 12);
        if ($monthsWithUs === 0 && $createdAt->diff($now)->d > 0) {
            $monthsWithUs = 1;
        }

        return response()->json([
            'message' => 'Profile stats retrieved successfully.',
            'data' => [
                'total_orders' => $totalOrders,
                'average_rating' => $averageRating,
                'months_with_us' => $monthsWithUs,
            ],
        ]);
    }

    /**
     * Get the order history for the authenticated customer.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $orders = Auth::user()->orders()->latest()->paginate(15);

        return response()->json([
            'message' => 'Order history retrieved successfully.',
            'data' => $orders,
        ]);
    }
}