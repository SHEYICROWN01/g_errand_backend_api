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
        Schema::table('rider_profiles', function (Blueprint $table) {
            // This is the fix: We no longer need to drop the old columns
            // as the old migration file has been deleted.

            // Add new, detailed fields for each document
            $table->string('license_image_url')->nullable();
            $table->string('license_status')->default('pending');
            $table->text('license_rejection_reason')->nullable();

            $table->string('vehicle_registration_image_url')->nullable();
            $table->string('vehicle_registration_status')->default('pending');
            $table->text('vehicle_registration_rejection_reason')->nullable();

            $table->string('passport_photo_url')->nullable();
            $table->string('passport_photo_status')->default('pending');
            $table->text('passport_photo_rejection_reason')->nullable();

            $table->string('nin')->nullable();
            $table->string('nin_status')->default('pending');
            $table->text('nin_rejection_reason')->nullable();

            $table->string('bvn')->nullable();
            $table->string('bvn_status')->default('pending');
            $table->text('bvn_rejection_reason')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rider_profiles', function (Blueprint $table) {
            // Drop the new columns if we roll back
            $table->dropColumn([
                'license_image_url', 'license_status', 'license_rejection_reason',
                'vehicle_registration_image_url', 'vehicle_registration_status', 'vehicle_registration_rejection_reason',
                'passport_photo_url', 'passport_photo_status', 'passport_photo_rejection_reason',
                'nin', 'nin_status', 'nin_rejection_reason',
                'bvn', 'bvn_status', 'bvn_rejection_reason',
            ]);
        });
    }
};
