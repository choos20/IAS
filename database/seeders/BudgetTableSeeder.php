<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BudgetTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('budget')->insert([
            [
                'id' => 1,
                'type' => 'Expense',
                'category' => 'Bassketball Prize',
                'amount' => '1000.00',
                'date' => '2025-10-12',
                'description' => 'This fund will be use as a MVP prize',
                'receipt_path' => '1762910751_577551428_2425604317835476_4175351584559459184_n.jpg',
                'created_at' => '2025-11-12 01:25:51',
                'updated_at' => '2025-11-12 01:25:51',
            ],
        ]);
    }
}
