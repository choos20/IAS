<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 7,
                'fullname' => 'Ritchie Bob B.Napinas',
                'username' => 'admin1',
                'email' => 'napinasritchiebob@gmail.com',
                'password' => '$2y$10$D/hofE2CHFlvf7HSnpQ04.crOj41Pix0kEGGAr2OIJSoCvCpPjmFS',
                'created_at' => '2025-11-14 02:30:52',
            ],
            [
                'id' => 8,
                'fullname' => 'JM Cajes',
                'username' => 'admin2',
                'email' => 'cajes.john_michael@hnu.edu.ph',
                'password' => '$2y$10$LZz8jgCSsn.F6QWiwfsscuLnxpnDBZY0srzN8tpx0RjA.87kkzXpy',
                'created_at' => '2025-11-14 02:50:32',
            ],
            [
                'id' => 10,
                'fullname' => 'Roy Minion',
                'username' => 'admin3',
                'email' => 'napinas.ritchie_bob@hnu.edu.ph',
                'password' => '$2y$10$1y9dUpjmjTjeWZ0UGKYePeH9jmyXEorP2VI3ka7DEIcgzL3ddMwAq',
                'created_at' => '2025-11-14 02:57:19',
            ],
        ]);
    }
}
