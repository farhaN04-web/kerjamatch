<?php

namespace Database\Seeders;

use App\Models\JobCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str; // Tambahkan import ini

class JobCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'IT & Software Development'],
            ['name' => 'Desain & Kreatif'],
            ['name' => 'Pemasaran & Bisnis'],
            ['name' => 'Administrasi & Keuangan'],
            ['name' => 'Data Science & Analytics'],
            ['name' => 'Sumber Daya Manusia (HR)'],
            ['name' => 'Pelayanan Pelanggan (CS)'],
            ['name' => 'Teknik & Manufaktur'],
            ['name' => 'Kesehatan & Medis'],
            ['name' => 'Pendidikan & Pelatihan'],
        ];

        foreach ($categories as $category) {
            // Masukkan name dan buat slug secara otomatis
            JobCategory::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name'])
            ]);
        }
    }
}