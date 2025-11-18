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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->foreignId('member_id')->nullable()->constrained('members');
            $table->foreignId('workspace_id')->constrained('workspaces');
            $table->foreignId('seat_id')->nullable()->constrained('seats');

            $table->unsignedInteger('party_size')->default(1);

            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->unsignedInteger('duration_minutes')->default(0);

            $table->enum('source', ['walk-in', 'online', 'phone'])->default('online');

            $table->enum('status', ['reserved', 'ongoing', 'completed', 'cancelled', 'no show'])
                  ->default('reserved');

            $table->foreignId('created_by_user_id')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
