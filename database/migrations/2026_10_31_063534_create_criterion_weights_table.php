<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criterion_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criterion_id')->constrained('criteria')->onDelete('cascade');
            $table->float('weight'); // Bobot persentase awal, misal 30
            $table->float('normalized_weight'); // Bobot ternormalisasi (0 - 1), misal 0.3
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criterion_weights');
    }
};