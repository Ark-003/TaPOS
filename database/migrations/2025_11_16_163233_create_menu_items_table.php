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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')->constrained('menu_categories');

            $table->string('name');
            $table->text('description')->nullable();

            $table->enum('item_type', ['food', 'drink', 'other'])->default('other');
            $table->decimal('price', 10, 2);

            $table->unsignedInteger('stock_quantity')->default(0);
            $table->enum('availability', ['in-stock', 'out-of-stock'])->default('in-stock');

            $table->unsignedInteger('wifi_minutes_per_item')->default(0);
            $table->boolean('gives_wifi_voucher')->default(false);

            $table->string('image_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
