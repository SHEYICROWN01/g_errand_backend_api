<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define all the settings based on the Flutter code
        $settings = [
            // Base Rates
            ['key' => 'minimum_fare', 'value' => '400.00'],
            ['key' => 'booking_fee', 'value' => '100.00'],
            ['key' => 'base_fare', 'value' => '200.00'],
            ['key' => 'price_per_km', 'value' => '150.0'],
            ['key' => 'price_per_minute', 'value' => '15.0'],

            // Vehicle Multipliers
            ['key' => 'bicycle_multiplier', 'value' => '0.8'],

            // Surge Pricing Multipliers
            ['key' => 'surge_morning_rush', 'value' => '1.75'],
            ['key' => 'surge_evening_rush', 'value' => '1.5'],
            ['key' => 'surge_late_night', 'value' => '1.25'],
        ];

        // Create each setting in the database
        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
