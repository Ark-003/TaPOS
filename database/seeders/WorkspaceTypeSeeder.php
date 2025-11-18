<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class WorkspaceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('workspace_types')->insert([
            [
                'id'          => 1,
                'name'        => 'Café',
                'code'        => 'CAFE',
                'is_private'  => false,
                'description' => 'General café area with 1-hour wifi per purchase.',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'name'        => 'Coworking Space',
                'code'        => 'COWORK',
                'is_private'  => false,
                'description' => 'Open coworking seats with hourly/daily rates.',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 3,
                'name'        => 'Discussion Room',
                'code'        => 'DISCUSS',
                'is_private'  => true,
                'description' => 'Private room good for 6 pax.',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 4,
                'name'        => 'Conference Room',
                'code'        => 'CONF',
                'is_private'  => true,
                'description' => 'Private room good for 10 pax (max 14).',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 5,
                'name'        => 'Phone Booth',
                'code'        => 'PHONE',
                'is_private'  => true,
                'description' => 'Small booth for calls / individual use.',
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }
}
