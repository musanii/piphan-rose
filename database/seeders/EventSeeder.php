<?php

namespace Database\Seeders;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['title' => "Parents' Day & Open Day 2025", 'slug' => 'parents-day-2025', 'event_type' => 'parents', 'start_date' => '2025-02-15', 'venue' => 'School Campus, Main Hall', 'published' => true, 'position' => 1],
            ['title' => 'Annual Sports Day 2025', 'slug' => 'sports-day-2025', 'event_type' => 'sport', 'start_date' => '2025-02-22', 'venue' => 'Kasarani Stadium, Nairobi', 'published' => true, 'position' => 2],
            ['title' => 'Term 2 End-of-Term Examinations', 'slug' => 'term2-exams-2025', 'event_type' => 'academic', 'start_date' => '2025-03-03', 'end_date' => '2025-03-07', 'venue' => 'All Classrooms', 'published' => true, 'position' => 3],
            ['title' => 'Drama & Music Festival', 'slug' => 'drama-festival-2025', 'event_type' => 'school', 'start_date' => '2025-04-10', 'venue' => 'Performing Arts Centre', 'published' => true, 'position' => 4],
        ];

        foreach ($events as $data) {
            Event::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
