<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('news')->insert([
            [
                'id' => 4,
                'title' => 'Outstanding Students of Barangay Union',
                'content' => 'Barangay Union proudly recognized its Outstanding Students for their excellence in academics, leadership, and community service. These youth achievers continue to inspire their peers and bring pride to the barangay.',
                'date_posted' => '2025-11-12 07:18:39',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'title' => 'Scholarship Applications Now Open',
                'content' => 'The SK Union Scholarship Program is now accepting applicants. This program aims to support deserving students in pursuing their education and achieving their goals. Interested students may visit the barangay hall or contact the SK office for requirements.',
                'date_posted' => '2025-11-12 07:19:05',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
