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
        Schema::create('seats', function (Blueprint $table) {
            $table->id();

             $table->foreignId('workspace_id')->constrained('workspaces');

            $table->string('code'); // e.g. S-01, S-02
            $table->string('name')->nullable();

            $table->unsignedInteger('capacity')->default(1);

            $table->enum('status', ['available', 'occupied', 'reserved', 'maintenance'])
                  ->default('available');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
