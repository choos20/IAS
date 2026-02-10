<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('members')->insert([
            [
                'id' => 2,
                'first_name' => 'Roniel',
                'last_name' => 'Minion',
                'position' => 'SK Chairman',
                'photo' => '../uploads/Hazza.jpg',
                'created_at' => '2025-11-11 23:54:15',
                'updated_at' => '2025-11-11 23:54:15',
            ],
            [
                'id' => 4,
                'first_name' => 'SK Member',
                'last_name' => 'napinas',
                'position' => 'sec of affair',
                'photo' => '../uploads/Azucenas_BITMAP.bmp',
                'created_at' => '2025-11-13 02:59:34',
                'updated_at' => '2025-11-13 02:59:34',
            ],
            [
                'id' => 5,
                'first_name' => 'JM',
                'last_name' => 'Cajes',
                'position' => 'sk for sports',
                'photo' => '../uploads/cajes.jpg',
                'created_at' => '2025-11-13 03:13:45',
                'updated_at' => '2025-11-13 03:13:45',
            ],
        ]);
    }
}
