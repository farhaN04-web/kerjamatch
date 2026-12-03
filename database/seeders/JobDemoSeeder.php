<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class JobDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan Faker bahasa Indonesia
        $faker = Faker::create('id_ID');

        // Pilihan data untuk diacak
        $locations = ['Jakarta Selatan', 'Jakarta Pusat', 'Bandung', 'Surabaya', 'Yogyakarta', 'Medan', 'Bali', 'Remote (WFH)', 'Semarang', 'Makassar'];
        $educations = ['SMA/SMK', 'D3', 'S1/D4', 'S2'];
        $types = ['Full-time', 'Part-time', 'Magang', 'Freelance'];

        // Daftar judul pekerjaan berdasarkan ID Kategori (1 sampai 10)
        $jobTitles = [
            1 => ['Software Engineer', 'Backend Developer', 'Frontend Developer', 'Fullstack Developer', 'DevOps Engineer', 'Mobile App Developer', 'IT Support'], // IT
            2 => ['UI/UX Designer', 'Graphic Designer', 'Art Director', 'Video Editor', 'Animator', 'Product Designer'], // Desain
            3 => ['Digital Marketing', 'SEO Specialist', 'Social Media Manager', 'Brand Manager', 'Copywriter', 'Sales Executive'], // Pemasaran
            4 => ['Staff Administrasi', 'Finance Manager', 'Akuntan', 'Tax Specialist', 'Data Entry', 'Sekretaris'], // Keuangan
            5 => ['Data Scientist', 'Data Analyst', 'Business Intelligence', 'Data Engineer', 'Machine Learning Engineer'], // Data
            6 => ['HR Manager', 'Talent Acquisition', 'Payroll Specialist', 'HRBP', 'Staff Personalia'], // HR
            7 => ['Customer Service', 'Call Center', 'Customer Success', 'Technical Support', 'Receptionist'], // CS
            8 => ['Teknik Mesin', 'Quality Control', 'Supervisor Produksi', 'Teknik Elektro', 'Drafter'], // Teknik
            9 => ['Perawat', 'Apoteker', 'Dokter Umum', 'Ahli Gizi', 'Asisten Laboratorium'], // Kesehatan
            10 => ['Guru Matematika', 'Dosen Praktisi', 'Instruktur IT', 'Tutor Bahasa Inggris', 'Konselor Pendidikan'], // Pendidikan
        ];

        // Looping untuk membuat 50 data lowongan
        for ($i = 0; $i < 50; $i++) {
            // Pilih kategori secara acak (1-10)
            $categoryId = $faker->numberBetween(1, 10);
            
            // Pilih judul pekerjaan yang sesuai dengan kategori tersebut
            $title = $faker->randomElement($jobTitles[$categoryId]);
            
            // Acak gaji yang masuk akal (misal: minimum 3-10 juta, maksimum = minimum + 2-5 juta)
            $minSalary = $faker->numberBetween(30, 100) * 100000; // 3.000.000 - 10.000.000
            $maxSalary = $minSalary + ($faker->numberBetween(20, 50) * 100000); 

            // Susun deskripsi dan persyaratan menjadi format paragraf dan list (poin)
            $description = "Kami mencari kandidat terbaik untuk mengisi posisi " . $title . " di perusahaan kami. " . $faker->paragraph(4);
            
            $requirementsList = [
                "Pendidikan minimal " . $faker->randomElement($educations),
                "Memiliki pengalaman kerja yang relevan",
                "Mampu bekerja dalam tim maupun individu",
                $faker->sentence(),
                $faker->sentence()
            ];
            $requirements = "- " . implode("\n- ", $requirementsList);

            // Simpan ke database
            Job::create([
                'title' => $title,
                // Gunakan Faker untuk membuat nama perusahaan fiktif khas Indonesia (ex: PT Maju Mundur, CV Makmur, dll)
                'company_name' => $faker->company,
                'company_logo' => null,
                'job_category_id' => $categoryId,
                'location' => $faker->randomElement($locations),
                'min_education' => $faker->randomElement($educations),
                'min_experience_years' => $faker->numberBetween(0, 5),
                'min_salary' => $minSalary,
                'max_salary' => $maxSalary,
                'job_type' => $faker->randomElement($types),
                'description' => $description,
                'requirements' => $requirements,
                'is_active' => $faker->boolean(90), // 90% aktif, 10% tidak aktif
            ]);
        }
    }
}