<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CustomersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('customers')->insert([
            [
                'id'             => 1,
                'category'       => 'walk-in',         // matches enum
                'member_id'      => null,
                'name'           => 'Walk-in Guest',
                'service_type'   => 'workspace',       // cafe / workspace / both
                'visit_type'     => 'walk-in',         // walk-in / reservation
                'party_size'     => 1,
                'person_category'=> 'unknown',         // student / non-student / unknown
                'contact_phone'  => null,
                'contact_email'  => null,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 2,
                'category'       => 'member',
                'member_id'      => 1,                 // links to member M-0001
                'name'           => 'Alex Santos',
                'service_type'   => 'both',            // uses both cafe + workspace
                'visit_type'     => 'reservation',
                'party_size'     => 2,
                'person_category'=> 'student',
                'contact_phone'  => null,
                'contact_email'  => null,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);
    }
}
