<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PasswordOtpTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('password_otp')->insert([
            ['id' => 1, 'user_id' => 4, 'otp' => '486300', 'expires_at' => '2025-11-13 11:04:40', 'used' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'user_id' => 4, 'otp' => '791072', 'expires_at' => '2025-11-13 11:06:19', 'used' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'user_id' => 4, 'otp' => '637303', 'expires_at' => '2025-11-14 10:11:43', 'used' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'user_id' => 4, 'otp' => '135953', 'expires_at' => '2025-11-14 10:21:43', 'used' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'user_id' => 8, 'otp' => '534533', 'expires_at' => '2025-11-14 11:04:23', 'used' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
