<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComfortCategoryPositionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('comfort_category_position')->insert([
            [
                'position_id' => 1,
                'comfort_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'position_id' => 1,
                'comfort_category_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'position_id' => 2,
                'comfort_category_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'position_id' => 3,
                'comfort_category_id' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
