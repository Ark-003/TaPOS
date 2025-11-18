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
        Schema::create('wifi_tokens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->foreignId('member_id')->nullable()->constrained('members');
            $table->foreignId('order_id')->nullable()->constrained('orders');
            $table->foreignId('seat_allocation_id')->nullable()->constrained('seat_allocations');

            $table->enum('service_type', ['cafe', 'workspace']);

            $table->string('token_code')->unique();
            $table->string('qr_code_data')->nullable();

            $table->date('generated_for_date')->nullable();

            $table->unsignedInteger('duration_minutes');
            $table->unsignedInteger('time_remaining_minutes')->default(0);

            $table->enum('status', ['unused', 'active', 'expired', 'consumed'])
                  ->default('unused');

            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wifi_tokens');
    }
};
