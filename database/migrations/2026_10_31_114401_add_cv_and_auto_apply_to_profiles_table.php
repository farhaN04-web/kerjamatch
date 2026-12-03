<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_seeker_profiles', function (Blueprint $table) {
            $table->string('cv_path')->nullable()->after('job_category_id');
            $table->boolean('is_auto_apply_enabled')->default(false)->after('cv_path');
        });
    }

    public function down(): void
    {
        Schema::table('job_seeker_profiles', function (Blueprint $table) {
            $table->dropColumn(['cv_path', 'is_auto_apply_enabled']);
        });
    }
};