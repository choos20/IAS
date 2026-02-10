<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OtpAttemptsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('otp_attempts')->insert([
            [
                'email' => 'cajes.john_michael@hnu.edu.ph',
                'attempts' => 1,
                'last_attempt' => '2025-11-14 03:01:30',
            ],
            [
                'email' => 'napinasritchiebob@gmail.com',
                'attempts' => 2,
                'last_attempt' => '2025-11-14 02:18:51',
            ],
        ]);
    }
}
