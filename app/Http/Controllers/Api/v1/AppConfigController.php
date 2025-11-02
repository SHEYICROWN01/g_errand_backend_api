<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AppConfigController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // Fetch all settings from the database and key them by their 'key'
        $settings = Setting::all()->pluck('value', 'key');

        // Structure the response in a clean, organized way for the mobile app
        return response()->json([
            'fare_config' => [
                'minimum_fare' => (float) $settings->get('minimum_fare', 400),
                'booking_fee' => (float) $settings->get('booking_fee', 100),
                'base_fare' => (float) $settings->get('base_fare', 200),
                'price_per_km' => (float) $settings->get('price_per_km', 150),
                'price_per_minute' => (float) $settings->get('price_per_minute', 15),
                'bicycle_multiplier' => (float) $settings->get('bicycle_multiplier', 0.8),
                'surge_morning_rush' => (float) $settings->get('surge_morning_rush', 1.75),
                'surge_evening_rush' => (float) $settings->get('surge_evening_rush', 1.5),
                'surge_late_night' => (float) $settings->get('surge_late_night', 1.25),
            ],
            'payment_config' => [
                'paystack_enabled' => (bool) $settings->get('paystack_enabled', true),
                // Only ever expose the public key to the client-side app
                'paystack_public_key' => $settings->get('paystack_public_key'),
            ],
        ]);
    }
}
