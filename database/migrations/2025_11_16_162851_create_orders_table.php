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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->foreignId('member_id')->nullable()->constrained('members');

            $table->enum('order_type', ['cafe', 'workspace', 'mixed', 'membership', 'top-up']);
            $table->enum('order_source', ['pos', 'wifi portal', 'online'])->default('pos');

            $table->enum('person_category', ['student', 'non-student', 'unknown'])
                  ->default('unknown');

            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);

            $table->enum('payment_type', ['cash', 'card', 'e-pay', 'member balance', 'split'])
                  ->nullable();

            $table->enum('payment_status', ['pending', 'paid', 'cancelled', 'refunded'])
                  ->default('pending');

            $table->timestamp('paid_at')->nullable();

            $table->foreignId('handled_by_user_id')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
