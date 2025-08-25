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
        Schema::create('delivery_rules', function (Blueprint $table) {
            $table->id();
            $table->decimal('min_amount')->nullable();
            $table->decimal('max_amount')->nullable();
            $table->decimal('value', 15,2);
            $table->decimal('cap_amount', 15,2)->nullable(); // Optional cap amount (Just in case)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_rules');
    }
};
