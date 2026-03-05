<?php

namespace Database\Seeders;

use App\Models\News;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title'        => 'Piphan Rose Students Sweep the 2024 National Science Olympiad — Three Gold Medals',
                'slug'         => 'science-olympiad-2024',
                'category'     => 'achievement',
                'excerpt'      => 'Our Form 4 science team brought home an unprecedented three gold medals from the Kenya National Science Olympiad, beating 84 competing schools.',
                'published_at' => Carbon::parse('2025-01-12'),
                'featured'     => true,
                'published'    => true,
                'position'     => 1,
            ],
            [
                'title'        => 'Class of 2024 KCSE Results — Our Best Year Yet',
                'slug'         => 'kcse-results-2024',
                'category'     => 'academics',
                'excerpt'      => 'We are proud to announce that the Class of 2024 achieved our best-ever KCSE results with a school mean grade of A-minus and 14 students scoring straight As.',
                'published_at' => Carbon::parse('2024-12-15'),
                'featured'     => false,
                'published'    => true,
                'position'     => 2,
            ],
            [
                'title'        => 'New Innovation Hub Opens — Coding & Robotics for All Students',
                'slug'         => 'innovation-hub-opens',
                'category'     => 'facilities',
                'excerpt'      => 'We are thrilled to unveil our brand new Innovation Hub, featuring 40 high-performance computers, 3D printers, and a fully equipped robotics workshop.',
                'published_at' => Carbon::parse('2025-01-03'),
                'featured'     => false,
                'published'    => true,
                'position'     => 3,
            ],
            [
                'title'        => 'Form 1 Admissions 2025 Still Open — Limited Places Remaining',
                'slug'         => 'form-1-admissions-2025',
                'category'     => 'admissions',
                'excerpt'      => 'Applications for Form 1 intake 2025 are still being accepted. Don\'t miss your chance to join the Piphan Rose family.',
                'published_at' => Carbon::parse('2025-01-08'),
                'featured'     => false,
                'published'    => true,
                'position'     => 4,
            ],
            [
                'title'        => 'Annual Sports Day 2025 Rescheduled to 22 February',
                'slug'         => 'sports-day-2025',
                'category'     => 'sports',
                'excerpt'      => 'Due to inclement weather, our Annual Sports Day has been rescheduled from 15 to 22 February 2025. Same venue: Kasarani Stadium.',
                'published_at' => Carbon::parse('2025-01-20'),
                'featured'     => false,
                'published'    => true,
                'position'     => 5,
            ],
        ];

        foreach ($articles as $data) {
            News::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
