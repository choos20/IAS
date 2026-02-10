<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed IM101 data
        $this->call([
            UsersTableSeeder::class,
            EventsTableSeeder::class,
            NewsTableSeeder::class,
            MembersTableSeeder::class,
            BudgetTableSeeder::class,
            OtpAttemptsTableSeeder::class,
            PasswordOtpTableSeeder::class,
            AdminLogTableSeeder::class,
        ]);
    }
}
