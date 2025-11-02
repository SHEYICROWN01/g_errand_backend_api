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
        Schema::table('orders', function (Blueprint $table) {
            // Adding columns based on the UI screenshot
            $table->string('item_description')->after('delivery_address');
            $table->integer('quantity')->default(1)->after('item_description');
            $table->string('recipient_name')->after('quantity');
            $table->string('recipient_phone')->after('recipient_name');
            $table->string('payment_by')->default('sender')->after('recipient_phone'); // 'sender' or 'recipient'
            $table->string('payment_method')->nullable()->after('payment_by'); // e.g., 'card', 'cash'
            $table->string('package_image_url')->nullable()->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'item_description',
                'quantity',
                'recipient_name',
                'recipient_phone',
                'payment_by',
                'payment_method',
                'package_image_url',
            ]);
        });
    }
};
