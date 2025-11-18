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
        Schema::create('members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('membership_plan_id')->constrained('membership_plans');

            $table->string('membership_number')->unique();

            $table->string('nickname')->nullable();
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            $table->boolean('is_student')->default(false);

            $table->decimal('membership_fee', 10, 2)->default(0);
            $table->decimal('membership_balance', 10, 2)->default(0);

            $table->enum('membership_status', ['active', 'inactive', 'banned'])
                  ->default('active');

            $table->timestamp('membership_started_at')->nullable();
            $table->timestamp('membership_expires_at')->nullable();

            $table->foreignId('user_id')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
