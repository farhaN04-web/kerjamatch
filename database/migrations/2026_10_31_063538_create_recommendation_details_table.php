<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recommendation_result_id')->constrained('recommendation_results')->onDelete('cascade');
            $table->foreignId('criterion_id')->constrained('criteria')->onDelete('cascade');
            $table->string('raw_value')->nullable(); // Nilai asli sebelum diolah
            $table->float('utility_value'); // Nilai utilitas (0 - 1)
            $table->float('weighted_score'); // Utility value * normalized weight
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendation_details');
    }
};