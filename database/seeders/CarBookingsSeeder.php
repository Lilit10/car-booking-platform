<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarBookingsSeeder extends Seeder
{
    public function run()
    {
        DB::table('car_bookings')->insert([
            [
                'worker_id' => 1,
                'car_id' => 1,
                'start_time' => '2025-08-10 09:00:00',
                'end_time' => '2025-08-10 12:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'worker_id' => 2,
                'car_id' => 2,
                'start_time' => '2025-08-10 13:00:00',
                'end_time' => '2025-08-10 15:00:00',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
