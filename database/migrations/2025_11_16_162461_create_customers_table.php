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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->enum('category', ['walk-in', 'member']);
            $table->foreignId('member_id')->nullable()->constrained('members');

            $table->string('name');
            $table->enum('service_type', ['cafe', 'workspace', 'both']);
            $table->enum('visit_type', ['walk-in', 'reservation']);

            $table->unsignedInteger('party_size');

            $table->enum('person_category', ['student', 'non-student', 'unknown'])
                  ->default('unknown');

            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
