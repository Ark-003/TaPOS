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
        Schema::create('rate_plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('workspace_type_id')->constrained()->cascadeOnDelete();

            $table->string('name');
            $table->string('billing_type', 20); // already fixed earlier: 'hourly', 'daily', 'package'

            $table->string('customer_category', 20)->default('any'); // walk-in / member / any
            $table->string('person_category', 20)->default('any');   // student / regular / any

            $table->integer('base_hours')->default(1);
            $table->decimal('base_price', 10, 2);
            $table->decimal('additional_hour_price', 10, 2)->default(0);

            $table->unsignedInteger('min_people')->default(1);
            $table->unsignedInteger('max_people')->default(1);
            $table->decimal('extra_person_rate_percent', 5, 2)->default(0);

            $table->boolean('wifi_voucher')->default(true);
            $table->unsignedInteger('wifi_voucher_count')->default(1);
            $table->unsignedInteger('wifi_minutes_per_voucher')->default(60);
            $table->boolean('unlimited_wifi')->default(false);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rate_plans');
    }
};
