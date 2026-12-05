<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoryCourseSeeder extends Seeder
{
    public function run(): void
    {
        $programming = Category::create([
            'name' => 'Pemrograman',
            'description' => 'Kursus bahasa pemrograman.',
        ]);

        $design = Category::create([
            'name' => 'Desain',
            'description' => 'Kursus desain grafis dan UI/UX.',
        ]);

        $programming->courses()->createMany([
            [
                'title' => 'Belajar Laravel Dasar',
                'description' => 'Pengenalan framework Laravel.',
                'price' => 150000,
                'level' => 'beginner',
            ],
            [
                'title' => 'PHP untuk Web',
                'description' => 'Dasar pemrograman PHP.',
                'price' => 125000,
                'level' => 'beginner',
            ],
        ]);

        $design->courses()->createMany([
            [
                'title' => 'UI/UX Fundamental',
                'description' => 'Dasar desain antarmuka.',
                'price' => 175000,
                'level' => 'intermediate',
            ],
        ]);
    }
}
