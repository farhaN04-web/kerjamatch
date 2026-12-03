<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Urutan pemanggilan sangat penting agar relasi FK tidak error
        $this->call([
            UserSeeder::class,
            JobCategorySeeder::class,
            SkillSeeder::class,
            JobDemoSeeder::class,
            RoleAndUserSeeder::class,
            CriteriaSeeder::class,
        ]);
    }
}