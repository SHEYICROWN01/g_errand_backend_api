<?php

namespace App\Http\Controllers\Api\v1\Rider;

use App\Http\Controllers\Controller;
use App\Models\RiderStatus; // Import the new model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiderController extends Controller
{
    public function setStatus(Request $request)
    {
        $rider = Auth::user();
        $isOnline = $request->input('is_online');
        
        // Check if the rider has a profile before trying to update it.
        if ($rider->riderProfile) {
            // 1. Update the 'is_online' column on the rider_profiles table
            $rider->riderProfile->is_online = $isOnline;
            $rider->riderProfile->save();

            // 2. Create a new entry in the rider_statuses table to log the change
            RiderStatus::create([
                'rider_id' => $rider->id,
                'is_online' => $isOnline,
            ]);
        }

        return response()->json([
            'message' => 'Status updated successfully.',
            'is_online' => $isOnline,
        ]);
    }

    public function getStatus()
    {
        $rider = Auth::user();
        $isOnline = $rider->riderProfile ? $rider->riderProfile->is_online : false;

        return response()->json([
            'is_online' => $isOnline,
        ]);
    }
}