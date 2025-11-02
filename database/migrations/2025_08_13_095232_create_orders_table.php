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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Foreign key for the customer who placed the order
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Foreign key for the rider assigned to the order (can be null initially)
            $table->foreignId('rider_id')->nullable()->constrained('users')->nullOnDelete();

            // Order details
            $table->string('status')->default('pending'); // e.g., pending, processing, completed, cancelled
            $table->decimal('total_amount', 10, 2);
            $table->text('pickup_address');
            $table->text('delivery_address');
            
            // Timestamps for tracking order progress
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
