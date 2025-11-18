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
        Schema::create('seat_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('seat_id')->constrained('seats');
            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->foreignId('member_id')->nullable()->constrained('members');
            $table->foreignId('order_id')->nullable()->constrained('orders');
            $table->foreignId('booking_id')->nullable()->constrained('bookings');
            $table->foreignId('workspace_type_id')->constrained('workspace_types');

            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();

            $table->unsignedInteger('booked_duration_minutes')->default(0);
            $table->unsignedInteger('actual_duration_minutes')->default(0);
            $table->unsignedInteger('time_remaining_minutes')->default(0);

            $table->enum('source', ['walk-in', 'reservation'])->default('walk-in');

            $table->enum('status', [
                'pending',
                'active',
                'completed',
                'expired',
                'cancelled',
                'no show',
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seat_allocations');
    }
};
