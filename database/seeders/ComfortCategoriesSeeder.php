<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComfortCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('comfort_categories')->insert([
            [
                'name' => 'Первая категория',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Вторая категория',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Третья категория',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
