<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'PHP', 'category' => 'Hard Skill'],
            ['name' => 'Laravel', 'category' => 'Hard Skill'],
            ['name' => 'MySQL', 'category' => 'Hard Skill'],
            ['name' => 'Figma', 'category' => 'Hard Skill'],
            ['name' => 'UI/UX Design', 'category' => 'Hard Skill'],
            ['name' => 'JavaScript', 'category' => 'Hard Skill'],
            ['name' => 'Komunikasi', 'category' => 'Soft Skill'],
            ['name' => 'Kerja Tim', 'category' => 'Soft Skill'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}