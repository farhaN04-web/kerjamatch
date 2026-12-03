<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@careermatch.com',
            'password' => Hash::make('11111111'), // Password login: password
            'role' => 'admin',
        ]);

        // 2. Buat Akun Job Seeker (Seperti milik Anda sebelumnya)
        User::create([
            'name' => 'Awik',
            'email' => 'awikwok6@gmail.com',
            'password' => Hash::make('11111111'),
            'role' => 'job_seeker',
        ]);
    }
}