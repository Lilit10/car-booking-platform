<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionsSeeder extends Seeder
{
    public function run()
    {
        DB::table('positions')->insert([
            [
                'title' => 'Менеджер',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Разработчик',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Администратор',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
