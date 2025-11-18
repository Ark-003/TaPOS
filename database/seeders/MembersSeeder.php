<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class MembersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('members')->insert([
            [
                'id'                    => 1,
                'membership_plan_id'    => 1, // Student plan
                'membership_number'     => 'M-0001',
                'nickname'              => 'Lex',
                'full_name'             => 'Alex Santos',
                'email'                 => null,
                'phone'                 => null,
                'is_student'            => true,
                'membership_fee'        => 1200.00,
                'membership_balance'    => 1200.00,
                'membership_status'     => 'active',
                'membership_started_at' => $now,
                'membership_expires_at' => $now->copy()->addDays(180),
                'user_id'               => null,
                'created_at'            => $now,
                'updated_at'            => $now,
            ],
            [
                'id'                    => 2,
                'membership_plan_id'    => 2, // Regular plan
                'membership_number'     => 'M-0002',
                'nickname'              => 'Jay',
                'full_name'             => 'Jamie Reyes',
                'email'                 => null,
                'phone'                 => null,
                'is_student'            => false,
                'membership_fee'        => 1500.00,
                'membership_balance'    => 800.00, // partially used
                'membership_status'     => 'active',
                'membership_started_at' => $now->copy()->subMonth(),
                'membership_expires_at' => $now->copy()->addMonths(5),
                'user_id'               => null,
                'created_at'            => $now,
                'updated_at'            => $now,
            ],
        ]);
    }
}
