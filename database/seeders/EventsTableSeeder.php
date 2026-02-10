<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('events')->insert([
            [
                'id' => 4,
                'title' => 'December league',
                'event_date' => '2025-10-22',
                'description' => 'Available for all',
                'image_path' => '577551428_2425604317835476_4175351584559459184_n.jpg',
                'created_at' => '2025-11-12 01:06:00',
                'updated_at' => '2025-11-12 01:06:00',
            ],
        ]);
    }
}
