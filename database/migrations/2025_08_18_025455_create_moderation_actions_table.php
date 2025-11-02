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
        Schema::create('moderation_actions', function (Blueprint $table) {
            $table->id();

            // Foreign key for the user who was actioned upon (e.g., the suspended rider)
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            
            // Foreign key for the admin who performed the action
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();

            $table->string('action'); // e.g., 'suspend', 'enable'
            $table->text('reason');   // The notes from the admin
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moderation_actions');
    }
};
