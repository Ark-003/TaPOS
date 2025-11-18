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
        Schema::create('member_wallet_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('member_id')->constrained('members');
            $table->foreignId('order_id')->nullable()->constrained('orders');

            $table->enum('type', [
                'membership fee',
                'top-up',
                'workspace charge',
                'cafe order',
                'refund',
                'adjustment',
            ]);

            $table->decimal('amount', 10, 2);
            $table->enum('direction', ['credit', 'debit']);

            $table->decimal('balance_before', 10, 2);
            $table->decimal('balance_after', 10, 2);

            $table->string('remarks')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_wallet_transactions');
    }
};
