<?php

namespace Database\Seeders;

use App\Models\Programme;
use Illuminate\Database\Seeder;

class ProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        $programmes = [
            [
                'title'      => 'Early Childhood Development (ECD)',
                'slug'       => 'early-childhood-development',
                'level'      => 'ecd',
                'icon_emoji' => '🌱',
                'color_class'=> 'green',
                'age_range'  => 'Ages 3–6 years',
                'excerpt'    => 'A nurturing play-based environment that lays cognitive, social, and emotional foundations for lifelong learning.',
                'published'  => true,
                'position'   => 1,
            ],
            [
                'title'      => 'Primary School (Grades 1–6)',
                'slug'       => 'primary-school',
                'level'      => 'primary',
                'icon_emoji' => '📖',
                'color_class'=> 'blue',
                'age_range'  => 'Ages 6–12 years',
                'excerpt'    => 'Rigorous CBC-based primary education delivered by specialist subject teachers with strong emphasis on literacy, numeracy, and discovery.',
                'published'  => true,
                'position'   => 2,
            ],
            [
                'title'      => 'Secondary School (Forms 1–4)',
                'slug'       => 'secondary-school',
                'level'      => 'secondary',
                'icon_emoji' => '🔬',
                'color_class'=> 'purple',
                'age_range'  => 'Ages 14–18 years',
                'excerpt'    => 'An academically ambitious secondary programme preparing students for KCSE with consistently outstanding results and comprehensive university guidance.',
                'published'  => true,
                'position'   => 3,
            ],
            [
                'title'      => 'Co-Curricular Activities',
                'slug'       => 'co-curricular',
                'level'      => 'extracurricular',
                'icon_emoji' => '⭐',
                'color_class'=> 'gold',
                'age_range'  => 'All ages',
                'excerpt'    => 'Over 30 clubs, sports teams, and societies — from national debate champions to regional athletics medallists.',
                'published'  => true,
                'position'   => 4,
            ],
        ];

        foreach ($programmes as $data) {
            Programme::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
