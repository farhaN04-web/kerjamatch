<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('job_id')->constrained('jobs')->onDelete('cascade');
            $table->enum('status', ['applied', 'reviewed', 'rejected', 'accepted'])->default('applied');
            $table->boolean('is_auto_applied')->default(false);
            $table->timestamps();
            
            $table->unique(['user_id', 'job_id']); // Mencegah duplikasi lamaran
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};