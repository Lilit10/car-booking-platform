<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DriversSeeder extends Seeder
{
    public function run()
    {
        DB::table('drivers')->insert([
            [
                'name' => 'Иван Иванов',
                'phone' => '+79991234567',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Петр Петров',
                'phone' => '+79997654321',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Сергей Сергеев',
                'phone' => '+79990001122',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
