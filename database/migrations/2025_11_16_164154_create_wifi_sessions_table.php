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
        Schema::create('wifi_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->foreignId('member_id')->nullable()->constrained('members');
            $table->foreignId('wifi_token_id')->constrained('wifi_tokens');
            $table->foreignId('seat_allocation_id')->nullable()->constrained('seat_allocations');

            $table->enum('service_type', ['cafe', 'workspace']);

            $table->unsignedInteger('allowed_minutes');
            $table->unsignedInteger('used_minutes')->default(0);
            $table->unsignedInteger('remaining_minutes')->default(0);

            $table->string('ip_address')->nullable();
            $table->string('device_mac')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->enum('status', ['active', 'expired', 'terminated'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wifi_sessions');
    }
};
