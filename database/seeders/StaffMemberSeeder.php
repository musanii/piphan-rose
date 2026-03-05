<?php

namespace Database\Seeders;

use App\Models\StaffMember;
use Illuminate\Database\Seeder;

class StaffMemberSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            ['title' => 'Mr. James Kamau', 'slug' => 'james-kamau', 'role' => 'Head of Mathematics', 'department' => 'Mathematics', 'qualification' => 'BSc Mathematics, University of Nairobi', 'is_leadership' => false, 'published' => true, 'position' => 1],
            ['title' => 'Mrs. Alice Ochieng', 'slug' => 'alice-ochieng', 'role' => 'Head of English', 'department' => 'English', 'qualification' => 'BA English & Literature, Kenyatta University', 'is_leadership' => false, 'published' => true, 'position' => 2],
            ['title' => 'Dr. Peter Mutua', 'slug' => 'peter-mutua', 'role' => 'Head of Sciences', 'department' => 'Sciences', 'qualification' => 'PhD Biology, University of Nairobi', 'is_leadership' => true, 'published' => true, 'position' => 3],
            ['title' => 'Ms. Ruth Kariuki', 'slug' => 'ruth-kariuki', 'role' => 'Deputy Principal — Academics', 'department' => 'Leadership', 'qualification' => 'MEd Curriculum, Nairobi University', 'is_leadership' => true, 'published' => true, 'position' => 4],
        ];

        foreach ($staff as $data) {
            StaffMember::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
