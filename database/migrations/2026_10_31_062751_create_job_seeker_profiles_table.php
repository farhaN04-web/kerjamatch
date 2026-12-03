<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_seeker_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('education_level', ['SMA/SMK', 'D3', 'S1/D4', 'S2', 'S3'])->nullable();
            $table->string('major')->nullable();
            $table->integer('experience_years')->default(0);
            $table->string('preferred_location')->nullable();
            $table->decimal('expected_min_salary', 15, 2)->nullable();
            $table->enum('preferred_job_type', ['Full-time', 'Part-time', 'Magang', 'Freelance', 'Semua'])->default('Semua');
            $table->foreignId('job_category_id')->nullable()->constrained('job_categories')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_seeker_profiles');
    }
};