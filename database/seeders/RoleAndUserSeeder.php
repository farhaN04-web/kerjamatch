<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\JobSeekerProfile;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@kerjamatch.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Buat Akun Pencari Kerja (Dummy User)
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@kerjamatch.com',
            'password' => Hash::make('password123'),
            'role' => 'job_seeker',
            'is_active' => true,
        ]);

        // Buat Profil untuk Budi Santoso
        JobSeekerProfile::create([
            'user_id' => $user->id,
            'education_level' => 'S1/D4',
            'major' => 'Teknik Informatika',
            'experience_years' => 2,
            'preferred_location' => 'Jakarta',
            'expected_min_salary' => 6000000,
            'preferred_job_type' => 'Full-time',
        ]);
    }
}