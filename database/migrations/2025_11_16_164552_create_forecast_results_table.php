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
        Schema::create('forecast_results', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('forecast_run_id')->constrained('forecast_runs');
            $table->date('date');

            $table->decimal('predicted_value', 12, 2);
            $table->decimal('lower_ci', 12, 2)->nullable();
            $table->decimal('upper_ci', 12, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecast_results');
    }
};
