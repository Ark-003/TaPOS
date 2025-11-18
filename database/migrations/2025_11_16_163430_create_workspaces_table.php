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
        Schema::create('workspaces', function (Blueprint $table) {
            $table->id();

            $table->foreignId('workspace_type_id')->constrained('workspace_types');

            $table->string('code'); // e.g. DISC-1, CONF-1
            $table->string('name');

            $table->unsignedInteger('capacity')->default(1);

            $table->enum('status', ['available', 'occupied', 'reserved', 'maintenance', 'inactive'])
                  ->default('available');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workspaces');
    }
};
