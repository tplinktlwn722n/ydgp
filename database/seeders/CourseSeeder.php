<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'title' => 'Kursus Mengetik',
                'description' => 'Kuasai teknik mengetik 10 jari dengan kecepatan dan akurasi tinggi',
                'price' => 150000,
                'level' => 'Sampai Mahir',
                'features' => json_encode([
                    'Metode 10 jari',
                    'Target 40-60 WPM',
                    'Sertifikat resmi'
                ]),
                'status' => 'available',
            ],
            [
                'title' => 'Microsoft Word',
                'description' => 'Buat dokumen profesional dengan mudah',
                'price' => 200000,
                'level' => 'Sampai Mahir',
                'features' => json_encode([
                    'Dasar hingga mahir',
                    'Template & formatting',
                    'Sertifikat resmi'
                ]),
                'status' => 'available',
            ],
            [
                'title' => 'Microsoft Excel',
                'description' => 'Analisis data dan perhitungan otomatis',
                'price' => 250000,
                'level' => 'Sampai Mahir',
                'features' => json_encode([
                    'Formula & fungsi',
                    'Pivot table & chart',
                    'Sertifikat resmi'
                ]),
                'status' => 'available',
            ],
            [
                'title' => 'Microsoft PowerPoint',
                'description' => 'Presentasi menarik dan profesional',
                'price' => 200000,
                'level' => 'Sampai Mahir',
                'features' => json_encode([
                    'Desain slide',
                    'Animasi efektif',
                    'Sertifikat resmi'
                ]),
                'status' => 'available',
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
