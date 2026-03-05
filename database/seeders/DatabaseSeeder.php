<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Notice;
use App\Models\Programme;
use App\Models\StaffMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProgrammeSeeder::class,
            NewsSeeder::class,
            EventSeeder::class,
            NoticeSeeder::class,
            StaffMemberSeeder::class,
            TestimonialSeeder::class,
            GalleryItemSeeder::class,
        ]);

        $this->command->info('✅ Piphan Rose CMS seeded successfully!');
    }
}
