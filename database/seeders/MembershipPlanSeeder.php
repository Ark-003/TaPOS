<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class MembershipPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('membership_plans')->insert([
            [
                'id'            => 1,
                'name'          => 'Student Workspace Membership',
                'code'          => 'STUDENT',
                'fee'           => 1200.00,
                'validity_days' => 180, // 6 months
                'description'   => 'Consumable student membership, valid for 6 months.',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 2,
                'name'          => 'Regular Workspace Membership',
                'code'          => 'REGULAR',
                'fee'           => 1500.00,
                'validity_days' => 180,
                'description'   => 'Consumable regular membership, valid for 6 months.',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);
    }
}
