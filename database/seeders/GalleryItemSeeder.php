<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GalleryItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'School Campus Main Building', 'category' => 'campus', 'caption' => 'Our beautiful main campus in Westlands, Nairobi', 'featured' => true, 'published' => true, 'position' => 1],
            ['title' => 'Annual Sports Day', 'category' => 'sports', 'caption' => 'Students competing at the annual sports day at Kasarani', 'featured' => true, 'published' => true, 'position' => 2],
            ['title' => 'Science Laboratory', 'category' => 'academics', 'caption' => 'Students conducting experiments in our state-of-the-art science lab', 'featured' => true, 'published' => true, 'position' => 3],
            ['title' => 'Drama & Arts Festival', 'category' => 'arts', 'caption' => 'Annual drama festival performance at the school hall', 'featured' => true, 'published' => true, 'position' => 4],
            ['title' => 'Modern Library', 'category' => 'campus', 'caption' => 'Students studying in our fully-stocked digital library', 'featured' => true, 'published' => true, 'position' => 5],
            ['title' => 'Robotics Club', 'category' => 'academics', 'caption' => 'Innovation Hub — robotics and coding club in session', 'featured' => true, 'published' => true, 'position' => 6],
        ];

        foreach ($items as $data) {
            GalleryItem::updateOrCreate(['title' => $data['title']], $data);
        }
    }
}
