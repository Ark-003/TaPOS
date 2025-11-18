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
        Schema::create('graveyard_policies', function (Blueprint $table) {
            $table->id();
            
            $table->boolean('is_enabled')->default(false);
            $table->time('start_time');
            $table->time('end_time');

            $table->unsignedInteger('min_people')->default(1);
            $table->unsignedInteger('booking_lead_days')->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graveyard_policies');
    }
};
