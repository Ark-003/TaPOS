<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class OperatingHourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('operating_hours')->insert([
            [
                'weekday'    => 'monday',
                'open_time'  => '08:00:00',
                'close_time' => '23:59:59',
                'is_open'    => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'weekday'    => 'tuesday',
                'open_time'  => '08:00:00',
                'close_time' => '23:59:59',
                'is_open'    => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'weekday'    => 'wednesday',
                'open_time'  => '08:00:00',
                'close_time' => '23:59:59',
                'is_open'    => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'weekday'    => 'thursday',
                'open_time'  => '08:00:00',
                'close_time' => '23:59:59',
                'is_open'    => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'weekday'    => 'friday',
                'open_time'  => '08:00:00',
                'close_time' => '23:59:59',
                'is_open'    => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'weekday'    => 'saturday',
                'open_time'  => '08:00:00',
                'close_time' => '21:00:00',
                'is_open'    => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'weekday'    => 'sunday',
                'open_time'  => '09:00:00',
                'close_time' => '17:00:00',
                'is_open'    => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
