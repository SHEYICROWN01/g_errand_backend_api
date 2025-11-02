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
        // We drop the tables in reverse order of creation to avoid foreign key issues.
        Schema::dropIfExists('rider_documents');
        Schema::dropIfExists('required_documents');
    }

    /**

     * Reverse the migrations.
     * We don't need a 'down' method here, as this is a one-way cleanup.
     */
    public function down(): void
    {
        //
    }
};
