<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MenuCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('menu_categories')->insert([
            [
                'id'        => 1,
                'name'      => 'Drinks',
                'created_at'=> $now,
                'updated_at'=> $now,
            ],
            [
                'id'        => 2,
                'name'      => 'Food',
                'created_at'=> $now,
                'updated_at'=> $now,
            ],
            [
                'id'        => 3,
                'name'      => 'Others',
                'created_at'=> $now,
                'updated_at'=> $now,
            ],
        ]);
    }
}
