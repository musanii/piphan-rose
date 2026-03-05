<?php

namespace Database\Seeders;

use App\Models\Notice;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
{
    public function run(): void
    {
        $notices = [
            ['title' => 'Term 2 End-of-Term Exams Begin Week 11', 'body' => 'All students should note that end-of-term examinations commence in Week 11. Timetables are available from class teachers and on the school noticeboard.', 'audience' => 'all', 'priority' => 'urgent', 'published' => true, 'position' => 1],
            ["title" => "Parents' Day — 15 February 2025", 'body' => "All parents are cordially invited to Parents' Day on Saturday 15 February. Report cards will be distributed and parents can meet with subject teachers.", 'audience' => 'parents', 'priority' => 'important', 'published' => true, 'position' => 2],
            ['title' => 'School Fees Deadline — Term 2', 'body' => 'Kindly note that all Term 2 fees should be settled by 31 January. Students with outstanding balances should visit the accounts office.', 'audience' => 'parents', 'priority' => 'important', 'published' => true, 'position' => 3],
        ];

        foreach ($notices as $data) {
            Notice::updateOrCreate(['title' => $data['title']], $data);
        }
    }
}
