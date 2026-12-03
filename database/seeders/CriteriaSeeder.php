<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criterion;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criteriaData = [
            ['code' => 'C1', 'name' => 'Kesesuaian Keterampilan', 'weight' => 30],
            ['code' => 'C2', 'name' => 'Tingkat Pendidikan', 'weight' => 20],
            ['code' => 'C3', 'name' => 'Pengalaman Kerja', 'weight' => 15],
            ['code' => 'C4', 'name' => 'Kesesuaian Lokasi', 'weight' => 15],
            ['code' => 'C5', 'name' => 'Kesesuaian Gaji', 'weight' => 10],
            ['code' => 'C6', 'name' => 'Kesesuaian Jenis Pekerjaan', 'weight' => 10],
        ];

        foreach ($criteriaData as $data) {
            $criterion = Criterion::create([
                'code' => $data['code'],
                'name' => $data['name'],
                'attribute_type' => 'benefit',
                'is_active' => true,
            ]);

            // Normalisasi bobot (Total bobot = 100)
            $normalized = $data['weight'] / 100;

            $criterion->weight()->create([
                'weight' => $data['weight'],
                'normalized_weight' => $normalized,
            ]);
        }
    }
}