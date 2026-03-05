<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['title' => 'Mr. James Mwangi', 'role' => 'Parent · Form 4 Graduate 2024', 'quote' => 'The teachers here don\'t just teach — they mentor. My son joined Piphan Rose as a shy Form 1 student and left as head prefect with a university scholarship. The school transformed him completely.', 'stars' => 5, 'initials' => 'JM', 'avatar_color' => 'royal', 'published' => true, 'position' => 1],
            ['title' => 'Dr. Amina Otieno', 'role' => 'Alumna 2019 · University of Nairobi', 'quote' => 'As an alumna now studying Medicine at UoN, I credit Piphan Rose for my discipline, curiosity, and love of science. The labs, the teachers, the culture — it all made me who I am.', 'stars' => 5, 'initials' => 'AO', 'avatar_color' => 'purple', 'published' => true, 'position' => 2],
            ['title' => 'Mrs. Grace Wekesa', 'role' => 'Parent · Form 2 Student', 'quote' => 'We moved from Mombasa specifically because of Piphan Rose\'s reputation. One year in, our daughter\'s confidence, grades, and social skills have grown beyond anything we hoped for.', 'stars' => 5, 'initials' => 'GW', 'avatar_color' => 'gold', 'published' => true, 'position' => 3],
        ];

        foreach ($testimonials as $data) {
            Testimonial::updateOrCreate(['title' => $data['title']], $data);
        }
    }
}
