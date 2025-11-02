<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rider_profiles', function (Blueprint $table) {
            $table->id();

            // This creates the foreign key link to the users table.
            // 'cascadeOnDelete' means if a user is deleted, their rider profile is also deleted.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Rider-specific information
            $table->string('vehicle_type')->nullable(); // e.g., 'Motorcycle', 'Bicycle'
            $table->string('plate_number')->unique()->nullable();
            $table->string('license_number')->unique()->nullable();
            
            // Status for admin verification
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rider_profiles');
    }
};
