<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarsSeeder extends Seeder
{
    public function run()
    {
        DB::table('cars')->insert([
            [
                'model' => 'Toyota Camry',
                'comfort_category_id' => 1,
                'driver_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'model' => 'Honda Accord',
                'comfort_category_id' => 2,
                'driver_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'model' => 'Ford Focus',
                'comfort_category_id' => 3,
                'driver_id' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
