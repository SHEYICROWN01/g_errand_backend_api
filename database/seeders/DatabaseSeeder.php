<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\RiderProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run all our seeders in the correct order
        $this->call([
            RolesAndPermissionsSeeder::class,
            SettingsSeeder::class,
            RequiredDocumentSeeder::class,
            // We no longer need the RequiredDocumentSeeder, so it's removed from here.
        ]);

        // 1. Create the main Admin User
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@g-errand.com',
            'phone' => '08000000000',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $admin->assignRole('Admin');

        // 2. Create Customers
        User::factory()->count(30)->create(['role' => 'customer']);

        // 3. Create Riders
        // This is the fix: We no longer create fake documents, just the rider and their profile.
        User::factory()
            ->count(10)
            ->has(RiderProfile::factory(), 'riderProfile')
            ->create(['role' => 'rider']);

        // 4. Create Orders
        Order::factory()->count(100)->create();
    }
}
